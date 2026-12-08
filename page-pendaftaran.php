<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Halaman Pendaftaran Pelatihan 3-Langkah (Design1.3.png).
 *
 * @package FreshConsultant
 */

get_header();

// Ambil daftar judul pelatihan untuk saran autocomplete di Langkah 1
$pelatihan_titles = get_posts(
	array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'fields'         => 'ids',
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

$prefill_judul = sanitize_text_field( wp_unslash( $_GET['pelatihan'] ?? '' ) );
?>

<main class="fc-reg-page">
	<div class="fc-container">
		<div class="fc-reg-card fc-reveal is-visible">
			<!-- Panel Kiri: Visual Navy-Biru -->
			<aside class="fc-reg-visual">
				<div class="fc-reg-visual__copy">
					<h1>Pendaftaran<br>Pelatihan</h1>
					<p>Lengkapi data secara bertahap</p>
				</div>

				<div class="fc-reg-visual__rings" aria-hidden="true"></div>

				<div class="fc-reg-visual__photo">
					<img
						src="https://images.unsplash.com/photo-1581092335397-9583eb92d232?auto=format&fit=crop&w=700&q=80"
						alt="Tim Profesional FRESH Consultant"
					>
				</div>
			</aside>

			<!-- Panel Kanan: Form 3 Langkah -->
			<section class="fc-reg-panel">
				<div id="fc-reg-flow">
					<h2 class="fc-reg-panel__title">Daftarkan kebutuhan pelatihan Anda</h2>

					<!-- Progress Bar 3 Segmen -->
					<div class="fc-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" id="fc-reg-progressbar">
						<span class="fc-progress__bar is-active" data-bar="1"></span>
						<span class="fc-progress__bar" data-bar="2"></span>
						<span class="fc-progress__bar" data-bar="3"></span>
					</div>

					<div class="fc-progress__meta">
						<span id="fc-step-counter">Langkah 1 dari 3</span>
						<span id="fc-step-label">Kebutuhan Pelatihan</span>
					</div>

					<form id="fc-multistep-form" class="fc-ms-form" novalidate>
						<input type="hidden" name="sumber" value="Halaman Pendaftaran 3-Langkah">

						<div class="fc-reg-alert" id="fc-reg-alert" hidden></div>

						<!-- LANGKAH 1: Informasi Pelatihan -->
						<div class="fc-step is-active" data-step="1">
							<h3 class="fc-step__heading">Informasi Pelatihan</h3>

							<div class="fc-ms-grid">
								<div class="fc-ms-field">
									<label for="fc_ms_judul">Judul Pelatihan <span class="fc-req">*</span></label>
									<input
										type="text"
										id="fc_ms_judul"
										name="judul_pelatihan"
										list="fc-pelatihan-datalist"
										value="<?php echo esc_attr( $prefill_judul ); ?>"
										placeholder="Masukkan judul pelatihan"
										required
									>
									<datalist id="fc-pelatihan-datalist">
										<?php foreach ( $pelatihan_titles as $pid ) : ?>
											<option value="<?php echo esc_attr( get_the_title( $pid ) ); ?>"></option>
										<?php endforeach; ?>
									</datalist>
									<span class="fc-ms-error" data-error-for="judul_pelatihan"></span>
								</div>

								<div class="fc-ms-field">
									<label for="fc_ms_peserta">Jumlah Peserta</label>
									<input
										type="text"
										id="fc_ms_peserta"
										name="jumlah_peserta"
										placeholder="Contoh : 10 Peserta"
									>
									<span class="fc-ms-error" data-error-for="jumlah_peserta"></span>
								</div>

								<div class="fc-ms-field fc-ms-field--full">
									<label for="fc_ms_perusahaan">Nama Perusahaan <span class="fc-req">*</span></label>
									<input
										type="text"
										id="fc_ms_perusahaan"
										name="nama_perusahaan"
										placeholder="Masukkan nama perusahaan"
										required
									>
									<span class="fc-ms-error" data-error-for="nama_perusahaan"></span>
								</div>
							</div>

							<div class="fc-step__actions fc-step__actions--end">
								<button type="button" class="fc-btn fc-btn--primary" data-next="2">
									<span>Selanjutnya</span>
									<span aria-hidden="true">&rsaquo;</span>
								</button>
							</div>
						</div>

						<!-- LANGKAH 2: Data Kontak / PIC -->
						<div class="fc-step" data-step="2" hidden>
							<h3 class="fc-step__heading">Data Kontak / PIC</h3>

							<div class="fc-ms-grid">
								<div class="fc-ms-field">
									<label for="fc_ms_nama">Nama Lengkap <span class="fc-req">*</span></label>
									<input
										type="text"
										id="fc_ms_nama"
										name="nama_lengkap"
										placeholder="Masukkan nama lengkap Anda"
										required
									>
									<span class="fc-ms-error" data-error-for="nama_lengkap"></span>
								</div>

								<div class="fc-ms-field">
									<label for="fc_ms_jabatan">Jabatan / Divisi</label>
									<input
										type="text"
										id="fc_ms_jabatan"
										name="jabatan"
										placeholder="Contoh: HRD / HSE Officer"
									>
									<span class="fc-ms-error" data-error-for="jabatan"></span>
								</div>

								<div class="fc-ms-field">
									<label for="fc_ms_email">Email <span class="fc-req">*</span></label>
									<input
										type="email"
										id="fc_ms_email"
										name="email"
										placeholder="Masukkan email aktif Anda"
										required
									>
									<span class="fc-ms-error" data-error-for="email"></span>
								</div>

								<div class="fc-ms-field">
									<label for="fc_ms_hp">No HP / WhatsApp <span class="fc-req">*</span></label>
									<input
										type="tel"
										id="fc_ms_hp"
										name="no_hp"
										placeholder="Contoh: 081234567890"
										required
									>
									<span class="fc-ms-error" data-error-for="no_hp"></span>
								</div>
							</div>

							<div class="fc-step__actions">
								<button type="button" class="fc-btn fc-btn--outline" data-prev="1">
									<span aria-hidden="true">&lsaquo;</span>
									<span>Sebelumnya</span>
								</button>
								<button type="button" class="fc-btn fc-btn--primary" data-next="3">
									<span>Selanjutnya</span>
									<span aria-hidden="true">&rsaquo;</span>
								</button>
							</div>
						</div>

						<!-- LANGKAH 3: Detail Pelaksanaan & Konfirmasi -->
						<div class="fc-step" data-step="3" hidden>
							<h3 class="fc-step__heading">Detail Pelaksanaan &amp; Konfirmasi</h3>

							<div class="fc-ms-grid">
								<div class="fc-ms-field">
									<label for="fc_ms_metode">Metode Pelatihan</label>
									<select id="fc_ms_metode" name="metode_pelatihan">
										<option value="Online">Online</option>
										<option value="Tatap Muka (Offline)">Tatap Muka (Offline)</option>
										<option value="In-House Training">In-House Training</option>
									</select>
								</div>

								<div class="fc-ms-field">
									<label for="fc_ms_lokasi">Lokasi / Kota</label>
									<input
										type="text"
										id="fc_ms_lokasi"
										name="lokasi_pelatihan"
										placeholder="Contoh: Yogyakarta"
									>
								</div>

								<div class="fc-ms-field">
									<label for="fc_ms_tanggal">Rencana Tanggal</label>
									<input type="date" id="fc_ms_tanggal" name="rencana_tanggal">
								</div>

								<div class="fc-ms-field">
									<label for="fc_ms_pesan">Catatan Tambahan</label>
									<input
										type="text"
										id="fc_ms_pesan"
										name="pesan"
										placeholder="Kebutuhan khusus atau pertanyaan"
									>
								</div>
							</div>

							<!-- Ringkasan Otomatis -->
							<div class="fc-summary-box" id="fc-reg-summary">
								<p class="fc-summary-box__title">Ringkasan Pendaftaran</p>
								<dl class="fc-summary-list">
									<div><dt>Pelatihan</dt><dd data-summary="judul_pelatihan">-</dd></div>
									<div><dt>Perusahaan</dt><dd data-summary="nama_perusahaan">-</dd></div>
									<div><dt>Jumlah Peserta</dt><dd data-summary="jumlah_peserta">1 Peserta</dd></div>
									<div><dt>Nama PIC</dt><dd data-summary="nama_lengkap">-</dd></div>
									<div><dt>Kontak</dt><dd data-summary="kontak">-</dd></div>
								</dl>
							</div>

							<div class="fc-step__actions">
								<button type="button" class="fc-btn fc-btn--outline" data-prev="2">
									<span aria-hidden="true">&lsaquo;</span>
									<span>Sebelumnya</span>
								</button>
								<button type="submit" class="fc-btn fc-btn--primary" id="fc-ms-submit-btn">
									<span class="fc-btn__text">Kirim Pendaftaran</span>
								</button>
							</div>
						</div>
					</form>
				</div>

				<!-- Tampilan Sukses Setelah Submit -->
				<div class="fc-reg-success" id="fc-reg-success" hidden>
					<div class="fc-reg-success__icon" aria-hidden="true">
						<svg width="36" height="36" viewBox="0 0 24 24" fill="none">
							<path d="M5 13L9 17L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>
					<h3>Pendaftaran Berhasil Dikirim!</h3>
					<p>Terima kasih telah mendaftarkan kebutuhan pelatihan Anda. Tim konsultan <strong>FRESH Consultant</strong> akan segera menghubungi Anda melalui email atau WhatsApp.</p>
					<div class="fc-reg-success__actions">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn--primary">Kembali ke Program Pelatihan</a>
						<button type="button" class="fc-btn fc-btn--outline" id="fc-reg-reset-btn">Daftarkan Pelatihan Lain</button>
					</div>
				</div>
			</section>
		</div>
	</div>
</main>

<?php
get_footer();