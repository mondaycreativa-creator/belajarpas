<?php
/**
 * BelajarPas Backend: Database table, REST API endpoint, Admin Dashboard, and CSV Export.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BelajarPas_Backend {
	const DB_VERSION = '1.0.0';
	const TABLE_SLUG = 'belajarpas_leads';

	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'maybe_create_table' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_admin_menu' ) );
		add_action( 'admin_post_belajarpas_export_csv', array( __CLASS__, 'handle_export_csv' ) );
		add_action( 'admin_post_belajarpas_delete_lead', array( __CLASS__, 'handle_delete_lead' ) );
	}

	public static function table_name() {
		global $wpdb;
		return $wpdb->prefix . self::TABLE_SLUG;
	}

	public static function create_table() {
		global $wpdb;
		$table_name      = self::table_name();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			full_name VARCHAR(100) NOT NULL,
			email VARCHAR(150) NOT NULL,
			dominant_style VARCHAR(30) NOT NULL,
			score_visual TINYINT(3) UNSIGNED NOT NULL DEFAULT 0,
			score_auditori TINYINT(3) UNSIGNED NOT NULL DEFAULT 0,
			score_kinestetik TINYINT(3) UNSIGNED NOT NULL DEFAULT 0,
			answers_json VARCHAR(100) NOT NULL DEFAULT '',
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY idx_dominant_style (dominant_style),
			KEY idx_created_at (created_at)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
		update_option( 'belajarpas_kuis_db_version', self::DB_VERSION );
	}

	public static function maybe_create_table() {
		if ( get_option( 'belajarpas_kuis_db_version' ) !== self::DB_VERSION ) {
			self::create_table();
		}
	}

	public static function register_rest_routes() {
		register_rest_route(
			'belajarpas/v1',
			'/leads',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'handle_create_lead' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	const RATE_LIMIT_MAX      = 5;
	const RATE_LIMIT_WINDOW   = 900; // 15 minutes
	const DUPLICATE_WINDOW    = 300; // 5 minutes
	const MIN_FILL_TIME_MS    = 1500; // 1.5 seconds

	private static function get_client_ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : 'unknown';
	}

	private static function verify_same_origin( WP_REST_Request $request ) {
		$nonce = $request->get_header( 'x_wp_nonce' );
		if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return true;
		}

		$site_host = wp_parse_url( home_url(), PHP_URL_HOST );
		$origin    = $request->get_header( 'origin' );
		$referer   = $request->get_header( 'referer' );

		foreach ( array( $origin, $referer ) as $url ) {
			if ( ! empty( $url ) ) {
				$host = wp_parse_url( $url, PHP_URL_HOST );
				if ( $host && strtolower( $host ) === strtolower( (string) $site_host ) ) {
					return true;
				}
			}
		}

		return false;
	}

	public static function handle_create_lead( WP_REST_Request $request ) {
		global $wpdb;

		// 1. Origin / WP Nonce check (blocks direct external bot POSTs)
		if ( ! self::verify_same_origin( $request ) ) {
			return new WP_Error( 'forbidden_origin', 'Permintaan tidak diizinkan.', array( 'status' => 403 ) );
		}

		$params = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_body_params();
		}

		// 2. Honeypot trap (bots auto-fill hidden fields)
		$honeypot = isset( $params['website_url'] ) ? trim( (string) $params['website_url'] ) : '';
		if ( '' !== $honeypot ) {
			return new WP_Error( 'spam_detected', 'Permintaan ditolak.', array( 'status' => 400 ) );
		}

		// 3. Minimum fill time check (bots submit instantly)
		$elapsed_ms = isset( $params['elapsed_ms'] ) ? (int) $params['elapsed_ms'] : 0;
		if ( $elapsed_ms < self::MIN_FILL_TIME_MS ) {
			return new WP_Error( 'submitted_too_fast', 'Pengiriman terlalu cepat.', array( 'status' => 400 ) );
		}

		// 4. IP Rate limiting (max 5 submissions per 15 minutes per IP)
		$ip        = self::get_client_ip();
		$rate_key  = 'bp_rl_' . md5( $ip );
		$attempts  = (int) get_transient( $rate_key );
		if ( $attempts >= self::RATE_LIMIT_MAX ) {
			return new WP_Error( 'rate_limited', 'Terlalu banyak pengiriman. Silakan coba beberapa menit lagi.', array( 'status' => 429 ) );
		}

		// 5. Strict field validation + URL-in-name spam block
		$full_name = isset( $params['full_name'] ) ? sanitize_text_field( wp_unslash( (string) $params['full_name'] ) ) : '';
		$email     = isset( $params['email'] ) ? sanitize_email( wp_unslash( (string) $params['email'] ) ) : '';

		if ( mb_strlen( $full_name ) < 2 || mb_strlen( $full_name ) > 100 ) {
			return new WP_Error( 'invalid_name', 'Nama lengkap minimal 2 karakter.', array( 'status' => 400 ) );
		}
		if ( preg_match( '/(https?:\/\/|www\.|<a\s)/i', $full_name ) ) {
			return new WP_Error( 'spam_name', 'Nama tidak boleh mengandung tautan.', array( 'status' => 400 ) );
		}
		if ( empty( $email ) || ! is_email( $email ) ) {
			return new WP_Error( 'invalid_email', 'Format email tidak valid.', array( 'status' => 400 ) );
		}

		// 6. Validate exactly 8 valid quiz answers and recompute scores server-side
		$answers_clean = array();
		if ( isset( $params['answers'] ) && is_array( $params['answers'] ) ) {
			foreach ( $params['answers'] as $ans ) {
				if ( is_numeric( $ans ) ) {
					$val = (int) $ans;
					if ( $val >= 0 && $val <= 2 ) {
						$answers_clean[] = $val;
					}
				}
			}
		}
		if ( count( $answers_clean ) !== 8 ) {
			return new WP_Error( 'invalid_answers', 'Jawaban kuis tidak lengkap.', array( 'status' => 400 ) );
		}

		$counts = array( 0, 0, 0 );
		foreach ( $answers_clean as $ans ) {
			$counts[ $ans ]++;
		}
		$score_visual     = $counts[0];
		$score_auditori   = $counts[1];
		$score_kinestetik = $counts[2];

		// Priority tie-breaker: Visual > Auditori > Kinestetik
		$dominant = 'Visual';
		$max      = $score_visual;
		if ( $score_auditori > $max ) {
			$dominant = 'Auditori';
			$max      = $score_auditori;
		}
		if ( $score_kinestetik > $max ) {
			$dominant = 'Kinestetik';
		}

		self::maybe_create_table();

		// 7. Duplicate submission guard (same email within 5 minutes)
		$table         = self::table_name();
		$cutoff        = gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - self::DUPLICATE_WINDOW );
		$recent_exists = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM {$table} WHERE email = %s AND created_at >= %s LIMIT 1",
				$email,
				$cutoff
			)
		);
		if ( $recent_exists ) {
			return new WP_REST_Response(
				array(
					'saved'          => false,
					'duplicate'      => true,
					'dominant_style' => $dominant,
				),
				200
			);
		}

		$inserted = $wpdb->insert(
			$table,
			array(
				'full_name'        => $full_name,
				'email'            => $email,
				'dominant_style'   => $dominant,
				'score_visual'     => $score_visual,
				'score_auditori'   => $score_auditori,
				'score_kinestetik' => $score_kinestetik,
				'answers_json'     => wp_json_encode( $answers_clean ),
				'created_at'       => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%d', '%d', '%d', '%s', '%s' )
		);

		if ( false === $inserted ) {
			return new WP_Error( 'db_insert_error', 'Gagal menyimpan data peserta.', array( 'status' => 500 ) );
		}

		// Increment rate limit counter after successful save
		set_transient( $rate_key, $attempts + 1, self::RATE_LIMIT_WINDOW );

		return new WP_REST_Response(
			array(
				'saved'          => true,
				'id'             => (int) $wpdb->insert_id,
				'dominant_style' => $dominant,
			),
			201
		);
	}

	public static function register_admin_menu() {
		add_menu_page(
			'Data Peserta BelajarPas',
			'BelajarPas',
			'manage_options',
			'belajarpas-leads',
			array( __CLASS__, 'render_admin_page' ),
			'dashicons-welcome-learn-more',
			26
		);
	}

	private static function sanitize_csv_cell( $value ) {
		$value = (string) $value;
		if ( preg_match( '/^[=+\-@\t\r]/', $value ) ) {
			$value = "'" . $value;
		}
		return $value;
	}

	public static function handle_export_csv() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Akses ditolak.' );
		}
		check_admin_referer( 'belajarpas_export_csv' );

		global $wpdb;
		$table = self::table_name();
		$style = isset( $_GET['style'] ) ? sanitize_text_field( wp_unslash( $_GET['style'] ) ) : '';

		if ( in_array( $style, array( 'Visual', 'Auditori', 'Kinestetik' ), true ) ) {
			$rows = $wpdb->get_results(
				$wpdb->prepare( "SELECT * FROM {$table} WHERE dominant_style = %s ORDER BY created_at DESC", $style ),
				ARRAY_A
			);
		} else {
			$rows = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC", ARRAY_A );
		}

		$filename = 'belajarpas-peserta-' . gmdate( 'Y-m-d' ) . '.csv';
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=' . $filename );

		$output = fopen( 'php://output', 'w' );
		// UTF-8 BOM for clean Excel opening
		fwrite( $output, "\xEF\xBB\xBF" );
		fputcsv(
			$output,
			array( 'ID', 'Nama Lengkap', 'Email', 'Gaya Belajar Dominan', 'Skor Visual', 'Skor Auditori', 'Skor Kinestetik', 'Waktu Submit' )
		);

		foreach ( $rows as $row ) {
			fputcsv(
				$output,
				array(
					$row['id'],
					self::sanitize_csv_cell( $row['full_name'] ),
					self::sanitize_csv_cell( $row['email'] ),
					$row['dominant_style'],
					$row['score_visual'],
					$row['score_auditori'],
					$row['score_kinestetik'],
					$row['created_at'],
				)
			);
		}

		fclose( $output );
		exit;
	}

	public static function handle_delete_lead() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Akses ditolak.' );
		}
		$lead_id = isset( $_GET['lead_id'] ) ? absint( $_GET['lead_id'] ) : 0;
		check_admin_referer( 'belajarpas_delete_lead_' . $lead_id );

		if ( $lead_id > 0 ) {
			global $wpdb;
			$wpdb->delete( self::table_name(), array( 'id' => $lead_id ), array( '%d' ) );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=belajarpas-leads&deleted=1' ) );
		exit;
	}

	public static function render_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		global $wpdb;
		self::maybe_create_table();
		$table = self::table_name();

		$filter_style = isset( $_GET['style'] ) ? sanitize_text_field( wp_unslash( $_GET['style'] ) ) : '';
		$search       = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

		// Summary counts
		$total_all        = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
		$total_visual     = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE dominant_style = %s", 'Visual' ) );
		$total_auditori   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE dominant_style = %s", 'Auditori' ) );
		$total_kinestetik = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE dominant_style = %s", 'Kinestetik' ) );

		// Build filtered query
		$where  = array( '1=1' );
		$values = array();

		if ( in_array( $filter_style, array( 'Visual', 'Auditori', 'Kinestetik' ), true ) ) {
			$where[]  = 'dominant_style = %s';
			$values[] = $filter_style;
		}
		if ( '' !== $search ) {
			$like     = '%' . $wpdb->esc_like( $search ) . '%';
			$where[]  = '(full_name LIKE %s OR email LIKE %s)';
			$values[] = $like;
			$values[] = $like;
		}

		$sql = "SELECT * FROM {$table} WHERE " . implode( ' AND ', $where ) . ' ORDER BY created_at DESC LIMIT 200';
		$rows = ! empty( $values )
			? $wpdb->get_results( $wpdb->prepare( $sql, $values ) )
			: $wpdb->get_results( $sql );

		$export_url = wp_nonce_url(
			add_query_arg(
				array(
					'action' => 'belajarpas_export_csv',
					'style'  => $filter_style,
				),
				admin_url( 'admin-post.php' )
			),
			'belajarpas_export_csv'
		);
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">Data Peserta Kuis — BelajarPas</h1>
			<a href="<?php echo esc_url( $export_url ); ?>" class="page-title-action">Export CSV</a>
			<hr class="wp-header-end" />

			<?php if ( isset( $_GET['deleted'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p>Data peserta berhasil dihapus.</p></div>
			<?php endif; ?>

			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin:16px 0;">
				<div style="background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:14px 16px;">
					<div style="font-size:12px;color:#646970;font-weight:600;">Total Peserta</div>
					<div style="font-size:26px;font-weight:800;color:#1d2327;margin-top:4px;"><?php echo esc_html( $total_all ); ?></div>
				</div>
				<div style="background:#eef2ff;border:1px solid #c7d2fe;border-radius:10px;padding:14px 16px;">
					<div style="font-size:12px;color:#4338ca;font-weight:600;">Visual</div>
					<div style="font-size:26px;font-weight:800;color:#4f46e5;margin-top:4px;"><?php echo esc_html( $total_visual ); ?></div>
				</div>
				<div style="background:#f0fdfa;border:1px solid #99f6e4;border-radius:10px;padding:14px 16px;">
					<div style="font-size:12px;color:#115e59;font-weight:600;">Auditori</div>
					<div style="font-size:26px;font-weight:800;color:#0d9488;margin-top:4px;"><?php echo esc_html( $total_auditori ); ?></div>
				</div>
				<div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:14px 16px;">
					<div style="font-size:12px;color:#9a3412;font-weight:600;">Kinestetik</div>
					<div style="font-size:26px;font-weight:800;color:#ea580c;margin-top:4px;"><?php echo esc_html( $total_kinestetik ); ?></div>
				</div>
			</div>

			<form method="get" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:14px;">
				<input type="hidden" name="page" value="belajarpas-leads" />
				<select name="style">
					<option value="">Semua Gaya Belajar</option>
					<option value="Visual" <?php selected( $filter_style, 'Visual' ); ?>>Visual</option>
					<option value="Auditori" <?php selected( $filter_style, 'Auditori' ); ?>>Auditori</option>
					<option value="Kinestetik" <?php selected( $filter_style, 'Kinestetik' ); ?>>Kinestetik</option>
				</select>
				<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Cari nama atau email..." />
				<button type="submit" class="button">Filter</button>
				<?php if ( $filter_style || $search ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=belajarpas-leads' ) ); ?>" class="button">Reset</a>
				<?php endif; ?>
			</form>

			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th style="width:60px;">ID</th>
						<th>Nama Lengkap</th>
						<th>Email</th>
						<th style="width:130px;">Gaya Belajar</th>
						<th style="width:190px;">Skor (V / A / K)</th>
						<th style="width:165px;">Waktu Submit</th>
						<th style="width:80px;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $rows ) ) : ?>
						<tr><td colspan="7">Belum ada data peserta kuis.</td></tr>
					<?php else : ?>
						<?php foreach ( $rows as $row ) : ?>
							<?php
							$badge_styles = array(
								'Visual'     => 'background:#eef2ff;color:#4338ca;',
								'Auditori'   => 'background:#f0fdfa;color:#115e59;',
								'Kinestetik' => 'background:#fff7ed;color:#9a3412;',
							);
							$badge_css = isset( $badge_styles[ $row->dominant_style ] ) ? $badge_styles[ $row->dominant_style ] : '';
							$del_url   = wp_nonce_url(
								add_query_arg(
									array(
										'action'  => 'belajarpas_delete_lead',
										'lead_id' => (int) $row->id,
									),
									admin_url( 'admin-post.php' )
								),
								'belajarpas_delete_lead_' . (int) $row->id
							);
							?>
							<tr>
								<td><?php echo esc_html( $row->id ); ?></td>
								<td><strong><?php echo esc_html( $row->full_name ); ?></strong></td>
								<td><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
								<td>
									<span style="display:inline-block;padding:3px 10px;border-radius:999px;font-weight:700;font-size:12px;<?php echo esc_attr( $badge_css ); ?>">
										<?php echo esc_html( $row->dominant_style ); ?>
									</span>
								</td>
								<td>
									V: <strong><?php echo esc_html( $row->score_visual ); ?></strong> &middot;
									A: <strong><?php echo esc_html( $row->score_auditori ); ?></strong> &middot;
									K: <strong><?php echo esc_html( $row->score_kinestetik ); ?></strong>
								</td>
								<td><?php echo esc_html( $row->created_at ); ?></td>
								<td>
									<a href="<?php echo esc_url( $del_url ); ?>" style="color:#b32d2e;" onclick="return confirm('Hapus data peserta ini?');">Hapus</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}

BelajarPas_Backend::init();
