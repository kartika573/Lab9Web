<?php
// aplikasi/modules/barang/add.php
$errors = [];
$nama = '';
$kategori = 'Elektronik';
$harga_beli = '';
$harga_jual = '';
$stok = '';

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

    // Validasi Server-Side
    if ($nama === '') {
        $errors[] = 'Nama barang wajib diisi.';
    }
    if ($kategori === '') {
        $errors[] = 'Kategori barang wajib dipilih.';
    }
    if ($harga_beli === '' || !is_numeric($harga_beli) || $harga_beli < 0) {
        $errors[] = 'Harga beli harus berupa angka positif.';
    }
    if ($harga_jual === '' || !is_numeric($harga_jual) || $harga_jual < 0) {
        $errors[] = 'Harga jual harus berupa angka positif.';
    }
    if ($stok === '' || !ctype_digit($stok) || (int)$stok < 0) {
        $errors[] = 'Stok barang harus berupa angka bulat positif.';
    }

    // Penanganan upload berkas gambar
    $nama_file_gambar = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['gambar'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Terjadi kesalahan saat mengunggah file gambar.';
        } else {
            // Validasi format file gambar
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($fileExt, $allowedExtensions)) {
                $errors[] = 'Format gambar tidak diizinkan! Hanya diperbolehkan ekstensi JPG, JPEG, PNG, dan WEBP.';
            } else {
                // Acak nama berkas untuk mencegah konflik nama dan directory traversal
                $nama_file_gambar = 'barang_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $fileExt;
                $targetPath = __DIR__ . '/../../gambar/' . $nama_file_gambar;
                if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $errors[] = 'Gagal menyimpan file gambar ke direktori server.';
                    $nama_file_gambar = null;
                }
            }
        }
    }

    // Jika tidak ada error, simpan data ke database dengan PDO prepared statement
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO data_barang (nama, kategori, harga_beli, harga_jual, stok, gambar) 
                    VALUES (:nama, :kategori, :harga_beli, :harga_jual, :stok, :gambar)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nama'       => $nama,
                ':kategori'   => $kategori,
                ':harga_beli' => $harga_beli,
                ':harga_jual' => $harga_jual,
                ':stok'       => $stok,
                ':gambar'     => $nama_file_gambar,
            ]);

            setFlash('sukses', "Data barang '{$nama}' berhasil ditambahkan ke inventaris.");
            header('Location: index.php?page=barang/list');
            exit;
        } catch (PDOException $e) {
            error_log("[Insert Error] " . $e->getMessage());
            $errors[] = 'Terjadi kesalahan saat menyimpan data ke database.';
        }
    }
}
?>

<div class="page-title-box">
    <h2>Tambah Data Barang Baru</h2>
    <a href="index.php?page=barang/list" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
</div>

<div class="content-panel">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Terjadi Kesalahan Validasi:</strong>
            <ul style="margin-left: 20px; margin-top: 5px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="index.php?page=barang/add" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">

        <div class="form-group">
            <label for="nama">Nama Barang *</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($nama) ?>" required placeholder="Contoh: HP Samsung Galaxy A54">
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
            <input type="number" id="harga_beli" name="harga_beli" class="form-control" value="<?= e($harga_beli) ?>" required placeholder="Contoh: 2500000">
        </div>

        <div class="form-group">
            <label for="harga_jual">Harga Jual (Rp) *</label>
            <input type="number" id="harga_jual" name="harga_jual" class="form-control" value="<?= e($harga_jual) ?>" required placeholder="Contoh: 3000000">
        </div>

        <div class="form-group">
            <label for="stok">Stok Awal *</label>
            <input type="number" id="stok" name="stok" class="form-control" value="<?= e($stok) ?>" required placeholder="Contoh: 10">
        </div>

        <div class="form-group">
            <label for="gambar">File Foto Barang (JPG, PNG, WEBP)</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <p class="form-help">Biarkan kosong jika tidak ingin mengunggah foto.</p>
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" class="btn btn-primary">Simpan Data Barang</button>
            <a href="index.php?page=barang/list" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
