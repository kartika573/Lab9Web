<?php
$page_title = 'Demo Function';
require_once 'helpers.php';
include 'header.php';
?>
<h2>Demonstrasi Function PHP Modular</h2>
<p>Halaman ini memanggil berbagai function yang telah didefinisikan secara terpusat pada file <code>helpers.php</code>.</p>

<div class="card-grid">
    <div class="card-item">
        <h3>1. tampilkanSalam() & sapaPengguna()</h3>
        <?php
        tampilkanSalam();
        echo "<p>" . sapaPengguna("Kartika Juliana Sasongko", "pagi") . "</p>";
        echo "<p>" . sapaPengguna("Budi Santoso") . " <em>(menggunakan nilai default waktu='pagi')</em></p>";
        ?>
    </div>

    <div class="card-item">
        <h3>2. hitungLuasPersegiPanjang()</h3>
        <?php
        $p = 12.5; $l = 8.0;
        $luas = hitungLuasPersegiPanjang($p, $l);
        echo "<p>Panjang: {$p} cm<br>Lebar: {$l} cm<br><strong>Luas: {$luas} cm&sup2;</strong></p>";
        ?>
    </div>

    <div class="card-item">
        <h3>3. hitungDiskon()</h3>
        <?php
        $belanja = 500000;
        $diskon1 = hitungDiskon($belanja); // default 10%
        $diskon2 = hitungDiskon($belanja, 15); // custom 15%
        echo "<p>Total Belanja: Rp " . number_format($belanja, 0, ',', '.') . "<br>";
        echo "Diskon Default (10%): Rp " . number_format($diskon1, 0, ',', '.') . "<br>";
        echo "Diskon Promo (15%): Rp " . number_format($diskon2, 0, ',', '.') . "</p>";
        ?>
    </div>

    <div class="card-item">
        <h3>4. konversiCelciusKeFahrenheit()</h3>
        <?php
        $c = 36.5;
        $f = konversiCelciusKeFahrenheit($c);
        echo "<p>Suhu Celcius: {$c}&deg;C<br><strong>Hasil Fahrenheit: {$f}&deg;F</strong></p>";
        ?>
    </div>

    <div class="card-item">
        <h3>5. tentukanStatusNilai()</h3>
        <?php
        echo "<p>Mahasiswa A: " . tentukanStatusNilai(85) . "</p>";
        echo "<p>Mahasiswa B: " . tentukanStatusNilai(54) . "</p>";
        ?>
    </div>

    <div class="card-item">
        <h3>6. hitungTotal()</h3>
        <?php
        $total = hitungTotal(250000, 3, 5);
        echo "<p>Beli 3 item @ Rp 250.000 diskon 5%:<br><strong>Total Akhir: Rp " . number_format($total, 0, ',', '.') . "</strong></p>";
        ?>
    </div>
</div>
<?php
include 'footer.php';
?>
