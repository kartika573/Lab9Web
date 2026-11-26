<?php
// aplikasi/views/dashboard.php
// Menghitung ringkasan statistik barang menggunakan PDO
$stmt = $pdo->query("SELECT COUNT(*) AS total_item, COALESCE(SUM(stok), 0) AS total_stok, COALESCE(SUM(harga_beli * stok), 0) AS total_aset FROM data_barang");
$stat = $stmt->fetch();
?>
<div class="page-title-box">
    <h2>Dashboard Ringkasan Aplikasi</h2>
    <p>Selamat datang di sistem informasi inventaris berbasis arsitektur <strong>PHP Modular</strong>.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num"><?= e((string)$stat['total_item']) ?></div>
        <div class="stat-label">Jenis Produk Terdaftar</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= e((string)$stat['total_stok']) ?></div>
        <div class="stat-label">Total Unit Stok Barang</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= formatRupiah($stat['total_aset']) ?></div>
        <div class="stat-label">Estimasi Nilai Aset Barang</div>
    </div>
</div>

<div class="content-panel">
    <h3>Spesifikasi Modularisasi & Keamanan</h3>
    <ul class="feature-list">
        <li><strong>Front Controller Architecture:</strong> Seluruh permintaan diarahkan melalui <code>index.php</code> dengan pengecekan whitelist rute terpusat.</li>
        <li><strong>Keamanan Database PDO:</strong> Menggunakan PDO prepared statement dengan named/positional parameter untuk mencegah serangan SQL Injection secara tuntas.</li>
        <li><strong>Cross-Site Scripting (XSS) Prevention:</strong> Menggunakan helper fungsi <code>e()</code> (htmlspecialchars) untuk setiap data output dinamis.</li>
        <li><strong>Proteksi CSRF:</strong> Seluruh aksi modifikasi data penting (seperti penghapusan barang) diproteksi menggunakan token CSRF berbasis session dan metode HTTP POST.</li>
        <li><strong>Pemisahan Tanggung Jawab:</strong> File dikelompokkan ke dalam direktori <code>config/</code>, <code>views/</code>, <code>helpers/</code>, dan <code>modules/</code>.</li>
    </ul>

    <div style="margin-top: 20px;">
        <a href="index.php?page=barang/list" class="btn btn-primary">Lihat & Kelola Data Barang &rarr;</a>
    </div>
</div>
