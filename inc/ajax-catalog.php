<?php
/**
 * Query helper dan endpoint AJAX untuk filter & pagination katalog pelatihan.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render grid kartu dan pagination untuk satu kelompok sertifikasi ('Sertifikasi' / 'Non Sertifikasi').
 */
function fc_render_pelatihan_section( string $sertifikasi_slug, array $params = array() ): array {
	$search   = sanitize_text_field( $params['q'] ?? '' );
	$kategori = sanitize_text_field( $params['kategori'] ?? '' );
	$metode   = sanitize_text_field( $params['metode'] ?? '' );
	$lokasi   = sanitize_text_field( $params['lokasi'] ?? '' );
	$urutkan  = sanitize_text_field( $params['urutkan'] ?? 'terdekat' );
	$paged    = max( 1, absint( $params['paged'] ?? 1 ) );

	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'jenis_sertifikasi',
			'field'    => 'slug',
			'terms'    => $sertifikasi_slug,
		),
	);

	if ( $kategori ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => $kategori,
		);
	}

	if ( $metode ) {
		$tax_query[] = array(
			'taxonomy' => 'metode_pelatihan',
			'field'    => 'slug',
			'terms'    => $metode,
		);
	}

	if ( $lokasi ) {
		$tax_query[] = array(
			'taxonomy' => 'lokasi_pelatihan',
			'field'    => 'slug',
			'terms'    => $lokasi,
		);
	}

	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'paged'          => $paged,
		'tax_query'      => $tax_query,
	);

	if ( $search ) {
		$args['s'] = $search;
	}

	switch ( $urutkan ) {
		case 'judul_asc':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'judul_desc':
			$args['orderby'] = 'title';
			$args['order']   = 'DESC';
			break;
		case 'terbaru':
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
		default: // terdekat
			$args['meta_key'] = '_fc_tanggal_sort';
			$args['orderby']  = 'meta_value';
			$args['order']    = 'ASC';
			break;
	}

	$query = new WP_Query( $args );

	ob_start();
	if ( $query->have_posts() ) {
		echo '<div class="fc-course-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/card-pelatihan' );
		}
		echo '</div>';

		$total_pages = (int) $query->max_num_pages;
		if ( $total_pages > 1 ) {
			fc_render_pagination( $sertifikasi_slug, $paged, $total_pages );
		}
	} else {
		echo '<div class="fc-empty-state">';
		echo '<p>Tidak ada program pelatihan yang sesuai dengan filter atau pencarian Anda.</p>';
		echo '</div>';
	}
	wp_reset_postdata();

	return array(
		'html'  => ob_get_clean(),
		'found' => (int) $query->found_posts,
	);
}

/**
 * Render pagination lingkaran sesuai desain (< 1 2 3 >).
 */
function fc_render_pagination( string $group, int $current, int $total ): void {
	?>
	<nav class="fc-pagination" aria-label="Navigasi Halaman" data-group="<?php echo esc_attr( $group ); ?>">
		<button type="button" class="fc-page-btn fc-page-btn--arrow" data-page="<?php echo esc_attr( max( 1, $current - 1 ) ); ?>" <?php disabled( $current <= 1 ); ?> aria-label="Halaman sebelumnya">
			&lsaquo;
		</button>

		<?php for ( $i = 1; $i <= $total; $i++ ) : ?>
			<button type="button" class="fc-page-btn <?php echo ( $i === $current ) ? 'is-active' : ''; ?>" data-page="<?php echo esc_attr( $i ); ?>">
				<?php echo esc_html( $i ); ?>
			</button>
		<?php endfor; ?>

		<button type="button" class="fc-page-btn fc-page-btn--arrow" data-page="<?php echo esc_attr( min( $total, $current + 1 ) ); ?>" <?php disabled( $current >= $total ); ?> aria-label="Halaman berikutnya">
			&rsaquo;
		</button>
	</nav>
	<?php
}

/**
 * Endpoint AJAX: filter, pencarian, urutkan, dan pagination katalog.
 */
function fc_ajax_filter_pelatihan() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$params = array(
		'q'        => sanitize_text_field( wp_unslash( $_POST['q'] ?? '' ) ),
		'kategori' => sanitize_text_field( wp_unslash( $_POST['kategori'] ?? '' ) ),
		'metode'   => sanitize_text_field( wp_unslash( $_POST['metode'] ?? '' ) ),
		'lokasi'   => sanitize_text_field( wp_unslash( $_POST['lokasi'] ?? '' ) ),
		'urutkan'  => sanitize_text_field( wp_unslash( $_POST['urutkan'] ?? 'terdekat' ) ),
	);

	$sertifikasi_filter = sanitize_text_field( wp_unslash( $_POST['sertifikasi'] ?? '' ) );
	$page_sert          = max( 1, absint( $_POST['page_sertifikasi'] ?? 1 ) );
	$page_non_sert      = max( 1, absint( $_POST['page_non_sertifikasi'] ?? 1 ) );

	$sert_data = fc_render_pelatihan_section(
		'sertifikasi',
		array_merge( $params, array( 'paged' => $page_sert ) )
	);

	$non_sert_data = fc_render_pelatihan_section(
		'non-sertifikasi',
		array_merge( $params, array( 'paged' => $page_non_sert ) )
	);

	wp_send_json_success(
		array(
			'sertifikasi'         => $sert_data,
			'non_sertifikasi'     => $non_sert_data,
			'sertifikasi_filter'  => $sertifikasi_filter,
		)
	);
}
add_action( 'wp_ajax_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );
add_action( 'wp_ajax_nopriv_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );