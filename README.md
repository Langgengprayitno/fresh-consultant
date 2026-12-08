# FRESH Consultant — Custom WordPress Theme

Tema WordPress kustom responsif untuk website katalog program pelatihan, detail pelatihan, dan pendaftaran bertahap **FRESH Consultant (PT Fresh Galang Mandiri)**, dibuat sebagai pemenuhan tes tahap pertama posisi **Fullstack Website Developer — PT Arena Wisata Mandiri**.

Tema dibangun secara *native* menggunakan **PHP 8+, HTML5 semantik, modular CSS (CSS Variables), dan Vanilla JavaScript** tanpa *page builder* maupun *build step* (`npm`), sehingga dapat langsung diaktifkan setelah di-clone ke folder tema WordPress.

---

## Fitur Utama & Nilai Tambah

### 1. Tiga Halaman Sesuai Desain (Terintegrasi Penuh)
- **Program Pelatihan (`front-page.php` & `archive-pelatihan.php` — `Design1.1.png`)**: header transparan dengan efek *sticky blur*, pencarian *live* & 5 filter dropdown (**Kategori, Metode, Sertifikasi, Lokasi, Urutkan**), serta pagination lingkaran berbasis **AJAX** untuk seksi **Sertifikasi** dan **Non Sertifikasi**.
- **Detail Pelatihan (`single-pelatihan.php` — `Design1.2.png`)**: hero split dengan badge sertifikat, strip info pelaksanaan, tab navigasi *sticky* dengan **scroll-spy**, accordion kurikulum interaktif, persyaratan, fasilitas, training method, tabel jadwal, form pendaftaran *sticky* berbasis **AJAX**, dan seksi pelatihan terkait.
- **Pendaftaran Pelatihan 3-Langkah (`page-pendaftaran.php` — `Design1.3.png`)**: form *multi-step* 3 langkah dengan progress bar 3 segmen hijau, autocomplete judul pelatihan dari database WordPress, validasi per langkah, ringkasan otomatis di Langkah 3, pengiriman **AJAX**, dan layar konfirmasi sukses.

### 2. Backend WordPress Dinamis & Keamanan
- **Custom Post Type `pelatihan`** + 4 Taxonomies (`kategori_pelatihan`, `metode_pelatihan`, `jenis_sertifikasi`, `lokasi_pelatihan`) + **Custom Meta Box** untuk mengelola detail pelatihan dari WP Admin.
- **Custom Post Type `pendaftaran`** dengan kolom tabel kustom di **WP Admin → Pendaftaran** untuk melihat seluruh data pendaftar yang masuk dari kedua form.
- **Auto-Seeder Data Dummy** (18 program pelatihan + halaman Pendaftaran Pelatihan) yang otomatis berjalan saat tema diaktifkan, plus tombol manual di **WP Admin → Pelatihan → Generate Data Dummy**.
- **Keamanan**: seluruh endpoint AJAX dilindungi `wp_nonce`, sanitasi input, validasi *server-side*, dan escaping output.

### 3. Animasi, Transisi, & Notifikasi
- Animasi *scroll-reveal* bertahap (*stagger*) dengan `IntersectionObserver`, *hover elevation* & *image zoom*, transisi accordion/tab/step, serta dukungan `prefers-reduced-motion`.
- Validasi *real-time* per field dan notifikasi **toast** global (sukses/gagal).

---

## Cara Instalasi

### Prasyarat
- WordPress 6.0 atau lebih baru
- PHP 8.0+ (diuji pada PHP 8.2 / XAMPP)
- MySQL / MariaDB

### Langkah-Langkah Instalasi
1. **Clone repository ke dalam folder tema WordPress (`wp-content/themes/`):**
   ```bash
   cd /path/to/wordpress/wp-content/themes/
   git clone [https://github.com/Langgengprayitno/fresh-consultant.git](https://github.com/Langgengprayitno/fresh-consultant.git)
   ```
2. **Aktifkan Tema di WP Admin:**
   - Buka **WP Admin → Tampilan → Tema (Appearance → Themes)**.
   - Pilih tema **FRESH Consultant**, lalu klik **Aktifkan (Activate)**.
   - Saat tema diaktifkan, *auto-seeder* otomatis membuat 18 data pelatihan contoh (10 Sertifikasi & 8 Non Sertifikasi), seluruh term filter, dan halaman **Pendaftaran Pelatihan**.
3. **Atur Permalinks (Wajib agar URL `/pelatihan/...` tidak 404):**
   - Buka **WP Admin → Pengaturan → Permalink (Settings → Permalinks)**.
   - Pilih **Nama tulisan (Post name)**, lalu klik **Simpan Perubahan (Save Changes)**.
4. **(Opsional) Generate Ulang Data Dummy:**
   - Jika data contoh belum muncul atau ingin dibuat ulang, buka **WP Admin → Pelatihan → Generate Data Dummy** lalu klik **Generate Data Dummy Sekarang**.
