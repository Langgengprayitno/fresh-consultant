<?php
/**
 * Handler AJAX untuk form pendaftaran pelatihan (Detail Sidebar & Multi-Step).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Memproses submit form pendaftaran via admin-ajax.php.
 */
function fc_ajax_submit_pendaftaran(): void {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$sumber         = sanitize_text_field( wp_unslash( $_POST['sumber'] ?? 'Form Detail Pelatihan' ) );
	$nama           = sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ?? '' ) );
	$perusahaan     = sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ?? '' ) );
	$email          = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$no_hp          = sanitize_text_field( wp_unslash( $_POST['no_hp'] ?? '' ) );
	$judul          = sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ?? '' ) );
	$jumlah_peserta = sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ?? '1' ) );
	$metode         = sanitize_text_field( wp_unslash( $_POST['metode_pelatihan'] ?? '' ) );
	$lokasi         = sanitize_text_field( wp_unslash( $_POST['lokasi_pelatihan'] ?? '' ) );
	$rencana_tgl    = sanitize_text_field( wp_unslash( $_POST['rencana_tanggal'] ?? '' ) );
	$pesan          = sanitize_textarea_field( wp_unslash( $_POST['pesan'] ?? '' ) );

	$errors = array();

	if ( '' === $nama ) {
		$errors['nama_lengkap'] = 'Nama lengkap wajib diisi.';
	}
	if ( '' === $perusahaan ) {
		$errors['nama_perusahaan'] = 'Nama perusahaan wajib diisi.';
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = 'Masukkan alamat email yang valid.';
	}
	if ( '' === $no_hp || strlen( preg_replace( '/[^0-9]/', '', $no_hp ) ) < 9 ) {
		$errors['no_hp'] = 'Masukkan nomor HP/WhatsApp yang valid (minimal 9 digit).';
	}
	if ( '' === $judul ) {
		$errors['judul_pelatihan'] = 'Judul pelatihan wajib diisi.';
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => 'Mohon periksa kembali data yang Anda isi.',
				'errors'  => $errors,
			),
			422
		);
	}

	$summary_lines = array(
		'Nama Lengkap: ' . $nama,
		'Perusahaan: ' . $perusahaan,
		'Email: ' . $email,
		'No HP: ' . $no_hp,
		'Judul Pelatihan: ' . $judul,
		'Jumlah Peserta: ' . ( '' !== $jumlah_peserta ? $jumlah_peserta : '1' ),
	);

	if ( '' !== $metode ) {
		$summary_lines[] = 'Metode Diinginkan: ' . $metode;
	}
	if ( '' !== $lokasi ) {
		$summary_lines[] = 'Lokasi: ' . $lokasi;
	}
	if ( '' !== $rencana_tgl ) {
		$summary_lines[] = 'Rencana Tanggal: ' . $rencana_tgl;
	}
	if ( '' !== $pesan ) {
		$summary_lines[] = "\nPesan / Catatan:\n" . $pesan;
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'pendaftaran',
			'post_status'  => 'publish',
			'post_title'   => $nama . ' — ' . $perusahaan,
			'post_content' => implode( "\n", $summary_lines ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error(
			array(
				'message' => 'Maaf, terjadi gangguan saat menyimpan pendaftaran. Silakan coba lagi.',
			),
			500
		);
	}

	update_post_meta( $post_id, '_fc_reg_perusahaan', $perusahaan );
	update_post_meta( $post_id, '_fc_reg_email', $email );
	update_post_meta( $post_id, '_fc_reg_hp', $no_hp );
	update_post_meta( $post_id, '_fc_reg_pelatihan', $judul );
	update_post_meta( $post_id, '_fc_reg_jumlah_peserta', '' !== $jumlah_peserta ? $jumlah_peserta : '1' );
	update_post_meta( $post_id, '_fc_reg_sumber', $sumber );

	wp_send_json_success(
		array(
			'message' => 'Pendaftaran berhasil dikirim! Tim FRESH Consultant akan segera menghubungi Anda.',
			'id'      => $post_id,
		)
	);
}
add_action( 'wp_ajax_fc_submit_pendaftaran', 'fc_ajax_submit_pendaftaran' );
add_action( 'wp_ajax_nopriv_fc_submit_pendaftaran', 'fc_ajax_submit_pendaftaran' );