<?php
/**
 * Auto-seeder data dummy FRESH Consultant untuk memudahkan instalasi & review.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menjalankan seeder secara idempoten (tidak menggandakan data yang sudah ada).
 */
function fc_run_dummy_seeder() {
	// 1. Pastikan halaman Pendaftaran Pelatihan tersedia
	$reg_page = get_page_by_path( 'pendaftaran-pelatihan' );
	if ( ! $reg_page ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => 'Pendaftaran Pelatihan',
				'post_name'    => 'pendaftaran-pelatihan',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-pendaftaran.php' );
		}
	}

	// 2. Seed taxonomy terms
	$terms_map = array(
		'kategori_pelatihan' => array( 'K3 & Safety', 'Manajemen Mutu', 'Lingkungan', 'Konstruksi' ),
		'metode_pelatihan'   => array( 'Online', 'Tatap Muka (Offline)', 'In-House' ),
		'jenis_sertifikasi'  => array( 'Sertifikasi', 'Non Sertifikasi' ),
		'lokasi_pelatihan'   => array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung' ),
	);

	foreach ( $terms_map as $taxonomy => $terms ) {
		foreach ( $terms as $term_name ) {
			if ( ! term_exists( $term_name, $taxonomy ) ) {
				wp_insert_term( $term_name, $taxonomy );
			}
		}
	}

	// 3. Seed 18 program pelatihan (10 Sertifikasi + 8 Non Sertifikasi)
	$default_persyaratan = "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan";
	$default_fasilitas   = "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir";
	$default_method      = "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation";

	$programs = array(
		// === SERTIFIKASI (10 program) ===
		array(
			'title'            => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'slug'             => 'pembinaan-sertifikasi-tkbt-tingkat-2',
			'content'          => 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan lain di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian serta meminimalkan risiko kecelakaan kerja.',
			'kategori'         => 'K3 & Safety',
			'metode'           => 'Tatap Muka (Offline)',
			'sertifikasi'      => 'Sertifikasi',
			'lokasi'           => 'Yogyakarta',
			'badge'            => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'tanggal_tampil'   => '2 - 4 September 2026',
			'tanggal_sort'     => '2026-09-02',
			'modul_dasar'      => 'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
			'modul_inti'       => "Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)\nAlat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)\nPrinsip Penerapan Faktor Jatuh (1JP)\nTeori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)\nTeori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)\nTeori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)",
			'modul_penunjang'  => 'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
			'jadwal'           => "12 - 16 Agustus 2026 | Hotel Grand Rohan | Yogyakarta\n2 - 4 September 2026 | Training Center Fresh | Yogyakarta",
		),
		array(
			'title'          => 'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
			'slug'           => 'pelatihan-ahli-k3-umum',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Online',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '12 September 2026',
			'tanggal_sort'   => '2026-09-12',
		),
		array(
			'title'          => 'Pembinaan Ahli K3 Listrik Sertifikasi KEMNAKER RI',
			'slug'           => 'pembinaan-ahli-k3-listrik',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Online',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Jakarta',
			'tanggal_tampil' => '18 September 2026',
			'tanggal_sort'   => '2026-09-18',
		),
		array(
			'title'          => 'Sertifikasi Petugas P3K di Tempat Kerja KEMNAKER RI',
			'slug'           => 'sertifikasi-petugas-p3k',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Tatap Muka (Offline)',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '22 September 2026',
			'tanggal_sort'   => '2026-09-22',
		),
		array(
			'title'          => 'Pelatihan & Sertifikasi Operator Forklift Kelas 2',
			'slug'           => 'sertifikasi-operator-forklift-kelas-2',
			'kategori'       => 'Konstruksi',
			'metode'         => 'Tatap Muka (Offline)',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Surabaya',
			'tanggal_tampil' => '25 September 2026',
			'tanggal_sort'   => '2026-09-25',
		),
		array(
			'title'          => 'Pembinaan K3 Kebakaran Kelas D Sertifikasi KEMNAKER RI',
			'slug'           => 'pembinaan-k3-kebakaran-kelas-d',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Online',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Bandung',
			'tanggal_tampil' => '2 Oktober 2026',
			'tanggal_sort'   => '2026-10-02',
		),
		array(
			'title'          => 'Pelatihan Auditor Internal ISO 9001:2015 & ISO 45001:2018',
			'slug'           => 'auditor-internal-iso-9001-45001',
			'kategori'       => 'Manajemen Mutu',
			'metode'         => 'Online',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '8 Oktober 2026',
			'tanggal_sort'   => '2026-10-08',
		),
		array(
			'title'          => 'Sertifikasi Penanggung Jawab Pengendalian Pencemaran Air (PPPA)',
			'slug'           => 'sertifikasi-pppa-bnsp',
			'kategori'       => 'Lingkungan',
			'metode'         => 'Online',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Jakarta',
			'tanggal_tampil' => '14 Oktober 2026',
			'tanggal_sort'   => '2026-10-14',
		),
		array(
			'title'          => 'Pembinaan Ahli K3 Muda Konstruksi BNSP',
			'slug'           => 'ahli-k3-muda-konstruksi-bnsp',
			'kategori'       => 'Konstruksi',
			'metode'         => 'Online',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '20 Oktober 2026',
			'tanggal_sort'   => '2026-10-20',
		),
		array(
			'title'          => 'Sertifikasi Tenaga Kerja Pada Ketinggian (TKPK) Tingkat 1',
			'slug'           => 'sertifikasi-tkpk-tingkat-1',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Tatap Muka (Offline)',
			'sertifikasi'    => 'Sertifikasi',
			'lokasi'         => 'Surabaya',
			'tanggal_tampil' => '27 Oktober 2026',
			'tanggal_sort'   => '2026-10-27',
		),

		// === NON SERTIFIKASI (8 program) ===
		array(
			'title'          => 'Workshop Penyusunan HIRADC & Job Safety Analysis (JSA)',
			'slug'           => 'workshop-hiradc-jsa',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Online',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '12 September 2026',
			'tanggal_sort'   => '2026-09-12',
		),
		array(
			'title'          => 'Pelatihan Investigasi Kecelakaan Kerja & Root Cause Analysis',
			'slug'           => 'pelatihan-investigasi-kecelakaan-kerja',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Online',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Jakarta',
			'tanggal_tampil' => '16 September 2026',
			'tanggal_sort'   => '2026-09-16',
		),
		array(
			'title'          => 'Awareness Sistem Manajemen Mutu ISO 9001:2015',
			'slug'           => 'awareness-iso-9001-2015',
			'kategori'       => 'Manajemen Mutu',
			'metode'         => 'Online',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '21 September 2026',
			'tanggal_sort'   => '2026-09-21',
		),
		array(
			'title'          => 'Pengelolaan Limbah B3 & Kepatuhan Lingkungan Industri',
			'slug'           => 'pengelolaan-limbah-b3-industri',
			'kategori'       => 'Lingkungan',
			'metode'         => 'Tatap Muka (Offline)',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Bandung',
			'tanggal_tampil' => '26 September 2026',
			'tanggal_sort'   => '2026-09-26',
		),
		array(
			'title'          => 'Training Emergency Response Plan & Simulasi Evakuasi',
			'slug'           => 'training-emergency-response-plan',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'In-House',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '5 Oktober 2026',
			'tanggal_sort'   => '2026-10-05',
		),
		array(
			'title'          => 'Safety Leadership untuk Supervisor & Manajer Proyek',
			'slug'           => 'safety-leadership-supervisor',
			'kategori'       => 'Konstruksi',
			'metode'         => 'Online',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Surabaya',
			'tanggal_tampil' => '11 Oktober 2026',
			'tanggal_sort'   => '2026-10-11',
		),
		array(
			'title'          => 'Implementasi 5R / 5S & Budaya Kerja Produktif',
			'slug'           => 'implementasi-5r-budaya-kerja',
			'kategori'       => 'Manajemen Mutu',
			'metode'         => 'Online',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Yogyakarta',
			'tanggal_tampil' => '17 Oktober 2026',
			'tanggal_sort'   => '2026-10-17',
		),
		array(
			'title'          => 'Pelatihan Ergonomi Kerja & Kesehatan Kerja Perkantoran',
			'slug'           => 'pelatihan-ergonomi-kesehatan-kerja',
			'kategori'       => 'K3 & Safety',
			'metode'         => 'Online',
			'sertifikasi'    => 'Non Sertifikasi',
			'lokasi'         => 'Jakarta',
			'tanggal_tampil' => '24 Oktober 2026',
			'tanggal_sort'   => '2026-10-24',
		),
	);

	foreach ( $programs as $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'pelatihan' );
		if ( $existing ) {
			continue;
		}

		$default_content = 'Program pelatihan ' . $item['title'] . ' dirancang secara komprehensif oleh instruktur berpengalaman PT Fresh Galang Mandiri untuk meningkatkan kompetensi teknis, pemahaman regulasi, dan penerapan standar keselamatan kerja di lingkungan industri maupun proyek.';

		$post_id = wp_insert_post(
			array(
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_content' => $item['content'] ?? $default_content,
				'post_status'  => 'publish',
				'post_type'    => 'pelatihan',
			)
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		wp_set_object_terms( $post_id, $item['kategori'], 'kategori_pelatihan' );
		wp_set_object_terms( $post_id, $item['metode'], 'metode_pelatihan' );
		wp_set_object_terms( $post_id, $item['sertifikasi'], 'jenis_sertifikasi' );
		wp_set_object_terms( $post_id, $item['lokasi'], 'lokasi_pelatihan' );

		$badge_default = ( 'Sertifikasi' === $item['sertifikasi'] )
			? 'Termasuk Sertifikat Kompetensi Resmi (Lulus Ujian Evaluasi)'
			: 'Termasuk Sertifikat Pelatihan PT Fresh Galang Mandiri';

		update_post_meta( $post_id, '_fc_badge_sertifikat', $item['badge'] ?? $badge_default );
		update_post_meta( $post_id, '_fc_tanggal_tampil', $item['tanggal_tampil'] );
		update_post_meta( $post_id, '_fc_tanggal_sort', $item['tanggal_sort'] );
		update_post_meta( $post_id, '_fc_modul_dasar', $item['modul_dasar'] ?? "Kebijakan dan Peraturan Perundang-Undangan Terkait (2JP)\nPengenalan Standar Kompetensi dan Ruang Lingkup (2JP)" );
		update_post_meta( $post_id, '_fc_modul_inti', $item['modul_inti'] ?? "Identifikasi Bahaya dan Penilaian Risiko di Tempat Kerja (4JP)\nProsedur Operasional Standar dan Pengendalian Risiko (4JP)\nStudi Kasus dan Simulasi Praktik Lapangan (4JP)" );
		update_post_meta( $post_id, '_fc_modul_penunjang', $item['modul_penunjang'] ?? 'Evaluasi Pemahaman, Ujian Teori, dan Pembahasan Kasus (2JP)' );
		update_post_meta( $post_id, '_fc_persyaratan', $default_persyaratan );
		update_post_meta( $post_id, '_fc_fasilitas', $default_fasilitas );
		update_post_meta( $post_id, '_fc_training_method', $default_method );
		update_post_meta( $post_id, '_fc_jadwal', $item['jadwal'] ?? $item['tanggal_tampil'] . ' | - | ' . $item['lokasi'] );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_run_dummy_seeder' );

/**
 * Menambahkan submenu di WP Admin -> Pelatihan -> Generate Data Dummy.
 */
function fc_add_seeder_admin_page() {
	add_submenu_page(
		'edit.php?post_type=pelatihan',
		'Generate Data Dummy',
		'Generate Data Dummy',
		'manage_options',
		'fc-dummy-seeder',
		'fc_render_seeder_admin_page'
	);
}
add_action( 'admin_menu', 'fc_add_seeder_admin_page' );

function fc_render_seeder_admin_page() {
	$seeded = false;
	if ( isset( $_POST['fc_run_seeder_btn'] ) && check_admin_referer( 'fc_seeder_action', 'fc_seeder_nonce' ) ) {
		fc_run_dummy_seeder();
		$seeded = true;
	}
	?>
	<div class="wrap">
		<h1>Generate Data Dummy FRESH Consultant</h1>
		<p>Klik tombol di bawah untuk membuat halaman <strong>Pendaftaran Pelatihan</strong>, seluruh kategori/filter, dan 18 data program pelatihan contoh (10 Sertifikasi &amp; 8 Non Sertifikasi). Data yang sudah ada tidak akan digandakan.</p>

		<?php if ( $seeded ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><strong>Berhasil!</strong> Data dummy pelatihan dan halaman Pendaftaran Pelatihan sudah dibuat.</p>
			</div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'fc_seeder_action', 'fc_seeder_nonce' ); ?>
			<button type="submit" name="fc_run_seeder_btn" class="button button-primary button-hero">
				Generate Data Dummy Sekarang
			</button>
		</form>
	</div>
	<?php
}