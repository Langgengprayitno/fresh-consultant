<?php
/**
 * Footer tema FRESH Consultant.
 *
 * @package FreshConsultant
 */
?>

<footer class="fc-footer" id="fc-footer">
	<div class="fc-container">
		<div class="fc-footer__grid">
			<!-- Kolom Kiri: Identitas & Sertifikasi -->
			<div class="fc-footer__brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="FRESH Consultant">
					<?php fc_render_logo( 'light' ); ?>
				</a>
				<h2 class="fc-footer__company">PT FRESH GALANG MANDIRI</h2>
				<hr class="fc-footer__divider">
				<p class="fc-footer__address">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo,
					Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</p>
				<hr class="fc-footer__divider">

				<div class="fc-footer__certs">
					<div>
						<span class="fc-footer__cert-label">Terdaftar di</span>
						<div class="fc-badge-alpk3">
							<span class="fc-badge-alpk3__dot" aria-hidden="true"></span>
							<span><strong>ALPK3</strong><small>INDONESIA</small></span>
						</div>
					</div>
					<div>
						<span class="fc-footer__cert-label">Tersertifikasi</span>
						<div class="fc-iso-group">
							<span class="fc-badge-iso">ISO<small>9001:2015</small></span>
							<span class="fc-badge-iso">ISO<small>45001:2018</small></span>
						</div>
					</div>
				</div>
			</div>

			<!-- Kolom Tengah: Navigasi -->
			<div class="fc-footer__col">
				<h3 class="fc-footer__heading">Navigasi</h3>
				<ul class="fc-footer__links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#tentang-kami' ) ); ?>">Tentang Kami</a></li>
					<li><a href="#fc-footer">Kontak</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>">Artikel</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#aktivitas' ) ); ?>">Aktivitas</a></li>
				</ul>
			</div>

			<!-- Kolom Kanan: Kontak -->
			<div class="fc-footer__col">
				<h3 class="fc-footer__heading">Butuh bantuan?</h3>
				<div class="fc-footer__contact-list">
					<a href="tel:+622744221986" class="fc-footer__contact-item">
						<span class="fc-footer__contact-icon" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none">
								<path d="M22 16.92V19.92C22 20.47 21.55 20.92 21 20.92C10.51 20.92 2 12.41 2 1.92C2 1.37 2.45 0.92 3 0.92H6C6.55 0.92 7 1.37 7 1.92C7 3.17 7.2 4.37 7.57 5.49C7.68 5.83 7.59 6.21 7.33 6.47L5.61 8.19C7.05 11.02 9.38 13.35 12.21 14.79L13.93 13.07C14.19 12.81 14.57 12.72 14.91 12.83C16.03 13.2 17.23 13.4 18.48 13.4C19.03 13.4 19.48 13.85 19.48 14.4V16.92H22Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</span>
						<span>
							<strong>Kontak</strong>
							<small>(0274) 422-1986</small>
						</span>
					</a>

					<a href="mailto:fresh_consultant@yahoo.com" class="fc-footer__contact-item">
						<span class="fc-footer__contact-icon" aria-hidden="true">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none">
								<rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
								<path d="M3 7L12 13L21 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</span>
						<span>
							<strong>Email</strong>
							<small>fresh_consultant@yahoo.com</small>
						</span>
					</a>
				</div>
			</div>
		</div>

		<div class="fc-footer__bottom">
			<p>Copyright <?php echo esc_html( gmdate( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</p>
			<div class="fc-footer__socials" aria-label="Media Sosial">
				<a href="#" aria-label="LinkedIn">in</a>
				<a href="#" aria-label="Instagram">ig</a>
				<a href="#" aria-label="Facebook">f</a>
				<a href="#" aria-label="YouTube">yt</a>
				<a href="#" aria-label="TikTok">tt</a>
			</div>
		</div>
	</div>
</footer>

<!-- Container Notifikasi Toast Global -->
<div class="fc-toast-container" id="fc-toast-container" aria-live="polite" aria-atomic="true"></div>

<?php wp_footer(); ?>
</body>
</html>