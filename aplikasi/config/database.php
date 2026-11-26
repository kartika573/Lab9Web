<?php
/**
 * Konfigurasi Database dengan PDO (PHP Data Objects)
 * Praktikum 9 - Pemrograman Web Modular
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */

$host = '127.0.0.1';
$db   = 'latihan1';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Log pesan error teknis ke log server untuk audit dan keamanan
    error_log("[Database Connection Error] " . $e->getMessage());
    // Tampilkan pesan umum yang aman tanpa membocorkan kredensial database
    die("Koneksi ke database gagal. Silakan periksa konfigurasi server database Anda.");
}
