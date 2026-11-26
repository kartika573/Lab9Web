<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji include - Lab 9 PHP Modular</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f8fafc; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); max-width: 650px; }
        .pesan-box { background: #dbeafe; border-left: 4px solid #3b82f6; padding: 12px; margin: 15px 0; color: #1e40af; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Praktikum 9: Uji Konstruksi include</h2>
        <p><strong>Sebelum memanggil include:</strong> Baris ini dieksekusi sebelum file dipanggil.</p>
        <hr>
        <?php
        // Menguji pemanggilan file pesan.php dengan include
        include 'pesan.php';
        ?>
        <hr>
        <p><strong>Setelah memanggil include:</strong> Baris ini tetap berjalan meskipun include gagal (hanya menghasilkan E_WARNING).</p>
    </div>
</body>
</html>
