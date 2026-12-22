<?php
/**
 * Plugin Name: BelajarPas - Kuis Gaya Belajar
 * Description: Kuis gaya belajar interaktif (Visual, Auditori, Kinestetik) untuk siswa SMA dan mahasiswa. Gunakan shortcode [belajarpas_kuis] atau [belajarpas_kuis mode="quiz"] di halaman WordPress atau Elementor.
 * Version: 1.0.0
 * Author: BelajarPas
 * Text Domain: belajarpas-kuis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BELAJARPAS_KUIS_VERSION', '1.1.0' );
define( 'BELAJARPAS_KUIS_URL', plugin_dir_url( __FILE__ ) );

require_once plugin_dir_path( __FILE__ ) . 'includes/class-belajarpas-backend.php';
register_activation_hook( __FILE__, array( 'BelajarPas_Backend', 'create_table' ) );

/**
 * Register frontend assets (enqueued only when shortcode is rendered).
 */
function belajarpas_kuis_register_assets() {
	wp_register_style(
		'belajarpas-kuis-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_register_style(
		'belajarpas-kuis-style',
		BELAJARPAS_KUIS_URL . 'assets/style.css',
		array( 'belajarpas-kuis-fonts' ),
		BELAJARPAS_KUIS_VERSION
	);

	wp_register_script(
		'belajarpas-kuis-script',
		BELAJARPAS_KUIS_URL . 'assets/script.js',
		array(),
		BELAJARPAS_KUIS_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'belajarpas_kuis_register_assets' );

/**
 * Render [belajarpas_kuis] shortcode.
 * Attributes:
 * - mode="full" (default): Tampilkan halaman pembuka (Hero + Manfaat + 3 Langkah) lalu kuis.
 * - mode="quiz": Langsung tampilkan kartu kuis (cocok jika disematkan di landing page Elementor).
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function belajarpas_kuis_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'mode' => 'full',
		),
		$atts,
		'belajarpas_kuis'
	);

	$mode = ( 'quiz' === strtolower( trim( (string) $atts['mode'] ) ) ) ? 'quiz' : 'full';

	wp_enqueue_style( 'belajarpas-kuis-style' );
	wp_enqueue_script( 'belajarpas-kuis-script' );
	wp_localize_script(
		'belajarpas-kuis-script',
		'belajarpasKuisConfig',
		array(
			'restUrl' => esc_url_raw( rest_url( 'belajarpas/v1/leads' ) ),
			'nonce'   => wp_create_nonce( 'wp_rest' ),
		)
	);

	ob_start();
	?>
	<div class="bp-kuis-root" data-bp-mode="<?php echo esc_attr( $mode ); ?>">
		<!-- ===================== LANDING / INTRO VIEW ===================== -->
		<div class="bp-view-landing"<?php echo ( 'quiz' === $mode ) ? ' hidden' : ''; ?>>
			<section aria-labelledby="bp-hero-title" class="bp-hero-section">
				<div class="bp-wrap bp-hero-grid">
					<div class="bp-hero-copy">
						<span class="bp-hero-pill">
							<svg aria-hidden="true" class="bp-icon bp-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
								<path d="M12 2.5 14.4 9.6 21.5 12l-7.1 2.4L12 21.5l-2.4-7.1L2.5 12l7.1-2.4L12 2.5ZM19 2v4m-2-2h4" />
							</svg>
							Kuis Gratis <span aria-hidden="true">&bull;</span> Cuma &plusmn;2 Menit
						</span>

						<h1 id="bp-hero-title" tabindex="-1" class="bp-hero-title">
							Belajar Lebih Cepat Tanpa Begadang,
							<span class="bp-text-brand">Kenali Gaya Belajarmu!</span>
						</h1>

						<p class="bp-hero-desc">
							Jawab 8 pertanyaan singkat untuk tahu apakah kamu tipe Visual,
							Auditori, atau Kinestetik &mdash; lengkap dengan tips belajar praktis
							untuk siswa SMA &amp; mahasiswa.
						</p>

						<button
							type="button"
							class="bp-btn-primary bp-btn-hero-cta"
							data-bp-action="start"
							data-bp-source="hero"
							data-gtm-event="start_quiz_hero"
						>
							Mulai Kuis
							<svg aria-hidden="true" class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
								<path d="M4 12h15m-6-6 6 6-6 6" />
							</svg>
						</button>

						<div class="bp-hero-meta">
							<span class="bp-hero-meta-item">
								<svg aria-hidden="true" class="bp-icon bp-icon-sm bp-text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="m5 12 4 4L19 6" />
								</svg>
								Tanpa akun
							</span>
							<span class="bp-hero-meta-item">
								<svg aria-hidden="true" class="bp-icon bp-icon-sm bp-text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="m5 12 4 4L19 6" />
								</svg>
								Hasil langsung
							</span>
						</div>
					</div>

					<div aria-hidden="true" class="bp-preview-stage">
						<svg class="bp-preview-bg-svg" viewBox="0 0 520 430" fill="none" preserveAspectRatio="xMidYMid slice">
							<defs>
								<pattern id="bp-dot-grid" width="17" height="17" patternUnits="userSpaceOnUse">
									<circle cx="2" cy="2" r="1" fill="currentColor" opacity="0.5" />
								</pattern>
							</defs>
							<path d="M0 0h520v430H0z" fill="url(#bp-dot-grid)" />
							<circle cx="265" cy="201" r="166" stroke="currentColor" stroke-dasharray="5 7" opacity="0.8" />
							<circle cx="265" cy="201" r="208" stroke="currentColor" opacity="0.5" />
							<path d="M454 47c1.4 12 4 14.6 16 16-12 1.4-14.6 4-16 16-1.4-12-4-14.6-16-16 12-1.4 14.6-4 16-16Z" fill="#7669ec" />
							<path d="M48 337c1 8 3 10 11 11-8 1-10 3-11 11-1-8-3-10-11-11 8-1 10-3 11-11Z" fill="#7669ec" />
							<circle cx="475" cy="302" r="5" fill="#a5a0fa" />
							<circle cx="59" cy="88" r="5" fill="#a5a0fa" />
						</svg>

						<div class="bp-preview-card">
							<div class="bp-preview-card-head">
								<span class="bp-preview-card-title">
									<span class="bp-preview-card-icon">
										<svg class="bp-icon bp-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
											<path d="M12 2.5 14.4 9.6 21.5 12l-7.1 2.4L12 21.5l-2.4-7.1L2.5 12l7.1-2.4L12 2.5ZM19 2v4m-2-2h4" />
										</svg>
									</span>
									Kuis Gaya Belajar
								</span>
								<span class="bp-preview-step-pill">1 / 8</span>
							</div>

							<div class="bp-preview-bar-track">
								<div class="bp-preview-bar-fill"></div>
							</div>

							<p class="bp-preview-question">
								Saat sedang mencoba memahami materi pelajaran baru, cara apa yang paling cepat membuatmu paham?
							</p>

							<div class="bp-preview-options">
								<div class="bp-preview-option is-active">
									<span class="bp-preview-letter is-active">A</span>
									<span class="bp-preview-option-text">Melihat diagram, mind map, atau catatan warna-warni.</span>
									<svg class="bp-icon bp-icon-sm bp-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<path d="m5 12 4 4L19 6" />
									</svg>
								</div>
								<div class="bp-preview-option">
									<span class="bp-preview-letter">B</span>
									<span class="bp-preview-option-text">Mendengarkan penjelasan guru, dosen, atau podcast/audio.</span>
								</div>
								<div class="bp-preview-option">
									<span class="bp-preview-letter">C</span>
									<span class="bp-preview-option-text">Langsung mencoba latihan soal atau mempraktikkannya sendiri.</span>
								</div>
							</div>
						</div>

						<div class="bp-preview-badges">
							<span class="bp-preview-type-pill">
								<span class="bp-preview-type-dot bp-tone-visual">
									<svg class="bp-icon bp-icon-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
										<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Zm13 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
									</svg>
								</span>
								Visual
							</span>
							<span class="bp-preview-type-pill">
								<span class="bp-preview-type-dot bp-tone-auditori">
									<svg class="bp-icon bp-icon-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
										<path d="M3 10v4h4l5 4V6l-5 4H3Zm13-1a4 4 0 0 1 0 6m3-9a8 8 0 0 1 0 12" />
									</svg>
								</span>
								Auditori
							</span>
							<span class="bp-preview-type-pill">
								<span class="bp-preview-type-dot bp-tone-kinestetik">
									<svg class="bp-icon bp-icon-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
										<path d="M8 13V6a1.5 1.5 0 0 1 3 0v5-7a1.5 1.5 0 0 1 3 0v7-5a1.5 1.5 0 0 1 3 0v6-3a1.5 1.5 0 0 1 3 0v6a6 6 0 0 1-6 6h-2c-2 0-3-1-4-2.5L4 13a1.5 1.5 0 0 1 2-2l2 2Z" />
									</svg>
								</span>
								Kinestetik
							</span>
						</div>
					</div>
				</div>
			</section>

			<section aria-labelledby="bp-problem-title" class="bp-section-band bp-section-white">
				<div class="bp-wrap">
					<div class="bp-section-head">
						<span class="bp-section-tag">RELATE NGGAK, NIH?</span>
						<h2 id="bp-problem-title" class="bp-section-title">
							Pernah Merasa Sudah Belajar Lama, Tapi Materi Tetap Nggak Masuk?
						</h2>
					</div>

					<div class="bp-info-grid">
						<article class="bp-info-card">
							<span class="bp-info-icon bp-tone-rose" aria-hidden="true">
								<svg class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M7 3h8l4 4v14H5V3h2Zm7 0v5h5M8 12h8m-8 4h6" />
								</svg>
							</span>
							<h3 class="bp-info-card-title">Catatan penuh tapi cepat lupa</h3>
							<p class="bp-info-card-text">Bingung cara merangkum materi yang efektif.</p>
						</article>

						<article class="bp-info-card">
							<span class="bp-info-icon bp-tone-amber" aria-hidden="true">
								<svg class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M9 3H6a3 3 0 0 0-3 3v3m12-6h3a3 3 0 0 1 3 3v3m0 6v3a3 3 0 0 1-3 3h-3m-6 0H6a3 3 0 0 1-3-3v-3m12-3a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
								</svg>
							</span>
							<h3 class="bp-info-card-title">Gampang bosan &amp; hilang fokus</h3>
							<p class="bp-info-card-text">Baru 15 menit baca buku sudah terdistraksi.</p>
						</article>

						<article class="bp-info-card">
							<span class="bp-info-icon bp-tone-violet" aria-hidden="true">
								<svg class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.9M16 3a4 4 0 0 1 0 8M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
								</svg>
							</span>
							<h3 class="bp-info-card-title">Asal ikut cara belajar teman</h3>
							<p class="bp-info-card-text">Padahal cara belajar setiap orang berbeda.</p>
						</article>
					</div>
				</div>
			</section>

			<section aria-labelledby="bp-benefits-title" class="bp-section-band">
				<div class="bp-wrap">
					<div class="bp-section-head">
						<span class="bp-section-tag">MANFAAT KUIS</span>
						<h2 id="bp-benefits-title" class="bp-section-title">Kenapa Harus Coba BelajarPas?</h2>
					</div>

					<div class="bp-info-grid">
						<article class="bp-info-card">
							<span class="bp-info-icon bp-tone-visual" aria-hidden="true">
								<svg class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M12 8v4l2.5 1.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
								</svg>
							</span>
							<h3 class="bp-info-card-title">Cepat &amp; Praktis (&plusmn;2 Menit)</h3>
							<p class="bp-info-card-text">Hanya 8 pertanyaan pilihan ganda yang relevan dengan keseharian pelajar.</p>
						</article>

						<article class="bp-info-card">
							<span class="bp-info-icon bp-tone-auditori" aria-hidden="true">
								<svg class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M7 11V7a5 5 0 0 1 10 0v4M5 11h14v10H5V11Zm7 4v2" />
								</svg>
							</span>
							<h3 class="bp-info-card-title">Tanpa Ribet &amp; Gratis</h3>
							<p class="bp-info-card-text">Tidak perlu login atau buat akun. Cukup isi nama &amp; email simulasi untuk lihat hasil.</p>
						</article>

						<article class="bp-info-card">
							<span class="bp-info-icon bp-tone-kinestetik" aria-hidden="true">
								<svg class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M9 18h6m-5 3h4M8 15a6 6 0 1 1 8 0c-.6.5-1 1-1 3H9c0-2-.4-2.5-1-3Z" />
								</svg>
							</span>
							<h3 class="bp-info-card-title">Tips Langsung Bisa Dipakai</h3>
							<p class="bp-info-card-text">Dapatkan 4 rekomendasi metode belajar praktis sesuai hasil tesmu.</p>
						</article>
					</div>
				</div>
			</section>

			<section aria-labelledby="bp-steps-title" class="bp-section-band bp-section-white">
				<div class="bp-wrap">
					<div class="bp-section-head">
						<span class="bp-section-tag">3 LANGKAH MUDAH</span>
						<h2 id="bp-steps-title" class="bp-section-title">Cara Kerjanya Super Simpel</h2>
					</div>

					<ol class="bp-steps-grid">
						<li class="bp-step-card">
							<div class="bp-step-card-top">
								<span class="bp-step-num">1</span>
								<svg aria-hidden="true" class="bp-icon bp-icon-lg bp-text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M7 3h8l4 4v14H5V3h2Zm7 0v5h5M8 12h8m-8 4h6" />
								</svg>
							</div>
							<h3 class="bp-info-card-title">Jawab 8 Pertanyaan</h3>
							<p class="bp-info-card-text">Pilih kebiasaan yang paling menggambarkan dirimu saat belajar.</p>
						</li>

						<li class="bp-step-card">
							<div class="bp-step-card-top">
								<span class="bp-step-num">2</span>
								<svg aria-hidden="true" class="bp-icon bp-icon-lg bp-text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M3 5h18v14H3V5Zm0 1 9 7 9-7" />
								</svg>
							</div>
							<h3 class="bp-info-card-title">Isi Nama &amp; Email</h3>
							<p class="bp-info-card-text">Masukkan nama dan email simulasi sebelum hasil kuis ditampilkan.</p>
						</li>

						<li class="bp-step-card">
							<div class="bp-step-card-top">
								<span class="bp-step-num">3</span>
								<svg aria-hidden="true" class="bp-icon bp-icon-lg bp-text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M12 2.5 14.4 9.6 21.5 12l-7.1 2.4L12 21.5l-2.4-7.1L2.5 12l7.1-2.4L12 2.5ZM19 2v4m-2-2h4" />
								</svg>
							</div>
							<h3 class="bp-info-card-title">Lihat Hasil &amp; Tips</h3>
							<p class="bp-info-card-text">Ketahui tipe Visual, Auditori, atau Kinestetik lengkap dengan persentase &amp; 4 tips belajar.</p>
						</li>
					</ol>
				</div>
			</section>

			<section aria-labelledby="bp-cta-title" class="bp-wrap bp-cta-band">
				<div class="bp-cta-banner">
					<svg aria-hidden="true" class="bp-cta-bg-svg" viewBox="0 0 1100 285" fill="none" preserveAspectRatio="xMidYMid slice">
						<g stroke="white" opacity="0.23">
							<circle cx="18" cy="270" r="80" />
							<circle cx="18" cy="270" r="120" />
							<circle cx="18" cy="270" r="160" />
							<circle cx="1080" cy="16" r="80" />
							<circle cx="1080" cy="16" r="120" />
							<circle cx="1080" cy="16" r="160" />
						</g>
						<path d="M136 56q1 12 13 13-12 1-13 13-1-12-13-13 12-1 13-13Zm823 133q1 12 13 13-12 1-13 13-1-12-13-13 12-1 13-13Z" fill="white" opacity="0.5" />
					</svg>
					<h2 id="bp-cta-title" class="bp-cta-title">Siap Tahu Cara Belajar yang Paling Pas Buat Kamu?</h2>
					<p class="bp-cta-sub">Gratis, cepat, dan langsung keluar hasilnya.</p>
					<button
						type="button"
						class="bp-btn-cta-white"
						data-bp-action="start"
						data-bp-source="bottom_cta"
						data-gtm-event="start_quiz_cta"
					>
						Mulai Kuis Sekarang
						<svg aria-hidden="true" class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
							<path d="M4 12h15m-6-6 6 6-6 6" />
						</svg>
					</button>
				</div>
			</section>
		</div>

		<!-- ===================== QUIZ / FORM / RESULT VIEW ===================== -->
		<div class="bp-wrap bp-quiz-shell bp-view-quiz"<?php echo ( 'full' === $mode ) ? ' hidden' : ''; ?>>
			<div class="bp-quiz-container">
				<button type="button" class="bp-btn-back-link" data-bp-action="home"<?php echo ( 'quiz' === $mode ) ? ' hidden' : ''; ?>>
					<svg aria-hidden="true" class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
						<path d="M20 12H5m6-6-6 6 6 6" />
					</svg>
					Kembali ke pengantar
				</button>

				<section class="bp-quiz-card" aria-live="polite">
					<div class="bp-progress-wrap" data-bp-el="progressWrap">
						<div class="bp-progress-labels">
							<span class="bp-text-brand" data-bp-el="progressStepLabel">Pertanyaan 1 dari 8</span>
							<span class="bp-text-muted" data-bp-el="progressAnsweredLabel">0 / 8 dijawab</span>
						</div>
						<div class="bp-progress-track" role="progressbar" aria-label="Progres kuis" aria-valuemin="0" aria-valuenow="0" aria-valuemax="8" data-bp-el="progressBar">
							<div class="bp-progress-fill" data-bp-el="progressFill"></div>
						</div>
					</div>

					<!-- Stage 1: Question -->
					<div class="bp-stage-panel" data-bp-el="stageQuestion">
						<h2 tabindex="-1" class="bp-card-heading" data-bp-el="questionTitle"></h2>
						<p class="bp-card-sub">Pilih satu jawaban yang paling cocok dengan kebiasaanmu.</p>
						<div role="radiogroup" class="bp-options-list" data-bp-el="optionsList"></div>

						<div class="bp-card-actions">
							<button type="button" class="bp-btn-secondary" data-bp-el="btnPrev" hidden>Kembali</button>
							<button type="button" class="bp-btn-primary" data-bp-el="btnNext" disabled>
								<span data-bp-el="btnNextLabel">Lanjut</span>
								<svg aria-hidden="true" class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M4 12h15m-6-6 6 6-6 6" />
								</svg>
							</button>
						</div>
					</div>

					<!-- Stage 2: Lead Capture Form -->
					<div class="bp-stage-panel" data-bp-el="stageLead" hidden>
						<h2 tabindex="-1" class="bp-card-heading" data-bp-el="leadHeading">Hasilmu hampir siap!</h2>
						<p class="bp-card-sub" data-bp-el="demoNote">
							Isi nama dan email untuk melihat hasil gaya belajar dan 4 tips praktis yang cocok untukmu.
						</p>

						<form class="bp-lead-form" novalidate data-bp-el="leadForm" data-gtm-form="lead_capture">
							<div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">
								<label>
									Website
									<input type="text" name="website_url" tabindex="-1" autocomplete="off" value="" data-bp-el="honeypot" />
								</label>
							</div>
							<div class="bp-field-group">
								<label class="bp-field-label">
									Nama Lengkap
									<input
										name="fullname"
										type="text"
										required
										minlength="2"
										maxlength="60"
										autocomplete="name"
										placeholder="Contoh: Rani Pratama"
										class="bp-field-input"
										data-bp-el="inputName"
									/>
								</label>
								<p class="bp-field-error" role="alert" data-bp-el="errorName" hidden></p>
							</div>

							<div class="bp-field-group">
								<label class="bp-field-label">
									Email
									<input
										name="email"
										type="email"
										required
										autocomplete="email"
										placeholder="rani@example.com"
										class="bp-field-input"
										data-bp-el="inputEmail"
									/>
								</label>
								<p class="bp-field-error" role="alert" data-bp-el="errorEmail" hidden></p>
							</div>

							<div class="bp-card-actions bp-form-actions">
								<button type="button" class="bp-btn-secondary" data-bp-el="btnLeadBack">Kembali</button>
								<button type="submit" class="bp-btn-primary" data-gtm-event="Lead">
									Lihat Hasil Saya
									<svg aria-hidden="true" class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
										<path d="M4 12h15m-6-6 6 6-6 6" />
									</svg>
								</button>
							</div>
						</form>
					</div>

					<!-- Stage 3: Result -->
					<div class="bp-stage-panel" data-bp-el="stageResult" hidden>
						<span class="bp-section-tag">
							<svg aria-hidden="true" class="bp-icon bp-icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
								<path d="M12 2.5 14.4 9.6 21.5 12l-7.1 2.4L12 21.5l-2.4-7.1L2.5 12l7.1-2.4L12 2.5ZM19 2v4m-2-2h4" />
							</svg>
							HASIL KUISMU
						</span>

						<h2 tabindex="-1" class="bp-result-heading" data-bp-el="resultHeading"></h2>
						<p class="bp-result-desc" data-bp-el="resultDesc"></p>
						<p class="bp-result-tie-note" data-bp-el="resultTieNote" hidden></p>

						<div class="bp-scores-block" aria-label="Ringkasan persentase skor">
							<div class="bp-scores-list" data-bp-el="scoresList"></div>
						</div>

						<div class="bp-tips-box">
							<h3 class="bp-tips-title" data-bp-el="tipsHeading"></h3>
							<ul class="bp-tips-list" data-bp-el="tipsList"></ul>
						</div>

						<div class="bp-result-actions">
							<button type="button" class="bp-btn-primary" data-bp-el="btnRestart" data-gtm-event="restart_quiz">
								Ulangi Kuis
								<svg aria-hidden="true" class="bp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
									<path d="M4 12h15m-6-6 6 6-6 6" />
								</svg>
							</button>
							<button type="button" class="bp-btn-secondary" data-bp-el="btnShare" data-gtm-event="share_result">
								Bagikan Hasil
							</button>
							<button type="button" class="bp-btn-secondary" data-bp-action="home"<?php echo ( 'quiz' === $mode ) ? ' hidden' : ''; ?>>
								Kembali ke Beranda
							</button>
						</div>
						<p class="bp-share-feedback" role="status" aria-live="polite" data-bp-el="shareFeedback" hidden></p>
					</div>
				</section>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'belajarpas_kuis', 'belajarpas_kuis_shortcode' );

/**
 * Use full-width clean canvas template on standalone pages whose primary content
 * is the [belajarpas_kuis] shortcode (unless edited with Elementor).
 *
 * @param string $template Current template path.
 * @return string
 */
function belajarpas_kuis_canvas_template( $template ) {
	if ( ! is_singular( 'page' ) ) {
		return $template;
	}

	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return $template;
	}

	// If the page is built with Elementor, let Elementor control the layout.
	if ( get_post_meta( $post->ID, '_elementor_edit_mode', true ) === 'builder' ) {
		return $template;
	}

	$stripped = trim( wp_strip_all_tags( preg_replace( '/<!--.*?-->/s', '', $post->post_content ) ) );
	if ( preg_match( '/^\[belajarpas_kuis(?:\s+[^\]]*)?\]$/', $stripped ) ) {
		$canvas = plugin_dir_path( __FILE__ ) . 'templates/canvas.php';
		if ( file_exists( $canvas ) ) {
			return $canvas;
		}
	}

	return $template;
}
add_filter( 'template_include', 'belajarpas_kuis_canvas_template', 99 );
