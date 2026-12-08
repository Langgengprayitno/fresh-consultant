<?php
/**
 * Custom Meta Box untuk data terstruktur CPT Pelatihan.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_add_pelatihan_meta_boxes() {
	add_meta_box(
		'fc_pelatihan_details',
		'Detail Program Pelatihan',
		'fc_render_pelatihan_meta_box',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_meta_boxes' );

/**
 * Render form meta box di WP Admin.
 */
function fc_render_pelatihan_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

	$fields = array(
		'badge_sertifikat' => get_post_meta( $post->ID, '_fc_badge_sertifikat', true ),
		'tanggal_tampil'   => get_post_meta( $post->ID, '_fc_tanggal_tampil', true ),
		'tanggal_sort'     => get_post_meta( $post->ID, '_fc_tanggal_sort', true ),
		'modul_dasar'      => get_post_meta( $post->ID, '_fc_modul_dasar', true ),
		'modul_inti'       => get_post_meta( $post->ID, '_fc_modul_inti', true ),
		'modul_penunjang'  => get_post_meta( $post->ID, '_fc_modul_penunjang', true ),
		'persyaratan'      => get_post_meta( $post->ID, '_fc_persyaratan', true ),
		'fasilitas'        => get_post_meta( $post->ID, '_fc_fasilitas', true ),
		'training_method'  => get_post_meta( $post->ID, '_fc_training_method', true ),
		'jadwal'           => get_post_meta( $post->ID, '_fc_jadwal', true ),
	);
	?>
	<style>
		.fc-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
		.fc-meta-field { margin-bottom: 14px; }
		.fc-meta-field--full { grid-column: 1 / -1; }
		.fc-meta-field label { display: block; font-weight: 600; margin-bottom: 4px; }
		.fc-meta-field input, .fc-meta-field textarea { width: 100%; }
		.fc-meta-hint { color: #64748b; font-size: 12px; margin-top: 2px; display: block; }
	</style>

	<div class="fc-meta-grid">
		<div class="fc-meta-field fc-meta-field--full">
			<label for="fc_badge_sertifikat">Teks Badge Sertifikat (Hero Detail)</label>
			<input type="text" id="fc_badge_sertifikat" name="fc_badge_sertifikat" value="<?php echo esc_attr( $fields['badge_sertifikat'] ); ?>" placeholder="Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)">
		</div>

		<div class="fc-meta-field">
			<label for="fc_tanggal_tampil">Tanggal Tampil (di Kartu &amp; Detail)</label>
			<input type="text" id="fc_tanggal_tampil" name="fc_tanggal_tampil" value="<?php echo esc_attr( $fields['tanggal_tampil'] ); ?>" placeholder="Contoh: 12 September 2026">
		</div>

		<div class="fc-meta-field">
			<label for="fc_tanggal_sort">Tanggal untuk Pengurutan (YYYY-MM-DD)</label>
			<input type="date" id="fc_tanggal_sort" name="fc_tanggal_sort" value="<?php echo esc_attr( $fields['tanggal_sort'] ); ?>">
		</div>

		<div class="fc-meta-field fc-meta-field--full">
			<label for="fc_modul_dasar">Modul Kelompok Dasar (1 item per baris)</label>
			<textarea id="fc_modul_dasar" name="fc_modul_dasar" rows="3"><?php echo esc_textarea( $fields['modul_dasar'] ); ?></textarea>
		</div>

		<div class="fc-meta-field fc-meta-field--full">
			<label for="fc_modul_inti">Modul Kelompok Inti (1 item per baris)</label>
			<textarea id="fc_modul_inti" name="fc_modul_inti" rows="5"><?php echo esc_textarea( $fields['modul_inti'] ); ?></textarea>
		</div>

		<div class="fc-meta-field fc-meta-field--full">
			<label for="fc_modul_penunjang">Modul Kelompok Penunjang (1 item per baris)</label>
			<textarea id="fc_modul_penunjang" name="fc_modul_penunjang" rows="3"><?php echo esc_textarea( $fields['modul_penunjang'] ); ?></textarea>
		</div>

		<div class="fc-meta-field">
			<label for="fc_persyaratan">Persyaratan Peserta (1 item per baris)</label>
			<textarea id="fc_persyaratan" name="fc_persyaratan" rows="4"><?php echo esc_textarea( $fields['persyaratan'] ); ?></textarea>
		</div>

		<div class="fc-meta-field">
			<label for="fc_fasilitas">Fasilitas (1 item per baris)</label>
			<textarea id="fc_fasilitas" name="fc_fasilitas" rows="4"><?php echo esc_textarea( $fields['fasilitas'] ); ?></textarea>
		</div>

		<div class="fc-meta-field">
			<label for="fc_training_method">Training Method (1 item per baris)</label>
			<textarea id="fc_training_method" name="fc_training_method" rows="4"><?php echo esc_textarea( $fields['training_method'] ); ?></textarea>
		</div>

		<div class="fc-meta-field">
			<label for="fc_jadwal">Jadwal Tersedia (format: Tanggal | Tempat | Kota)</label>
			<textarea id="fc_jadwal" name="fc_jadwal" rows="4" placeholder="12 - 16 Agustus 2026 | - | Yogyakarta"><?php echo esc_textarea( $fields['jadwal'] ); ?></textarea>
			<span class="fc-meta-hint">Pisahkan kolom dengan tanda <code>|</code>, satu jadwal per baris.</span>
		</div>
	</div>
	<?php
}

/**
 * Menyimpan data meta box saat post pelatihan disimpan.
 */
function fc_save_pelatihan_meta( int $post_id ): void {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'fc_badge_sertifikat' => '_fc_badge_sertifikat',
		'fc_tanggal_tampil'   => '_fc_tanggal_tampil',
		'fc_tanggal_sort'     => '_fc_tanggal_sort',
	);

	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	$textarea_fields = array(
		'fc_modul_dasar'     => '_fc_modul_dasar',
		'fc_modul_inti'      => '_fc_modul_inti',
		'fc_modul_penunjang' => '_fc_modul_penunjang',
		'fc_persyaratan'     => '_fc_persyaratan',
		'fc_fasilitas'       => '_fc_fasilitas',
		'fc_training_method' => '_fc_training_method',
		'fc_jadwal'          => '_fc_jadwal',
	);

	foreach ( $textarea_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );