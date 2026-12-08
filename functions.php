<?php
/**
 * Fungsi utama dan setup tema FRESH Consultant.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.1' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

/**
 * Setup dukungan fitur bawaan WordPress.
 */
function fc_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama Header', 'fresh-consultant' ),
			'footer'  => __( 'Menu Navigasi Footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Memuat Google Fonts, stylesheet modular, dan script per halaman.
 */
function fc_enqueue_assets(): void {
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fc-main-style',
		FC_THEME_URI . '/assets/css/main.css',
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fc-catalog-style',
		FC_THEME_URI . '/assets/css/catalog.css',
		array( 'fc-main-style' ),
		FC_THEME_VERSION
	);

	wp_enqueue_script(
		'fc-main-script',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'fc-catalog-script',
		FC_THEME_URI . '/assets/js/catalog.js',
		array( 'fc-main-script' ),
		FC_THEME_VERSION,
		true
	);

	if ( is_singular( 'pelatihan' ) ) {
		wp_enqueue_style(
			'fc-detail-style',
			FC_THEME_URI . '/assets/css/detail.css',
			array( 'fc-main-style', 'fc-catalog-style' ),
			FC_THEME_VERSION
		);

		wp_enqueue_script(
			'fc-detail-script',
			FC_THEME_URI . '/assets/js/detail.js',
			array( 'fc-main-script' ),
			FC_THEME_VERSION,
			true
		);
	}

	if ( is_page( array( 'pendaftaran-pelatihan', 'pendaftaran' ) ) || is_page_template( 'page-pendaftaran.php' ) ) {
		wp_enqueue_style(
			'fc-registration-style',
			FC_THEME_URI . '/assets/css/registration.css',
			array( 'fc-main-style' ),
			FC_THEME_VERSION
		);

		wp_enqueue_script(
			'fc-registration-script',
			FC_THEME_URI . '/assets/js/registration.js',
			array( 'fc-main-script' ),
			FC_THEME_VERSION,
			true
		);
	}

	wp_localize_script(
		'fc-main-script',
		'fcConfig',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'fc_ajax_nonce' ),
			'homeUrl' => home_url( '/' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Menentukan apakah halaman aktif menggunakan header transparan di atas hero gelap.
 */
function fc_is_transparent_header(): bool {
	return is_front_page() || is_home() || is_post_type_archive( 'pelatihan' );
}

/**
 * Mengambil URL halaman Pendaftaran Pelatihan.
 */
function fc_get_registration_url(): string {
	$page = get_page_by_path( 'pendaftaran-pelatihan' ) ?: get_page_by_path( 'pendaftaran' );
	if ( $page ) {
		return (string) get_permalink( $page->ID );
	}
	return home_url( '/pendaftaran-pelatihan/' );
}

/**
 * Render logo SVG FRESH Consultant.
 */
function fc_render_logo( string $variant = 'dark' ): void {
	$text_color = ( 'light' === $variant ) ? '#FFFFFF' : '#1851A8';
	$arc_color  = ( 'light' === $variant ) ? 'rgba(255,255,255,0.65)' : '#2563EB';
	?>
	<span class="fc-logo" aria-label="FRESH Consultant">
		<svg width="112" height="36" viewBox="0 0 112 36" fill="none" xmlns="http://www.w3.org/2000/svg" role="img">
			<path d="M12 10C26 2 68 1 94 7" stroke="<?php echo esc_attr( $arc_color ); ?>" stroke-width="1.6" stroke-linecap="round"/>
			<path d="M18 29C42 35 76 34 100 26" stroke="<?php echo esc_attr( $arc_color ); ?>" stroke-width="1.6" stroke-linecap="round"/>
			<text x="56" y="17" text-anchor="middle" fill="<?php echo esc_attr( $text_color ); ?>" font-family="Georgia, serif" font-weight="700" font-size="13" letter-spacing="1.2">FRESH</text>
			<text x="56" y="27" text-anchor="middle" fill="<?php echo esc_attr( $text_color ); ?>" font-family="Plus Jakarta Sans, sans-serif" font-weight="700" font-size="10.5" letter-spacing="0.4">Consultant</text>
		</svg>
	</span>
	<?php
}

// Muat modul backend & AJAX tema
require_once FC_THEME_DIR . '/inc/post-types.php';
require_once FC_THEME_DIR . '/inc/meta-boxes.php';
require_once FC_THEME_DIR . '/inc/seeder.php';
require_once FC_THEME_DIR . '/inc/ajax-catalog.php';
require_once FC_THEME_DIR . '/inc/ajax-forms.php';