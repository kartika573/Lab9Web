<?php
$page_title = 'Beranda';
include 'header.php';
?>
<h2>Selamat Datang di Halaman Beranda</h2>
<p>Halaman ini menggunakan modularisasi tata letak (layout template) di mana bagian <strong>header</strong> dan <strong>footer</strong> dipisahkan ke dalam berkas tersendiri.</p>

<div class="card-grid">
    <div class="card-item">
        <h3>Modular Header</h3>
        <p>Tag pembuka HTML, metadata head, judul, subjudul identitas mahasiswa, dan navigasi utama terpusat pada <code>header.php</code>.</p>
    </div>
    <div class="card-item">
        <h3>Modular Footer</h3>
        <p>Informasi hak cipta, penutup tag HTML dan body terpusat pada <code>footer.php</code>, memastikan konsistensi tampilan antarhalaman.</p>
    </div>
    <div class="card-item">
        <h3>Prinsip DRY</h3>
        <p>Don't Repeat Yourself: perubahan navigasi atau footer cukup dilakukan pada satu berkas untuk mempengaruhi seluruh halaman.</p>
    </div>
</div>
<?php
include 'footer.php';
?>
