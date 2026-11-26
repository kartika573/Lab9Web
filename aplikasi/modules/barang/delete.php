<?php
// aplikasi/modules/barang/delete.php
// Menangani proses penghapusan barang secara aman

// Hanya izinkan metode HTTP POST untuk aksi penghapusan
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    setFlash('gagal', 'Metode request tidak diizinkan. Penghapusan harus melalui POST.');
    header('Location: index.php?page=barang/list');
    exit;
}

// Verifikasi CSRF Token
if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash('gagal', 'Permintaan ditolak: Token CSRF tidak valid atau telah kadaluarsa.');
    header('Location: index.php?page=barang/list');
    exit;
}

$id = $_POST['id'] ?? null;
if (!$id || !ctype_digit((string)$id)) {
    setFlash('gagal', 'ID barang tidak valid.');
    header('Location: index.php?page=barang/list');
    exit;
}

try {
    // Ambil data untuk mengetahui nama dan berkas gambar sebelum dihapus
    $stmtFind = $pdo->prepare("SELECT nama, gambar FROM data_barang WHERE id_barang = :id");
    $stmtFind->execute([':id' => $id]);
    $item = $stmtFind->fetch();

    if ($item) {
        $stmtDelete = $pdo->prepare("DELETE FROM data_barang WHERE id_barang = :id");
        $stmtDelete->execute([':id' => $id]);

        // Hapus file gambar jika ada dan bukan gambar bawaan contoh
        if (!empty($item['gambar']) && !str_starts_with($item['gambar'], 'hp_') && file_exists(__DIR__ . '/../../gambar/' . $item['gambar'])) {
            @unlink(__DIR__ . '/../../gambar/' . $item['gambar']);
        }

        setFlash('sukses', "Data barang '" . $item['nama'] . "' berhasil dihapus.");
    } else {
        setFlash('gagal', 'Data barang tidak ditemukan di database.');
    }
} catch (PDOException $e) {
    error_log("[Delete Error] " . $e->getMessage());
    setFlash('gagal', 'Gagal menghapus data dari database.');
}

header('Location: index.php?page=barang/list');
exit;
