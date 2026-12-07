<?php
/**
 * Halaman Utama / Katalog Program Pelatihan (Design1.1.png).
 *
 * @package FreshConsultant
 */

get_header();

$initial_q = sanitize_text_field( wp_unslash( $_GET['q'] ?? '' ) );

$kategori_terms    = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$metode_terms      = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$sertifikasi_terms = get_terms( array( 'taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false ) );
$lokasi_terms      = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );

$sert_initial     = fc_render_pelatihan_section( 'sertifikasi', array( 'q' => $initial_q, 'paged' => 1 ) );
$non_sert_initial = fc_render_pelatihan_section( 'non-sertifikasi', array( 'q' => $initial_q, 'paged' => 1 ) );
?>

<main class="fc-catalog-page">
	<!-- Hero Section -->
	<section class="fc-hero">
		<div class="fc-hero__overlay"></div>
		<div class="fc-container fc-hero__content">
			<span class="fc-hero__eyebrow fc-reveal">Program Pelatihan</span>
			<h1 class="fc-hero__title fc-reveal">
				Kembangkan Kompetensi, Siapkan<br>Diri untuk Tantangan Profesional
			</h1>
		</div>
	</section>

	<!-- Search & Filter Bar -->
	<section class="fc-filter-section" aria-label="Pencarian dan Filter Pelatihan">
		<div class="fc-container">
			<form id="fc-catalog-filter-form" class="fc-filter-form">
				<div class="fc-search-row">
					<div class="fc-search-input-wrap">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
							<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
							<path d="M20 20L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
						</svg>
						<input
							type="search"
							id="fc-filter-q"
							name="q"
							value="<?php echo esc_attr( $initial_q ); ?>"
							placeholder="Cari pelatihan atau kompetensi..."
							aria-label="Cari pelatihan atau kompetensi"
						>
					</div>
					<button type="submit" class="fc-btn fc-btn--primary">Cari Pelatihan</button>
				</div>

				<div class="fc-filter-pills">
					<select id="fc-filter-kategori" name="kategori" class="fc-select-pill" aria-label="Filter Kategori">
						<option value="">Kategori</option>
						<?php if ( ! is_wp_error( $kategori_terms ) ) : ?>
							<?php foreach ( $kategori_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>

					<select id="fc-filter-metode" name="metode" class="fc-select-pill" aria-label="Filter Metode">
						<option value="">Metode</option>
						<?php if ( ! is_wp_error( $metode_terms ) ) : ?>
							<?php foreach ( $metode_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>

					<select id="fc-filter-sertifikasi" name="sertifikasi" class="fc-select-pill" aria-label="Filter Sertifikasi">
						<option value="">Sertifikasi</option>
						<?php if ( ! is_wp_error( $sertifikasi_terms ) ) : ?>
							<?php foreach ( $sertifikasi_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>

					<select id="fc-filter-lokasi" name="lokasi" class="fc-select-pill" aria-label="Filter Lokasi">
						<option value="">Lokasi</option>
						<?php if ( ! is_wp_error( $lokasi_terms ) ) : ?>
							<?php foreach ( $lokasi_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>

					<select id="fc-filter-urutkan" name="urutkan" class="fc-select-pill" aria-label="Urutkan Pelatihan">
						<option value="terdekat">Urutkan</option>
						<option value="terdekat">Jadwal Terdekat</option>
						<option value="terbaru">Terbaru</option>
						<option value="judul_asc">Judul A - Z</option>
						<option value="judul_desc">Judul Z - A</option>
					</select>

					<button type="button" id="fc-filter-reset" class="fc-reset-pill" hidden>Reset Filter</button>
				</div>
			</form>
		</div>
	</section>

	<!-- Seksi 1: Sertifikasi -->
	<section class="fc-section fc-section--white" id="program-sertifikasi">
		<div class="fc-container">
			<div class="fc-section__head">
				<h2 class="fc-section__title">Sertifikasi</h2>
			</div>
			<div id="fc-grid-sertifikasi" class="fc-ajax-region">
				<?php echo $sert_initial['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>

	<!-- Seksi 2: Non Sertifikasi -->
	<section class="fc-section fc-section--tint" id="program-non-sertifikasi">
		<div class="fc-container">
			<div class="fc-section__head">
				<h2 class="fc-section__title">Non Sertifikasi</h2>
			</div>
			<div id="fc-grid-non-sertifikasi" class="fc-ajax-region">
				<?php echo $non_sert_initial['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();