<?php
// aplikasi/modules/barang/list.php
// Menampilkan daftar seluruh barang dengan PDO Prepared Statement

$sql = "SELECT * FROM data_barang ORDER BY id_barang ASC";
$stmt = $pdo->query($sql);
$barangList = $stmt->fetchAll();
$totalData = count($barangList);
?>

<div class="page-title-box">
    <div>
        <h2>Daftar Data Barang</h2>
        <p>Total Barang Terdaftar: <strong><?= e((string)$totalData) ?></strong> item</p>
    </div>
    <a href="index.php?page=barang/add" class="btn btn-primary">+ Tambah Data Barang</a>
</div>

<div class="content-panel">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th class="text-center" style="width: 80px;">Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-right">Harga Beli</th>
                    <th class="text-right">Harga Jual</th>
                    <th class="text-center" style="width: 70px;">Stok</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalData > 0): ?>
                    <?php $no = 1; foreach ($barangList as $row): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center">
                                <?php if (!empty($row['gambar']) && file_exists(__DIR__ . '/../../gambar/' . $row['gambar'])): ?>
                                    <img src="gambar/<?= e($row['gambar']) ?>" alt="<?= e($row['nama']) ?>" class="img-thumb">
                                <?php else: ?>
                                    <span style="font-size: 11px; color: #94a3b8;">Tidak ada gambar</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= e($row['nama']) ?></strong></td>
                            <td><?= e($row['kategori']) ?></td>
                            <td class="text-right"><?= formatRupiah($row['harga_beli']) ?></td>
                            <td class="text-right"><?= formatRupiah($row['harga_jual']) ?></td>
                            <td class="text-center">
                                <span class="badge <?= $row['stok'] > 0 ? 'badge-success' : 'badge-danger' ?>">
                                    <?= e((string)$row['stok']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="index.php?page=barang/edit&id=<?= e((string)$row['id_barang']) ?>" class="btn btn-warning btn-sm">Ubah</a>
                                
                                <form action="index.php?page=barang/delete" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang <?= e(addslashes($row['nama'])) ?>?');">
                                    <input type="hidden" name="id" value="<?= e((string)$row['id_barang']) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center" style="padding: 30px; color: #64748b;">
                            Belum ada data barang di database.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
