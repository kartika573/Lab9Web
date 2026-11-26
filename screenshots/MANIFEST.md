# Manifest Bukti Pengujian & Tangkapan Layar Asli Lab 9 PHP Modular

**Identitas Mahasiswa:**
- Nama: Kartika Juliana Sasongko
- NIM: 312310267
- Kelas: TI.25.1D
- Mata Kuliah: Pemrograman Web (IFE306)
- Lingkungan: Apache/2.4.58 (Win64) PHP/8.2.12 MariaDB 10.4.32 di C:\xampp2

| Nama Berkas | URL / Sumber | Deskripsi Pengujian Nyata | Waktu Pengambilan |
|-------------|--------------|---------------------------|-------------------|
| `01-xampp-control.png` | Desktop Windows (XAMPP Control Panel) | Panel kontrol XAMPP dengan modul Apache & MySQL aktif (PERLU DIAMBIL MANUAL) | - |
| `02-struktur-folder.png` | Editor Visual Studio Code | Panel Explorer VS Code struktur folder Lab9Web (PERLU DIAMBIL MANUAL) | - |
| `03-include-berhasil.png` | http://localhost/Lab9Web/latihan/uji-include.php | Pengujian pemanggilan file pesan.php berhasil menggunakan include | 2026-11-26 19:50:38 |
| `04-include-file-hilang.png` | http://localhost/Lab9Web/latihan/uji-include.php | Pengujian include dengan file hilang (muncul Warning, baris selanjutnya tetap dieksekusi) | 2026-11-26 19:50:39 |
| `05-require-file-hilang.png` | http://localhost/Lab9Web/latihan/uji-require.php | Pengujian require dengan file hilang (muncul Fatal Error, baris setelahnya BERHENTI/tidak dieksekusi) | 2026-11-26 19:50:40 |
| `06-template-home.png` | http://localhost/Lab9Web/latihan/home.php | Halaman Beranda menggunakan template header dan footer modular | 2026-11-26 19:50:42 |
| `07-template-about.png` | http://localhost/Lab9Web/latihan/about.php | Halaman Tentang Kami menggunakan template header dan footer modular yang sama | 2026-11-26 19:50:43 |
| `08-function-demo.png` | http://localhost/Lab9Web/latihan/latihan-function.php | Demonstrasi berbagai implementasi function modular dengan parameter dan type declaration | 2026-11-26 19:50:44 |
| `09-helper-dua-halaman.png` | http://localhost/Lab9Web/latihan/contoh-panggil.php | Pembuktian fungsi helper dipanggil dari halaman kedua tanpa duplikasi kode | 2026-11-26 19:50:46 |
| `10-phpmyadmin-data-awal.png` | http://localhost/phpmyadmin/?db=latihan1&table=data_barang | Kondisi data awal tabel data_barang (tepat 3 baris smartphone, stok 5) | 2026-11-26 19:51:27 |
| `11-router-dashboard.png` | http://localhost/Lab9Web/aplikasi/index.php?page=dashboard | Halaman Dashboard melalui Front Controller Router | 2026-11-26 19:51:29 |
| `12-router-barang-list.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Halaman Daftar Barang CRUD melalui router (menampilkan 3 data awal dan format rupiah) | 2026-11-26 19:51:30 |
| `13-router-barang-add.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/add | Form tambah data barang baru dengan proteksi CSRF dan upload file | 2026-11-26 19:51:31 |
| `14-validasi-tambah-error.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/add | Pengujian server-side validation form tambah barang saat input tidak valid | 2026-11-26 19:51:34 |
| `15-tambah-sukses.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Penambahan data barang berhasil, muncul Flash Message sukses dan data baru bertambah | 2026-11-26 19:51:38 |
| `16-ubah-form.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/edit&id=7 | Form ubah data barang menampilkan nilai lama secara terisi otomatis | 2026-11-26 19:51:39 |
| `17-ubah-sukses.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Data berhasil diperbarui menjadi stok 7, muncul pesan flash sukses | 2026-11-26 19:51:42 |
| `18-hapus-konfirmasi.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Tampilan tombol hapus dengan konfirmasi keamanan JavaScript confirm() | 2026-11-26 19:51:43 |
| `19-hapus-sukses.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Penghapusan data berhasil, muncul pesan Flash sukses dan barang terhapus | 2026-11-26 19:51:45 |
| `20-router-404-tidak-terdaftar.png` | http://localhost/Lab9Web/aplikasi/index.php?page=admin/rahasia | Pengujian rute tidak terdaftar (page=admin/rahasia) menghasilkan respon HTTP 404 dan tampilan 404.php | 2026-11-26 19:51:47 |
| `21-router-page-kosong-dan-array.png` | http://localhost/Lab9Web/aplikasi/index.php?page= | Pengujian parameter rute kosong menghasilkan HTTP 404 tanpa crash sistem | 2026-11-26 19:51:48 |
| `22-uji-path-traversal.png` | http://localhost/Lab9Web/aplikasi/index.php?page=../config/database | Pengujian Directory/Path Traversal (page=../config/database) ditolak tegas oleh whitelist router (404) | 2026-11-26 19:51:49 |
| `23-uji-sql-injection.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Uji SQL Injection: payload ' OR '1'='1' -- tersimpan aman sebagai string literal berkat PDO Prepared Statement | 2026-11-26 19:51:52 |
| `24-uji-xss.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Uji XSS: tag script ter-escape dengan sempurna oleh helper e() dan tampak sebagai teks biasa di browser tanpa alert dieksekusi | 2026-11-26 19:51:57 |
| `25-menu-aktif.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Tantangan: Menu aktif otomatis menyesuaikan rute aktif (Kelola Barang berstatus active) | 2026-11-26 19:51:59 |
| `26-tampilan-mobile.png` | http://localhost/Lab9Web/aplikasi/index.php?page=barang/list | Tampilan responsif pada resolusi perangkat mobile (lebar 390px) | 2026-11-26 19:52:00 |
| `27-phpmyadmin-kondisi-akhir.png` | http://localhost/phpmyadmin/?db=latihan1&table=data_barang | Kondisi akhir database phpMyAdmin setelah pengujian dibersihkan (tepat 3 baris awal) | 2026-11-26 19:52:05 |
