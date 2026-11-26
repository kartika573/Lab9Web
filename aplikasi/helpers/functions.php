<?php
/**
 * Helper Functions Pustaka Bersama
 * Praktikum 9 - Pemrograman Web Modular
 * Mahasiswa: Kartika Juliana Sasongko (312310267) - TI.25.1D
 */

// Memulai session jika belum aktif untuk mendukung Flash Messages dan CSRF Token
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escaping output untuk mencegah serangan Cross-Site Scripting (XSS)
 */
function e(?string $string): string {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format angka nominal ke format mata uang Rupiah Indonesia
 */
function formatRupiah(float|int|string|null $angka): string {
    $val = (float)($angka ?? 0);
    return 'Rp ' . number_format($val, 0, ',', '.');
}

/**
 * Hitung potongan harga diskon
 */
function hitungDiskon(float $totalBelanja, float $persenDiskon = 10): float {
    return $totalBelanja * ($persenDiskon / 100);
}

/**
 * Validasi sintaks email
 */
function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Meringkas teks panjang dengan elipsis (...)
 */
function ringkasTeks(string $teks, int $panjangMaks = 50): string {
    if (mb_strlen($teks) <= $panjangMaks) {
        return $teks;
    }
    return mb_substr($teks, 0, $panjangMaks) . '...';
}

/**
 * Mengatur pesan flash session
 */
function setFlash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = [
        'tipe' => $tipe, // 'sukses' atau 'gagal'
        'pesan' => $pesan
    ];
}

/**
 * Mengambil dan menghapus pesan flash session
 */
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Menghasilkan token CSRF unik per sesi
 */
function getCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memvalidasi token CSRF yang dikirimkan melalui form POST
 */
function verifyCsrfToken(?string $token): bool {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
