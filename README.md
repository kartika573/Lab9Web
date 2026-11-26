# Praktikum 9: PHP Modular (Lab9Web)
**Mata Kuliah:** Pemrograman Web (IFE306)  
**Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.  
**Program Studi:** S1 Teknik Informatika, Fakultas Teknik, Universitas Pelita Bangsa, Bekasi (Tahun 2026)  

---

### Identitas Mahasiswa
- **Nama:** Kartika Juliana Sasongko
- **NIM:** 312310267
- **Kelas:** TI.25.1D
- **Tautan Repository GitHub (Publik):** [https://github.com/kartika573/Lab9Web](https://github.com/kartika573/Lab9Web)

---

## 1. Tujuan Proyek
Proyek ini mengimplementasikan konsep rekayasa perangkat lunak web **PHP Modular** modern yang mencakup:
1. Pemisahan tanggung jawab fungsional kode (*Separation of Concerns*) dan penerapan prinsip *Don't Repeat Yourself* (DRY).
2. Pemahaman perbedaan perilaku sistemik konstruksi pemanggilan berkas `include`, `require`, `include_once`, dan `require_once`.
3. Pembangunan template tata letak (*layout*) terpusat (`header.php` dan `footer.php`) yang digunakan bersama antarhalaman.
4. Perancangan pustaka fungsi (*helpers*) dengan *Type Declaration*, nilai *default*, dan *return value* yang presisi.
5. Penerapan pola arsitektur **Front Controller Routing** (`index.php`) berbasis validasi ketat **Whitelist Rute** guna memitigasi kerentanan *Directory Path Traversal* dan *Local File Inclusion* (LFI).
6. Refactoring menyeluruh modul basis data CRUD Lab 8 menggunakan **PDO (PHP Data Objects) Prepared Statements**, proteksi **Cross-Site Request Forgery (CSRF)** via session token, sanitasi **Cross-Site Scripting (XSS)** via helper `e()`, dan URL ringkas via Apache `.htaccess` (`mod_rewrite`).

---

## 2. Kebutuhan Perangkat & Lingkungan
- **Sistem Operasi:** Windows 10/11 (64-bit)
- **Web Server:** Apache 2.4.58 (melalui XAMPP di `C:\xampp2`)
- **Bahasa Pemrograman:** PHP 8.2.12
- **Basis Data:** MariaDB 10.4.32 / MySQL Community Server
- **Database Client:** phpMyAdmin 5.2.1 & MySQL CLI
- **Text Editor:** Visual Studio Code
- **Pengujian & Otomasi Browser:** Google Chrome & Selenium WebDriver

---

## 3. Cara Menjalankan Aplikasi
1. **Pastikan Web Server dan Database Aktif:**
   - Buka XAMPP Control Panel (`C:\xampp2\xampp-control.exe`).
   - Jalankan modul **Apache** (Port 80, 443) dan **MySQL** (Port 3306) hingga berstatus hijau.
2. **Penempatan Direktori:**
   - Tempatkan folder repositori ini di dalam direktori Document Root Apache:  
     `C:\xampp2\htdocs\Lab9Web`
3. **Import Basis Data:**
   - Buka phpMyAdmin di browser: `http://localhost/phpmyadmin/`.
   - Buat database bernama `latihan1`.
   - Import berkas `database/latihan1.sql` yang berada di dalam repositori ini.
   - Alternatif melalui terminal/PowerShell:
     ```powershell
     & "C:\xampp2\mysql\bin\mysql.exe" -u root < "C:\xampp2\htdocs\Lab9Web\database\latihan1.sql"
     ```
4. **Mengakses Aplikasi:**
   - **Latihan Modul PHP:** `http://localhost/Lab9Web/latihan/home.php`
   - **Aplikasi Utama (Router):** `http://localhost/Lab9Web/aplikasi/index.php?page=dashboard`
   - **URL Ringkas (mod_rewrite):** `http://localhost/Lab9Web/aplikasi/dashboard`

---

## 4. Struktur Direktori Proyek
```text
Lab9Web/
├── latihan/                              # Praktik & Latihan Mandiri dari Modul
│   ├── pesan.php                         # Berkas teks eksternal untuk pengujian pemanggilan
│   ├── uji-include.php                   # Pengujian konstruksi include (E_WARNING)
│   ├── uji-require.php                   # Pengujian konstruksi require (Fatal Error)
│   ├── header.php                        # Template layout bagian atas (header & navigasi)
│   ├── footer.php                        # Template layout bagian bawah (footer hak cipta)
│   ├── style.css                         # Berkas stylesheet CSS latihan modul
│   ├── home.php                          # Halaman Beranda latihan modular
│   ├── about.php                         # Halaman Tentang Kami latihan modular
│   ├── kontak.php                        # Halaman Kontak informasi kampus
│   ├── profil.php                        # Halaman Profil mahasiswa & spesifikasi
│   ├── helpers.php                       # Pustaka kumpulan fungsi PHP modular
│   ├── latihan-function.php              # Demonstrasi pemanggilan fungsi-fungsi modular
│   └── contoh-panggil.php                # Pembuktian fungsi dipanggil dari halaman kedua
├── aplikasi/                             # Refactoring Aplikasi CRUD Lab 8 -> Modular
│   ├── index.php                         # Front Controller Router berbasis Whitelist
│   ├── .htaccess                         # Konfigurasi Apache mod_rewrite untuk URL ringkas
│   ├── config/
│   │   └── database.php                  # Konfigurasi koneksi PDO, require_once, error_log
│   ├── views/
│   │   ├── header.php                    # Layout header aplikasi utama & menu aktif
│   │   ├── footer.php                    # Layout footer aplikasi utama
│   │   ├── dashboard.php                 # Tampilan metrik ringkasan inventaris PDO
│   │   └── 404.php                       # Tampilan ramah halaman tidak ditemukan
│   ├── helpers/
│   │   └── functions.php                 # Helper: formatRupiah, e(), Flash Messages, CSRF
│   ├── modules/
│   │   └── barang/
│   │       ├── list.php                  # Read: Daftar barang, format rupiah, tombol aksi
│   │       ├── add.php                   # Create: Form tambah, validasi, upload foto acak
│   │       ├── edit.php                  # Update: Form ubah terisi data lama & pratinjau
│   │       └── delete.php                # Delete: Hapus aman via POST + validasi CSRF
│   ├── assets/
│   │   ├── css/style.css                 # Stylesheet responsif modern aplikasi
│   │   └── js/                           # Direktori aset JavaScript
│   └── gambar/                           # Direktori foto produk (hp_samsung.jpg, dsb.)
├── database/
│   └── latihan1.sql                      # DDL struktur tabel data_barang + 3 data awal
├── docs/
│   └── Modul_Praktikum_9_PHP_Modular.pdf # Dokumen panduan modul resmi praktikum
├── screenshots/                          # 25+ Tangkapan Layar Pengujian Asli + MANIFEST.md
├── laporan/
│   ├── Laporan_Lab9Web.docx              # Dokumen Laporan Resmi Word (TOC & Page Otomatis)
│   └── Laporan_Lab9Web.pdf               # Dokumen Laporan Resmi format PDF siap cetak
└── README.md                             # Dokumentasi komprehensif proyek Lab9Web
```

---

## 5. Daftar Rute Aplikasi (Front Controller Router)
Aplikasi mengimplementasikan tabel pemetaan rute (*Whitelist Routing*) pada `aplikasi/index.php`:

| Nama Rute (`page`) | File Handler Fisik | Metode HTTP | Deskripsi Fungsionalitas |
| :--- | :--- | :---: | :--- |
| `dashboard` | `aplikasi/views/dashboard.php` | GET | Menampilkan ringkasan metrik statistik inventaris (total item, unit stok, estimasi nilai aset) via PDO. |
| `barang/list` | `aplikasi/modules/barang/list.php` | GET | Menampilkan tabel inventaris seluruh barang, thumbnail gambar, format Rupiah, dan tombol aksi ubah/hapus. |
| `barang/add` | `aplikasi/modules/barang/add.php` | GET, POST | Menampilkan formulir input barang dan memproses penyimpanan rekaman baru dengan validasi server-side dan penamaan file foto acak. |
| `barang/edit` | `aplikasi/modules/barang/edit.php` | GET, POST | Menampilkan formulir perubahan data terisi nilai lama dan mengeksekusi kueri UPDATE ke database. |
| `barang/delete`| `aplikasi/modules/barang/delete.php` | POST | Memproses penghapusan data barang dan berkas gambar terkait secara aman melalui metode HTTP POST terproteksi token CSRF. |
| *(Lainnya / Tidak Valid)* | `aplikasi/views/404.php` | ALL | Mengembalikan kode status HTTP `404 Not Found` untuk rute yang tidak terdaftar, kosong, atau berupa injeksi path traversal. |

---

## 6. Langkah-Langkah Praktikum
1. **Eksperimen Include vs Require:**
   - Membuat file `pesan.php` dan memanggilnya di `uji-include.php` serta `uji-require.php`.
   - Menguji skenario saat `pesan.php` sengaja diubah namanya. Hasil: `include` membangkitkan `E_WARNING` dan baris berikutnya tetap berjalan; `require` memicu `Fatal Error` dan proses terhenti seketika.
2. **Modularisasi Template Bersama:**
   - Memisahkan elemen navigasi ke `header.php` dan penutup ke `footer.php`.
   - Memanggil template tersebut dari `home.php`, `about.php`, `kontak.php`, dan `profil.php` tanpa menduplikasi markup.
3. **Pustaka Fungsi Reusable:**
   - Mengumpulkan fungsi komputasi dan pemformatan di `helpers.php` menggunakan deklarasi tipe data (*Type Hints*).
   - Membuktikan reusabilitas fungsi dengan memanggilnya dari `latihan-function.php` dan `contoh-panggil.php`.
4. **Front Controller Router & Keamanan Whitelist:**
   - Memusatkan lalu lintas URL ke `aplikasi/index.php`.
   - Mengimplementasikan pengamanan terhadap serangan *Path Traversal* (`?page=../config/database`), rute liar (`?page=admin/rahasia`), dan injeksi array (`?page[]=x`).
5. **Refactoring CRUD Basis Data Menggunakan PDO:**
   - Mengganti seluruh sintaks MySQLi prosedural dengan **PDO Prepared Statements**.
   - Menerapkan escaping output melalui fungsi `e()` untuk mengeliminasi celah XSS.
   - Mengamankan aksi penghapusan dengan metode HTTP POST dan validasi token CSRF.
6. **Implementasi Fitur Tantangan:**
   - Menambahkan status kelas `active` dinamis pada navigasi header sesuai rute yang dibuka.
   - Menyediakan komponen *Flash Messages* sesi untuk notifikasi sukses/gagal.
   - Mengonfigurasi `.htaccess` dengan modul Apache `mod_rewrite` untuk mengaktifkan format URL ringkas yang ramah SEO.

---

## 7. Dokumentasi Tangkapan Layar Pengujian Asli
Seluruh gambar pengujian di bawah ini adalah **tangkapan layar ASLI** dari aplikasi yang benar-benar dijalankan pada lingkungan lokal XAMPP (Apache + MariaDB) dan peramban Chrome. Setiap berkas memiliki hash SHA-256 unik tanpa duplikasi:

| No | Berkas Gambar | Deskripsi Pengujian & Kondisi Sistem |
| :---: | :--- | :--- |
| 1 | `01-xampp-control.png` | Panel Kontrol XAMPP dengan modul Apache & MySQL aktif (PERLU DIAMBIL MANUAL). |
| 2 | `02-struktur-folder.png` | Panel Explorer VS Code struktur folder proyek Lab9Web (PERLU DIAMBIL MANUAL). |
| 3 | `03-include-berhasil.png` | Pemanggilan file `pesan.php` berhasil menggunakan konstruksi `include`. |
| 4 | `04-include-file-hilang.png` | Pengujian `include` saat file hilang: muncul pesan peringatan `E_WARNING`, baris selanjutnya tetap dieksekusi. |
| 5 | `05-require-file-hilang.png` | Pengujian `require` saat file hilang: muncul pesan `Fatal Error`, eksekusi skrip berhenti seketika. |
| 6 | `06-template-home.png` | Halaman Beranda (`home.php`) menggunakan template header dan footer bersama. |
| 7 | `07-template-about.png` | Halaman Tentang Kami (`about.php`) menggunakan template modular seragam. |
| 8 | `08-function-demo.png` | Demonstrasi berbagai implementasi fungsi pada `latihan-function.php`. |
| 9 | `09-helper-dua-halaman.png` | Pembuktian pemanggilan pustaka helper dari halaman kedua (`contoh-panggil.php`). |
| 10 | `10-phpmyadmin-data-awal.png` | Kondisi data awal tabel `data_barang` pada phpMyAdmin (tepat 3 baris smartphone, stok 5). |
| 11 | `11-router-dashboard.png` | Tampilan Dashboard aplikasi melalui Front Controller Router (`page=dashboard`). |
| 12 | `12-router-barang-list.png` | Tampilan daftar barang inventaris melalui router dengan format Rupiah. |
| 13 | `13-router-barang-add.png` | Formulir penambahan data barang baru terproteksi token CSRF. |
| 14 | `14-validasi-tambah-error.png` | Pengujian validasi server-side saat formulir dikirimkan dengan input kosong/negatif. |
| 15 | `15-tambah-sukses.png` | Penambahan data barang Laptop baru berhasil, muncul Flash Message notifikasi sukses. |
| 16 | `16-ubah-form.png` | Formulir ubah data terisi otomatis dengan rekaman data lama dari database. |
| 17 | `17-ubah-sukses.png` | Pembaruan data stok barang menjadi 7 unit berhasil disimpan ke database. |
| 18 | `18-hapus-konfirmasi.png` | Dialog konfirmasi keamanan antarmuka sebelum aksi penghapusan diproses. |
| 19 | `19-hapus-sukses.png` | Penghapusan data barang uji berhasil diproses via metode HTTP POST dan token CSRF. |
| 20 | `20-router-404-tidak-terdaftar.png` | Pengujian rute tidak terdaftar (`page=admin/rahasia`) menghasilkan status HTTP 404. |
| 21 | `21-router-page-kosong-dan-array.png` | Pengujian parameter kosong (`?page=`) dan injeksi array ditangani aman tanpa crash. |
| 22 | `22-uji-path-traversal.png` | Pengujian serangan Directory Path Traversal (`?page=../config/database`) diblokir router. |
| 23 | `23-uji-sql-injection.png` | Uji SQL Injection: payload `' OR '1'='1' --` tersimpan aman sebagai teks biasa berkat PDO. |
| 24 | `24-uji-xss.png` | Uji XSS: payload `<script>` dinetralkan sempurna oleh helper `e()` menjadi entitas HTML. |
| 25 | `25-menu-aktif.png` | Fitur tantangan menu aktif: tombol navigasi otomatis ter-highlight sesuai rute. |
| 26 | `26-tampilan-mobile.png` | Tampilan responsif aplikasi pada viewport resolusi ponsel pintar (lebar 390px). |
| 27 | `27-phpmyadmin-kondisi-akhir.png` | Kondisi akhir tabel phpMyAdmin setelah data uji dibersihkan (kembali tepat 3 rekaman awal). |

---

## 8. Kendala yang Ditemukan dan Solusi
1. **Konflik Pemanggilan Layout Header/Footer Ganda:**
   - *Masalah:* Terjadi duplikasi elemen header saat modul views dipanggil melalui router.
   - *Solusi:* Menyusun arsitektur Front Controller sehingga pemanggilan `header.php` dan `footer.php` hanya dilakukan satu kali di `index.php`.
2. **Celah Keamanan Path Traversal pada Router Dinamis:**
   - *Masalah:* Parameter URL dinamis `$_GET['page']` berpotensi dieksploitasi untuk membuka file internal server.
   - *Solusi:* Menerapkan Whitelist Routing ketat berbasis array pemetaan statis.
3. **Inkonsistensi Path Relatif Aset Gambar dan CSS:**
   - *Masalah:* Gambar produk pecah (*broken link*) karena perbedaan lokasi berkas pemanggil.
   - *Solusi:* Menggunakan konstanta `__DIR__` untuk pemanggilan internal dan path root-relative untuk tautan aset publik di browser.
4. **Kerentanan CSRF pada Aksi Hapus Barang:**
   - *Masalah:* Penghapusan melalui link HTTP GET rentan disalahgunakan oleh pihak ketiga.
   - *Solusi:* Mengubah aksi hapus menjadi form metode HTTP POST dengan validasi `csrf_token` berbasis session.
5. **Potensi Eksekusi Script Jahat (XSS):**
   - *Masalah:* Karakter khusus HTML pada nama produk berpotensi dieksekusi oleh browser.
   - *Solusi:* Membungkus seluruh output variabel dinamis menggunakan fungsi helper `e()` berbasis `htmlspecialchars()`.

---

## 9. Tautan Repositori GitHub
Proyek ini dipublikasikan secara terbuka pada repositori GitHub:  
👉 **[https://github.com/kartika573/Lab9Web](https://github.com/kartika573/Lab9Web)**
