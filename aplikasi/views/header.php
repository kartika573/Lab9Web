<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?>Lab 9 PHP Modular</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout-wrapper">
        <header class="navbar-header">
            <div class="header-content">
                <div class="brand-group">
                    <h1 class="brand-title">Aplikasi Pengelolaan Data Barang Modular</h1>
                    <p class="brand-subtitle">Kartika Juliana Sasongko | NIM: 312310267 | Kelas: TI.25.1D | Praktikum 9</p>
                </div>
                <nav class="nav-links">
                    <a href="index.php?page=dashboard" class="<?= ($page ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
                    <a href="index.php?page=barang/list" class="<?= str_starts_with($page ?? '', 'barang') ? 'active' : '' ?>">Kelola Barang</a>
                    <a href="../latihan/home.php" target="_blank">Latihan Modul &nearr;</a>
                </nav>
            </div>
        </header>

        <main class="main-body">
            <?php
            $flash = getFlash();
            if ($flash):
            ?>
                <div class="alert alert-<?= $flash['tipe'] === 'sukses' ? 'success' : 'danger' ?>">
                    <?= e($flash['pesan']) ?>
                </div>
            <?php endif; ?>
