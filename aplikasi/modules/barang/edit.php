<?php
// aplikasi/modules/barang/edit.php
$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    setFlash('gagal', 'Parameter ID barang tidak valid.');
    header('Location: index.php?page=barang/list');
    exit;
}

// Ambil data barang lama menggunakan PDO prepared statement
$stmt = $pdo->prepare("SELECT * FROM data_barang WHERE id_barang = :id");
$stmt->execute([':id' => $id]);
$barang = $stmt->fetch();

if (!$barang) {
    setFlash('gagal', 'Data barang yang ingin diubah tidak ditemukan.');
    header('Location: index.php?page=barang/list');
    exit;
}

$errors = [];
$nama       = $barang['nama'];
$kategori   = $barang['kategori'];
$harga_beli = $barang['harga_beli'];
$harga_jual = $barang['harga_jual'];
$stok       = $barang['stok'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF Token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token keamanan CSRF tidak valid!';
    }

    $nama       = trim($_POST['nama'] ?? '');
    $kategori   = trim($_POST['kategori'] ?? '');
    $harga_beli = trim($_POST['harga_beli'] ?? '');
    $harga_jual = trim($_POST['harga_jual'] ?? '');
    $stok       = trim($_POST['stok'] ?? '');

    // Validasi input
    if ($nama === '') {
        $errors[] = 'Nama barang tidak boleh kosong.';
    }
    if ($kategori === '') {
        $errors[] = 'Kategori barang harus dipilih.';
    }
    if ($harga_beli === '' || !is_numeric($harga_beli) || $harga_beli < 0) {
        $errors[] = 'Harga beli harus berupa angka positif.';
    }
    if ($harga_jual === '' || !is_numeric($harga_jual) || $harga_jual < 0) {
        $errors[] = 'Harga jual harus berupa angka positif.';
    }
    if ($stok === '' || !ctype_digit((string)$stok) || (int)$stok < 0) {
        $errors[] = 'Stok barang harus berupa bilangan bulat positif.';
    }

    $nama_file_gambar = $barang['gambar'];
    // Jika ada upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['gambar'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Terjadi kesalahan saat mengunggah foto baru.';
        } else {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($fileExt, $allowedExtensions)) {
                $errors[] = 'Format gambar tidak diizinkan! Hanya JPG, JPEG, PNG, dan WEBP.';
            } else {
                $nama_file_gambar = 'barang_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $fileExt;
                $targetPath = __DIR__ . '/../../gambar/' . $nama_file_gambar;
                if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $errors[] = 'Gagal menyimpan foto baru ke direktori server.';
                    $nama_file_gambar = $barang['gambar'];
                } else {
                    // Hapus gambar lama jika ada dan bukan gambar default hp
                    if (!empty($barang['gambar']) && !str_starts_with($barang['gambar'], 'hp_') && file_exists(__DIR__ . '/../../gambar/' . $barang['gambar'])) {
                        @unlink(__DIR__ . '/../../gambar/' . $barang['gambar']);
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            $sqlUpdate = "UPDATE data_barang SET 
                            nama = :nama, 
                            kategori = :kategori, 
                            harga_beli = :harga_beli, 
                            harga_jual = :harga_jual, 
                            stok = :stok, 
                            gambar = :gambar 
                          WHERE id_barang = :id";
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            $stmtUpdate->execute([
                ':nama'       => $nama,
                ':kategori'   => $kategori,
                ':harga_beli' => $harga_beli,
                ':harga_jual' => $harga_jual,
                ':stok'       => $stok,
                ':gambar'     => $nama_file_gambar,
                ':id'         => $id,
            ]);

            setFlash('sukses', "Data barang '{$nama}' berhasil diperbarui.");
            header('Location: index.php?page=barang/list');
            exit;
        } catch (PDOException $e) {
            error_log("[Update Error] " . $e->getMessage());
            $errors[] = 'Terjadi kesalahan saat memperbarui data di database.';
        }
    }
}
?>

<div class="page-title-box">
    <h2>Ubah Data Barang (ID: <?= e((string)$barang['id_barang']) ?>)</h2>
    <a href="index.php?page=barang/list" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
</div>

<div class="content-panel">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Terjadi Kesalahan:</strong>
            <ul style="margin-left: 20px; margin-top: 5px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="index.php?page=barang/edit&id=<?= e((string)$barang['id_barang']) ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">

        <div class="form-group">
            <label for="nama">Nama Barang *</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($nama) ?>" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori Barang *</label>
            <select id="kategori" name="kategori" class="form-control" required>
                <option value="Elektronik" <?= $kategori === 'Elektronik' ? 'selected' : '' ?>>Elektronik</option>
                <option value="Komputer" <?= $kategori === 'Komputer' ? 'selected' : '' ?>>Komputer</option>
                <option value="Telekomunikasi" <?= $kategori === 'Telekomunikasi' ? 'selected' : '' ?>>Telekomunikasi</option>
                <option value="Aksesoris" <?= $kategori === 'Aksesoris' ? 'selected' : '' ?>>Aksesoris</option>
            </select>
        </div>

        <div class="form-group">
            <label for="harga_beli">Harga Beli (Rp) *</label>
            <input type="number" id="harga_beli" name="harga_beli" class="form-control" value="<?= e((string)$harga_beli) ?>" required>
        </div>

        <div class="form-group">
            <label for="harga_jual">Harga Jual (Rp) *</label>
            <input type="number" id="harga_jual" name="harga_jual" class="form-control" value="<?= e((string)$harga_jual) ?>" required>
        </div>

        <div class="form-group">
            <label for="stok">Stok Barang *</label>
            <input type="number" id="stok" name="stok" class="form-control" value="<?= e((string)$stok) ?>" required>
        </div>

        <div class="form-group">
            <label>Gambar Saat Ini</label>
            <div style="margin: 8px 0;">
                <?php if (!empty($barang['gambar']) && file_exists(__DIR__ . '/../../gambar/' . $barang['gambar'])): ?>
                    <img src="gambar/<?= e($barang['gambar']) ?>" alt="<?= e($barang['nama']) ?>" class="img-thumb" style="width: 80px; height: 80px;">
                    <p class="form-help">Berkas: <?= e($barang['gambar']) ?></p>
                <?php else: ?>
                    <p class="form-help">Belum ada gambar terunggah.</p>
                <?php endif; ?>
            </div>
            <label for="gambar" style="margin-top: 10px;">Ganti Foto (Opsional)</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <p class="form-help">Biarkan kosong jika tidak ingin mengganti gambar.</p>
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php?page=barang/list" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
