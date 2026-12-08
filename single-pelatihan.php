<?php
/**
 * Halaman Detail Program Pelatihan (Design1.2.png).
 *
 * @package FreshConsultant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$post_id = get_the_ID();

	$badge_sertifikat = get_post_meta( $post_id, '_fc_badge_sertifikat', true ) ?: 'Termasuk Sertifikat Kompetensi Resmi (Lulus Ujian Evaluasi)';
	$tanggal_tampil   = get_post_meta( $post_id, '_fc_tanggal_tampil', true ) ?: 'Jadwal Menyusul';

	$metode_terms = wp_get_post_terms( $post_id, 'metode_pelatihan', array( 'fields' => 'names' ) );
	$lokasi_terms = wp_get_post_terms( $post_id, 'lokasi_pelatihan', array( 'fields' => 'names' ) );
	$metode_label = ! empty( $metode_terms ) ? $metode_terms[0] : 'Tatap Muka (Offline)';
	$lokasi_label = ! empty( $lokasi_terms ) ? $lokasi_terms[0] : 'Yogyakarta';

	$parse_lines = static function ( string $raw ): array {
		$lines = preg_split( '/\r\n|\r|\n/', trim( $raw ) );
		return array_values( array_filter( array_map( 'trim', $lines ?: array() ) ) );
	};

	$modul_dasar     = $parse_lines( (string) get_post_meta( $post_id, '_fc_modul_dasar', true ) );
	$modul_inti      = $parse_lines( (string) get_post_meta( $post_id, '_fc_modul_inti', true ) );
	$modul_penunjang = $parse_lines( (string) get_post_meta( $post_id, '_fc_modul_penunjang', true ) );
	$persyaratan     = $parse_lines( (string) get_post_meta( $post_id, '_fc_persyaratan', true ) );
	$fasilitas       = $parse_lines( (string) get_post_meta( $post_id, '_fc_fasilitas', true ) );
	$training_method = $parse_lines( (string) get_post_meta( $post_id, '_fc_training_method', true ) );
	$jadwal_lines    = $parse_lines( (string) get_post_meta( $post_id, '_fc_jadwal', true ) );

	$hero_img = get_the_post_thumbnail_url( $post_id, 'large' );
	if ( ! $hero_img ) {
		$hero_img = 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=900&q=80';
	}

	$modul_groups = array(
		'Kelompok Dasar'     => $modul_dasar,
		'Kelompok Inti'      => $modul_inti,
		'Kelompok Penunjang' => $modul_penunjang,
	);

	$check_svg = '<svg class="fc-check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.6"/><path d="M8.5 12.3L10.8 14.6L15.8 9.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	?>

	<main class="fc-detail-page">
		<!-- Hero Split Detail -->
		<section class="fc-detail-hero">
			<div class="fc-container fc-detail-hero__grid">
				<div class="fc-detail-hero__info fc-reveal">
					<h1 class="fc-detail-hero__title"><?php the_title(); ?></h1>

					<div class="fc-cert-pill">
						<?php echo $check_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $badge_sertifikat ); ?></span>
					</div>

					<div class="fc-detail-hero__cta">
						<a href="#fc-detail-form" class="fc-btn fc-btn--primary" id="fc-scroll-to-form">
							Daftar Pelatihan Sekarang
						</a>
					</div>
				</div>

				<div class="fc-detail-hero__media fc-reveal">
					<div class="fc-detail-hero__dots" aria-hidden="true"></div>
					<div class="fc-detail-hero__img-wrap">
						<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php the_title_attribute(); ?>">
					</div>
				</div>
			</div>
		</section>

		<!-- Quick Info Strip -->
		<section class="fc-info-strip" aria-label="Ringkasan Pelaksanaan">
			<div class="fc-container fc-info-strip__grid">
				<div class="fc-info-strip__item">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<rect x="3" y="4" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.8"/>
						<path d="M16 2V6M8 2V6M3 10H21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
					</svg>
					<span><?php echo esc_html( $tanggal_tampil ); ?></span>
				</div>

				<div class="fc-info-strip__item">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<rect x="3" y="4" width="18" height="12" rx="2" stroke="currentColor" stroke-width="1.8"/>
						<path d="M8 20H16M12 16V20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
					</svg>
					<span><?php echo esc_html( $metode_label ); ?></span>
				</div>

				<div class="fc-info-strip__item">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M12 21C16 17.4 19 14.1 19 10.2C19 6.2 15.9 3 12 3C8.1 3 5 6.2 5 10.2C5 14.1 8 17.4 12 21Z" stroke="currentColor" stroke-width="1.8"/>
						<circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"/>
					</svg>
					<span><?php echo esc_html( $lokasi_label ); ?></span>
				</div>
			</div>
		</section>

		<!-- Sticky Anchor Tabs -->
		<nav class="fc-detail-tabs" aria-label="Navigasi Bagian Pelatihan">
			<div class="fc-container fc-detail-tabs__list">
				<a href="#overview" class="fc-detail-tab is-active">Overview</a>
				<a href="#kurikulum" class="fc-detail-tab">Kurikulum</a>
				<a href="#persyaratan" class="fc-detail-tab">Persyaratan</a>
				<a href="#fasilitas" class="fc-detail-tab">Fasilitas</a>
				<a href="#training-method" class="fc-detail-tab">Training Method</a>
				<a href="#jadwal" class="fc-detail-tab">Jadwal</a>
			</div>
		</nav>

		<!-- Main 2-Column Content + Sticky Form -->
		<section class="fc-detail-body">
			<div class="fc-container fc-detail-layout">
				<!-- Kolom Kiri: Konten Detail -->
				<div class="fc-detail-main">
					<!-- Overview -->
					<div id="overview" class="fc-detail-block fc-scroll-section">
						<h2 class="fc-detail-heading">Tentang Pelatihan</h2>
						<div class="fc-detail-prose">
							<?php the_content(); ?>
						</div>
					</div>

					<!-- Kurikulum / Modul -->
					<div id="kurikulum" class="fc-detail-block fc-scroll-section">
						<h2 class="fc-detail-heading">Modul yang Dipelajari</h2>
						<div class="fc-accordions">
							<?php foreach ( $modul_groups as $group_title => $items ) : ?>
								<?php if ( empty( $items ) ) : continue; endif; ?>
								<div class="fc-accordion is-open">
									<button type="button" class="fc-accordion__trigger" aria-expanded="true">
										<span><?php echo esc_html( $group_title ); ?></span>
										<svg class="fc-accordion__chevron" width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true">
											<path d="M5 12.5L10 7.5L15 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
									</button>
									<div class="fc-accordion__panel">
										<ul class="fc-checklist">
											<?php foreach ( $items as $item ) : ?>
												<li>
													<?php echo $check_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<span><?php echo esc_html( $item ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- Persyaratan Peserta -->
					<?php if ( ! empty( $persyaratan ) ) : ?>
						<div id="persyaratan" class="fc-detail-block fc-scroll-section">
							<h2 class="fc-detail-heading">Persyaratan Peserta</h2>
							<div class="fc-list-box">
								<ul class="fc-checklist">
									<?php foreach ( $persyaratan as $item ) : ?>
										<li>
											<?php echo $check_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endif; ?>

					<!-- Fasilitas -->
					<?php if ( ! empty( $fasilitas ) ) : ?>
						<div id="fasilitas" class="fc-detail-block fc-scroll-section">
							<h2 class="fc-detail-heading">Fasilitas</h2>
							<div class="fc-list-box">
								<ul class="fc-checklist">
									<?php foreach ( $fasilitas as $item ) : ?>
										<li>
											<?php echo $check_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endif; ?>

					<!-- Training Method -->
					<?php if ( ! empty( $training_method ) ) : ?>
						<div id="training-method" class="fc-detail-block fc-scroll-section">
							<h2 class="fc-detail-heading">Training Method</h2>
							<div class="fc-list-box">
								<ul class="fc-checklist">
									<?php foreach ( $training_method as $item ) : ?>
										<li>
											<?php echo $check_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endif; ?>

					<!-- Jadwal Pelatihan Tersedia -->
					<div id="jadwal" class="fc-detail-block fc-scroll-section">
						<h2 class="fc-detail-heading">Jadwal Pelatihan Tersedia</h2>
						<div class="fc-table-wrap">
							<table class="fc-schedule-table">
								<thead>
									<tr>
										<th>Tanggal</th>
										<th>Tempat</th>
										<th>Kota</th>
									</tr>
								</thead>
								<tbody>
									<?php if ( ! empty( $jadwal_lines ) ) : ?>
										<?php foreach ( $jadwal_lines as $row ) : ?>
											<?php
											$cols   = array_map( 'trim', explode( '|', $row ) );
											$tgl    = $cols[0] ?? $tanggal_tampil;
											$tempat = $cols[1] ?? '-';
											$kota   = $cols[2] ?? $lokasi_label;
											?>
											<tr>
												<td><strong><?php echo esc_html( $tgl ); ?></strong></td>
												<td><?php echo esc_html( $tempat ); ?></td>
												<td><?php echo esc_html( $kota ); ?></td>
											</tr>
										<?php endforeach; ?>
									<?php else : ?>
										<tr>
											<td><strong><?php echo esc_html( $tanggal_tampil ); ?></strong></td>
											<td>-</td>
											<td><?php echo esc_html( $lokasi_label ); ?></td>
										</tr>
									<?php endif; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<!-- Kolom Kanan: Form Pendaftaran Sticky -->
				<aside class="fc-detail-sidebar" id="fc-detail-form">
					<div class="fc-sidebar-card">
						<form id="fc-detail-reg-form" class="fc-form" novalidate>
							<input type="hidden" name="sumber" value="Sidebar Detail Pelatihan">

							<div class="fc-form-alert" id="fc-detail-form-alert" hidden></div>

							<div class="fc-field">
								<label for="fc_det_nama">Nama Lengkap <span class="fc-req">*</span></label>
								<input type="text" id="fc_det_nama" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>
								<span class="fc-field-error" data-error-for="nama_lengkap"></span>
							</div>

							<div class="fc-field">
								<label for="fc_det_perusahaan">Nama Perusahaan <span class="fc-req">*</span></label>
								<input type="text" id="fc_det_perusahaan" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required>
								<span class="fc-field-error" data-error-for="nama_perusahaan"></span>
							</div>

							<div class="fc-field">
								<label for="fc_det_email">Email <span class="fc-req">*</span></label>
								<input type="email" id="fc_det_email" name="email" placeholder="Masukkan email Anda" required>
								<span class="fc-field-error" data-error-for="email"></span>
							</div>

							<div class="fc-field">
								<label for="fc_det_hp">No Hp <span class="fc-req">*</span></label>
								<input type="tel" id="fc_det_hp" name="no_hp" placeholder="Masukkan nomor HP Anda" required>
								<span class="fc-field-error" data-error-for="no_hp"></span>
							</div>

							<div class="fc-field">
								<label for="fc_det_judul">Judul Pelatihan <span class="fc-req">*</span></label>
								<input type="text" id="fc_det_judul" name="judul_pelatihan" value="<?php echo esc_attr( get_the_title() ); ?>" placeholder="Masukkan judul pelatihan" required>
								<span class="fc-field-error" data-error-for="judul_pelatihan"></span>
							</div>

							<div class="fc-field">
								<label for="fc_det_pesan">Pesan <span class="fc-req">*</span></label>
								<textarea id="fc_det_pesan" name="pesan" rows="3" placeholder="Tulis pesan Anda" required></textarea>
								<span class="fc-field-error" data-error-for="pesan"></span>
							</div>

							<button type="submit" class="fc-btn fc-btn--primary fc-btn--block" id="fc-detail-submit-btn">
								<span class="fc-btn__text">Daftar Pelatihan Sekarang</span>
							</button>
						</form>
					</div>
				</aside>
			</div>
		</section>

		<!-- Pelatihan Terkait -->
		<?php
		$related_query = new WP_Query(
			array(
				'post_type'      => 'pelatihan',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'post__not_in'   => array( $post_id ),
				'orderby'        => 'rand',
			)
		);

		if ( $related_query->have_posts() ) :
			?>
			<section class="fc-section fc-section--tint">
				<div class="fc-container">
					<h2 class="fc-section__title">Pelatihan yang Mungkin Anda Butuhkan</h2>
					<div class="fc-course-grid">
						<?php
						while ( $related_query->have_posts() ) :
							$related_query->the_post();
							get_template_part( 'template-parts/card-pelatihan' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>

<?php
endwhile;

get_footer();