<?php
/**
 * Komponen kartu program pelatihan.
 *
 * @package FreshConsultant
 */

$post_id     = get_the_ID();
$kategori    = wp_get_post_terms( $post_id, 'kategori_pelatihan', array( 'fields' => 'names' ) );
$lokasi      = wp_get_post_terms( $post_id, 'lokasi_pelatihan', array( 'fields' => 'names' ) );
$metode      = wp_get_post_terms( $post_id, 'metode_pelatihan', array( 'fields' => 'names' ) );
$tanggal     = get_post_meta( $post_id, '_fc_tanggal_tampil', true ) ?: 'Jadwal Menyusul';

$kategori_label = ! empty( $kategori ) ? $kategori[0] : 'K3 & Safety';
$lokasi_label   = ! empty( $lokasi ) ? $lokasi[0] : 'Yogyakarta';
$metode_raw     = ! empty( $metode ) ? $metode[0] : 'Online';
$metode_badge   = ( stripos( $metode_raw, 'Offline' ) !== false ) ? 'Offline' : $metode_raw;

// Fallback thumbnail profesional jika Featured Image belum diunggah di WP Admin
$thumb_url = get_the_post_thumbnail_url( $post_id, 'medium' );
if ( ! $thumb_url ) {
	$thumb_url = 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=400&q=80';
}
?>

<article class="fc-course-card fc-reveal">
	<a href="<?php the_permalink(); ?>" class="fc-course-card__link">
		<div class="fc-course-card__thumb">
			<span class="fc-course-card__badge"><?php echo esc_html( $metode_badge ); ?></span>
			<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
		</div>

		<div class="fc-course-card__body">
			<h3 class="fc-course-card__title"><?php the_title(); ?></h3>
			<p class="fc-course-card__meta">
				<span><?php echo esc_html( $kategori_label ); ?></span>
				<span class="fc-course-card__sep">|</span>
				<span><?php echo esc_html( $lokasi_label ); ?></span>
			</p>
			<p class="fc-course-card__date">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<rect x="3" y="4" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.8"/>
					<path d="M16 2V6M8 2V6M3 10H21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
				</svg>
				<span><?php echo esc_html( $tanggal ); ?></span>
			</p>
		</div>
	</a>
</article>