<?php
$page_title = 'Panggil Helper dari Halaman Lain';
require_once 'helpers.php';
include 'header.php';
?>
<h2>Uji Reusabilitas: Panggilan Helper dari Halaman Kedua</h2>
<p>Halaman ini membuktikan bahwa pustaka <code>helpers.php</code> dapat digunakan berulang kali pada halaman yang berbeda tanpa mendefinisikan ulang function (prinsip modularitas dan reusabilitas).</p>

<table class="table-data">
    <thead>
        <tr>
            <th>Pengujian Function</th>
            <th>Input Parameter</th>
            <th>Hasil Eksekusi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>sapaPengguna()</code></td>
            <td>"Kartika Juliana Sasongko", "siang"</td>
            <td><strong><?php echo sapaPengguna('Kartika Juliana Sasongko', 'siang'); ?></strong></td>
        </tr>
        <tr>
            <td><code>hitungLuasPersegiPanjang()</code></td>
            <td>panjang = 20, lebar = 15</td>
            <td><?php echo hitungLuasPersegiPanjang(20, 15); ?> m&sup2;</td>
        </tr>
        <tr>
            <td><code>hitungDiskon()</code></td>
            <td>belanja = 1.000.000, diskon = 20%</td>
            <td>Rp <?php echo number_format(hitungDiskon(1000000, 20), 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td><code>tentukanStatusNilai()</code></td>
            <td>nilai = 92</td>
            <td><?php echo tentukanStatusNilai(92); ?></td>
        </tr>
        <tr>
            <td><code>konversiCelciusKeFahrenheit()</code></td>
            <td>suhu = 100&deg;C (titik didih)</td>
            <td><?php echo konversiCelciusKeFahrenheit(100); ?>&deg;F</td>
        </tr>
    </tbody>
</table>
<?php
include 'footer.php';
?>
