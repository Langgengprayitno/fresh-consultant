<?php
/**
 * Registrasi Custom Post Types dan Taxonomies FRESH Consultant.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mendaftarkan CPT Pelatihan dan CPT Pendaftaran.
 */
function fc_register_post_types() {
	// CPT: Pelatihan
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'               => 'Pelatihan',
				'singular_name'      => 'Pelatihan',
				'menu_name'          => 'Pelatihan',
				'add_new'            => 'Tambah Pelatihan',
				'add_new_item'       => 'Tambah Pelatihan Baru',
				'edit_item'          => 'Edit Pelatihan',
				'new_item'           => 'Pelatihan Baru',
				'view_item'          => 'Lihat Pelatihan',
				'search_items'       => 'Cari Pelatihan',
				'not_found'          => 'Pelatihan tidak ditemukan',
				'not_found_in_trash' => 'Tidak ada pelatihan di sampah',
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);

	// CPT: Pendaftaran (menyimpan submit form dari halaman Detail & Pendaftaran 3-Step)
	register_post_type(
		'pendaftaran',
		array(
			'labels'          => array(
				'name'          => 'Pendaftaran',
				'singular_name' => 'Pendaftaran',
				'menu_name'     => 'Pendaftaran',
				'view_item'     => 'Lihat Pendaftaran',
				'search_items'  => 'Cari Pendaftaran',
				'not_found'     => 'Belum ada data pendaftaran',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-clipboard',
			'capability_type' => 'post',
			'supports'        => array( 'title', 'editor' ),
		)
	);
}
add_action( 'init', 'fc_register_post_types' );

/**
 * Mendaftarkan 4 Taxonomy filter untuk CPT Pelatihan.
 */
function fc_register_taxonomies() {
	$taxonomies = array(
		'kategori_pelatihan' => array(
			'label' => 'Kategori',
			'slug'  => 'kategori-pelatihan',
		),
		'metode_pelatihan'   => array(
			'label' => 'Metode',
			'slug'  => 'metode-pelatihan',
		),
		'jenis_sertifikasi'  => array(
			'label' => 'Sertifikasi',
			'slug'  => 'jenis-sertifikasi',
		),
		'lokasi_pelatihan'   => array(
			'label' => 'Lokasi',
			'slug'  => 'lokasi-pelatihan',
		),
	);

	foreach ( $taxonomies as $tax_key => $config ) {
		register_taxonomy(
			$tax_key,
			'pelatihan',
			array(
				'labels'            => array(
					'name'          => $config['label'],
					'singular_name' => $config['label'],
					'add_new_item'  => 'Tambah ' . $config['label'],
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => $config['slug'] ),
			)
		);
	}
}
add_action( 'init', 'fc_register_taxonomies' );

/**
 * Kolom tabel admin khusus untuk CPT Pendaftaran agar mudah dicek reviewer.
 */
function fc_pendaftaran_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => 'Nama / Pendaftar',
		'perusahaan' => 'Perusahaan',
		'pelatihan'  => 'Judul Pelatihan',
		'kontak'     => 'Email & No HP',
		'peserta'    => 'Jumlah Peserta',
		'sumber'     => 'Sumber Form',
		'date'       => 'Tanggal Masuk',
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_columns' );

function fc_pendaftaran_column_values( $column, $post_id ) {
	switch ( $column ) {
		case 'perusahaan':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_perusahaan', true ) ?: '-' );
			break;
		case 'pelatihan':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_pelatihan', true ) ?: '-' );
			break;
		case 'kontak':
			$email = get_post_meta( $post_id, '_fc_reg_email', true );
			$hp    = get_post_meta( $post_id, '_fc_reg_hp', true );
			echo esc_html( trim( $email . ( $hp ? ' | ' . $hp : '' ) ) ?: '-' );
			break;
		case 'peserta':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_jumlah_peserta', true ) ?: '1' );
			break;
		case 'sumber':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_sumber', true ) ?: '-' );
			break;
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_column_values', 10, 2 );