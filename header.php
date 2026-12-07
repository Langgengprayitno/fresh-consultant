<?php
/**
 * Header tema FRESH Consultant.
 *
 * @package FreshConsultant
 */

$is_transparent = fc_is_transparent_header();
$header_class   = $is_transparent ? 'fc-header fc-header--transparent' : 'fc-header fc-header--solid';
$logo_variant   = $is_transparent ? 'light' : 'dark';
$reg_url        = fc_get_registration_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="<?php echo esc_attr( $header_class ); ?>" id="fc-site-header">
	<div class="fc-container fc-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-header__brand" aria-label="<?php bloginfo( 'name' ); ?>">
			<?php fc_render_logo( $logo_variant ); ?>
		</a>

		<nav class="fc-nav" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'fresh-consultant' ); ?>">
			<ul class="fc-nav__list">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-nav__link">Beranda</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#tentang-kami' ) ); ?>" class="fc-nav__link">Tentang Kami</a></li>
				<li class="fc-nav__item--dropdown">
					<button type="button" class="fc-nav__link fc-nav__dropdown-trigger" aria-expanded="false">
						<span>Pelatihan</span>
						<svg width="14" height="14" viewBox="0 0 20 20" fill="none" aria-hidden="true">
							<path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</button>
					<ul class="fc-nav__dropdown">
						<li><a href="<?php echo esc_url( home_url( '/#program-sertifikasi' ) ); ?>">Program Sertifikasi</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#program-non-sertifikasi' ) ); ?>">Program Non Sertifikasi</a></li>
						<li><a href="<?php echo esc_url( $reg_url ); ?>">Pendaftaran Pelatihan</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>" class="fc-nav__link">Artikel</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#aktivitas' ) ); ?>" class="fc-nav__link">Aktivitas</a></li>
				<li><a href="#fc-footer" class="fc-nav__link">Kontak</a></li>
			</ul>
		</nav>

		<div class="fc-header__actions">
			<button type="button" class="fc-icon-btn" id="fc-search-toggle" aria-label="Cari pelatihan">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
					<path d="M20 20L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
			</button>
			<a href="<?php echo esc_url( $reg_url ); ?>" class="fc-btn fc-btn--primary fc-btn--sm">Hubungi Kami</a>
			<button type="button" class="fc-burger" id="fc-mobile-toggle" aria-label="Buka menu navigasi" aria-expanded="false">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>

	<!-- Pencarian Cepat Header -->
	<div class="fc-search-bar" id="fc-header-search" hidden>
		<div class="fc-container">
			<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" class="fc-search-bar__form">
				<input type="search" name="q" placeholder="Cari pelatihan atau kompetensi..." aria-label="Cari pelatihan">
				<button type="submit" class="fc-btn fc-btn--primary fc-btn--sm">Cari</button>
				<button type="button" class="fc-search-bar__close" id="fc-search-close" aria-label="Tutup pencarian">&times;</button>
			</form>
		</div>
	</div>

	<!-- Drawer Navigasi Mobile -->
	<div class="fc-mobile-menu" id="fc-mobile-menu" hidden>
		<div class="fc-container fc-mobile-menu__inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
			<a href="<?php echo esc_url( home_url( '/#tentang-kami' ) ); ?>">Tentang Kami</a>
			<a href="<?php echo esc_url( home_url( '/#program-sertifikasi' ) ); ?>">Pelatihan Sertifikasi</a>
			<a href="<?php echo esc_url( home_url( '/#program-non-sertifikasi' ) ); ?>">Pelatihan Non Sertifikasi</a>
			<a href="<?php echo esc_url( $reg_url ); ?>">Pendaftaran Pelatihan</a>
			<a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>">Artikel</a>
			<a href="<?php echo esc_url( home_url( '/#aktivitas' ) ); ?>">Aktivitas</a>
			<a href="#fc-footer">Kontak</a>
			<a href="<?php echo esc_url( $reg_url ); ?>" class="fc-btn fc-btn--primary">Hubungi Kami</a>
		</div>
	</div>
</header>