5. **Cara Menguji Semua Halaman:**
   - **Halaman Katalog (`Design1.1`)**: buka URL utama website (`/` atau `/pelatihan/`). Coba cari kata kunci, ubah dropdown filter, dan pindah halaman pagination.
   - **Halaman Detail (`Design1.2`)**: klik salah satu kartu pelatihan. Coba klik tab anchor, buka-tutup accordion modul, dan kirim form sidebar.
   - **Halaman Pendaftaran (`Design1.3`)**: klik tombol **Hubungi Kami** di header (atau buka `/pendaftaran-pelatihan/`). Coba validasi form kosong, lanjut Langkah 1–3, lalu kirim.
   - **Cek Data Masuk**: buka **WP Admin → Pendaftaran** untuk melihat data pendaftar yang berhasil tersimpan.

---

## Penjelasan Penggunaan AI & Perbaikan Mandiri

Sesuai aturan tes, berikut rincian transparan bagian mana yang dibantu AI (**Gemini**) dan bagian mana yang saya perbaiki, uji, dan sesuaikan sendiri:

### 1. Bagian yang Dibantu AI
- Penyusunan struktur awal tema WordPress modular (`functions.php`, `header.php`, `footer.php`, `front-page.php`, `single-pelatihan.php`, `page-pendaftaran.php`).
- Pembuatan *boilerplate* backend WordPress: registrasi CPT `pelatihan` & `pendaftaran`, 4 Taxonomy filter, Custom Meta Box, *auto-seeder* 18 data contoh, dan kerangka handler AJAX (`admin-ajax.php`).
- Penyusunan draft awal modular CSS (`main.css`, `catalog.css`, `detail.css`, `registration.css`) serta script interaksi JavaScript (filter AJAX, scroll-spy, accordion, validasi 3-langkah, dan animasi *scroll-reveal*).

### 2. Bagian yang Diperbaiki & Disesuaikan Sendiri
1. **Perbaikan Overlap WordPress Admin Bar (`assets/css/main.css` & `assets/css/detail.css`)**: saat pengujian langsung di browser lokal dalam kondisi login admin, header *fixed* terpotong oleh WordPress Admin Bar. Saya menambahkan penyesuaian `body.admin-bar` untuk desktop (`top: 32px`) dan mobile (`top: 46px`).
2. **Perbaikan Kondisi Enqueue Halaman Pendaftaran (`functions.php`)**: saat halaman pendaftaran pertama kali diuji di browser lokal, `registration.css` tidak termuat karena perbedaan pencocokan slug/template WordPress. Saya memperluas kondisi enqueue agar mencakup slug `pendaftaran-pelatihan`, `pendaftaran`, dan `page-pendaftaran.php`, sekaligus memperbaiki *syntax error* kurung kurawal di `functions.php`.
3. **Perbaikan *Type Hint* PHP 8 & CSS Compatibility Linter**: menambahkan *type hint* PHP 8 (`string`, `int`, `array`, `WP_Post`, `: void`) di `functions.php`, `inc/ajax-catalog.php`, `inc/meta-boxes.php`, dan `inc/ajax-forms.php` untuk membersihkan diagnostik PHP Intelephense (`P1132`), serta menambahkan properti standar `line-clamp: 2;` di `assets/css/catalog.css`.
4. **Perbaikan Typo & Konsistensi Konten dari Desain Asli**: memperbaiki beberapa kesalahan ketik yang ada pada gambar desain referensi, yaitu `"Lengkapi date secara bertahap"` → `"Lengkapi data secara bertahap"`, placeholder `"peruhaaan"` → `"perusahaan"`, serta mengubah judul accordion kurikulum kedua yang semula duplikat `"Kelompok Dasar"` menjadi `"Kelompok Inti"`.
5. **Setup Lingkungan Lokal, Pengujian End-to-End, & Manajemen Git**: mengonfigurasi instalasi WordPress lokal di XAMPP (`PHP 8.2`, MySQL), konfigurasi `.vscode/settings.json` (di-ignore lewat `.gitignore`) untuk PHP Intelephense & DEVSENSE PHP Tools, menguji seluruh alur filter AJAX, validasi form gagal/sukses, responsivitas mobile, memverifikasi data masuk di **WP Admin → Pendaftaran**, serta melakukan commit bertahap per fase ke GitHub.

---

## Struktur Folder Tema

```text
fresh-consultant/
├── assets/
│   ├── css/ (main.css, catalog.css, detail.css, registration.css)
│   └── js/  (main.js, catalog.js, detail.js, registration.js)
├── inc/
│   ├── post-types.php
│   ├── meta-boxes.php
│   ├── seeder.php
│   ├── ajax-catalog.php
│   └── ajax-forms.php
├── template-parts/
│   └── card-pelatihan.php
├── archive-pelatihan.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page-pendaftaran.php
├── single-pelatihan.php
├── screenshot.png
├── style.css
└── README.md
```