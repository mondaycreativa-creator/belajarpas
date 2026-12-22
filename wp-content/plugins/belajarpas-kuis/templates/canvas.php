<?php
/**
 * Full-width WordPress Canvas Template for BelajarPas Quiz pages.
 * Keeps wp_head() and wp_footer() intact for WP plugins, Admin Bar, GTM, and Meta Pixel,
 * without Twenty Twenty-Five's narrow blog column wrapper.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="theme-color" content="#f8fafc" />
	<?php wp_head(); ?>
	<style>
		html, body {
			margin: 0;
			padding: 0;
			background-color: #f8fafc;
			overflow-x: clip;
		}
		.bp-canvas-shell {
			display: flex;
			flex-direction: column;
			min-height: 100vh;
			font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
			color: #0f172a;
			background-color: #f8fafc;
		}
		.bp-canvas-header {
			border-bottom: 1px solid #e2e8f0;
			background-color: #ffffff;
		}
		.bp-canvas-header-inner {
			width: 100%;
			max-width: 1160px;
			margin-inline: auto;
			padding-inline: 20px;
			min-height: 70px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
		}
		@media (min-width: 640px) {
			.bp-canvas-header-inner {
				padding-inline: 32px;
			}
		}
		.bp-canvas-brand {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			text-decoration: none;
			color: #0f172a;
			font-size: 20px;
			font-weight: 800;
			letter-spacing: -0.055em;
		}
		.bp-canvas-brand-mark {
			display: grid;
			place-items: center;
			width: 36px;
			height: 36px;
			border-radius: 12px;
			background-color: #4f46e5;
			color: #ffffff;
		}
		.bp-canvas-brand-accent {
			color: #4f46e5;
		}
		.bp-canvas-header-cta {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			min-height: 44px;
			padding: 0 16px;
			border-radius: 12px;
			border: 1px solid #c7d2fe;
			background-color: #eef2ff;
			color: #4f46e5;
			font-family: inherit;
			font-size: 14px;
			font-weight: 800;
			cursor: pointer;
			transition: background-color 0.18s ease;
		}
		.bp-canvas-header-cta:hover {
			background-color: #e0e7ff;
		}
		.bp-canvas-main {
			flex: 1;
		}
		.bp-canvas-main .bp-kuis-root {
			border-radius: 0;
		}
		.bp-canvas-footer {
			border-top: 1px solid #e2e8f0;
			background-color: #ffffff;
			padding: 24px 20px;
			text-align: center;
			font-size: 14px;
			font-weight: 500;
			color: #475569;
		}
	</style>
</head>
<body <?php body_class( 'bp-canvas-body' ); ?>>
<?php wp_body_open(); ?>
<div class="bp-canvas-shell">
	<header class="bp-canvas-header">
		<nav aria-label="Navigasi utama" class="bp-canvas-header-inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bp-canvas-brand" aria-label="BelajarPas — Beranda">
				<span class="bp-canvas-brand-mark" aria-hidden="true">
					<svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
						<path d="M12 6.5C9 4.4 5.7 4.2 3 5v13c3-.8 6-.5 9 1.6 3-2.1 6-2.4 9-1.6V5c-2.7-.8-6-.6-9 1.5Zm0 0v13" />
					</svg>
				</span>
				<span>Belajar<span class="bp-canvas-brand-accent">Pas.</span></span>
			</a>
			<button type="button" id="bp-canvas-start-btn" class="bp-canvas-header-cta" data-gtm-event="start_quiz_header">
				Mulai Kuis
				<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
					<path d="M4 12h15m-6-6 6 6-6 6" />
				</svg>
			</button>
		</nav>
	</header>

	<main class="bp-canvas-main">
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
	</main>

	<footer class="bp-canvas-footer">
		&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> BelajarPas &mdash; Proyek Demo Kuis Gaya Belajar
	</footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var headerBtn = document.getElementById('bp-canvas-start-btn');
	if (!headerBtn) return;
	headerBtn.addEventListener('click', function () {
		var startBtn = document.querySelector('.bp-kuis-root [data-bp-action="start"]');
		if (startBtn) startBtn.click();
	});
});
</script>
<?php wp_footer(); ?>
</body>
</html>
