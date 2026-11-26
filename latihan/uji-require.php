<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji require - Lab 9 PHP Modular</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f8fafc; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); max-width: 650px; }
        .pesan-box { background: #dcfce7; border-left: 4px solid #16a34a; padding: 12px; margin: 15px 0; color: #166534; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Praktikum 9: Uji Konstruksi require</h2>
        <p><strong>Sebelum memanggil require:</strong> Baris ini dieksekusi sebelum require dipanggil.</p>
        <hr>
        <?php
        // Menguji pemanggilan file pesan.php dengan require
        require 'pesan.php';
        ?>
        <hr>
        <p><strong>Setelah memanggil require:</strong> Baris ini HANYA akan berjalan jika require berhasil. Jika file tidak ditemukan, PHP melempar Fatal Error dan eksekusi BERHENTI seketika.</p>
    </div>
</body>
</html>
