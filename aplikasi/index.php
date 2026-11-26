<?php
/**
 * Front Controller Router
 * Praktikum 9 - Pemrograman Web Modular
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */

// Muat konfigurasi database inti dan fungsi helper bersama
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

// Daftar Whitelist Rute yang Diizinkan
$routes = [
    'dashboard'     => __DIR__ . '/views/dashboard.php',
    'barang/list'   => __DIR__ . '/modules/barang/list.php',
    'barang/add'    => __DIR__ . '/modules/barang/add.php',
    'barang/edit'   => __DIR__ . '/modules/barang/edit.php',
    'barang/delete' => __DIR__ . '/modules/barang/delete.php',
];

// Validasi input parameter URL 'page'
$raw_page = $_GET['page'] ?? 'dashboard';

// Keamanan: Cek tipe data (mencegah parameter injection array seperti ?page[]=x) dan pastikan tidak kosong
if (!is_string($raw_page) || trim($raw_page) === '') {
    $page = null;
} else {
    $page = trim($raw_page);
}

// Cek apakah rute terdaftar di whitelist
if ($page === null || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $view_file = __DIR__ . '/views/404.php';
    $page_title = '404 - Halaman Tidak Ditemukan';
} else {
    $view_file = $routes[$page];
    $page_titles = [
        'dashboard'     => 'Dashboard Ringkasan',
        'barang/list'   => 'Daftar Barang',
        'barang/add'    => 'Tambah Barang',
        'barang/edit'   => 'Ubah Data Barang',
        'barang/delete' => 'Hapus Barang',
    ];
    $page_title = $page_titles[$page] ?? 'Aplikasi Modular';
}

// Khusus aksi penghapusan barang (delete), proses langsung tanpa menyertakan layout header/footer HTML
if ($page === 'barang/delete') {
    require $view_file;
    exit;
}

// Panggil template header bersama
include __DIR__ . '/views/header.php';

// Panggil konten modul sesuai rute terpilih
require $view_file;

// Panggil template footer bersama
include __DIR__ . '/views/footer.php';
