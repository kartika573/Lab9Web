<?php
// aplikasi/views/404.php
?>
<div class="error-container">
    <div class="error-code">404</div>
    <h2 class="error-title">Halaman Tidak Ditemukan</h2>
    <p class="error-desc">Maaf, rute halaman <code><?= e(is_string($_GET['page'] ?? null) ? $_GET['page'] : 'tidak valid') ?></code> yang Anda tuju tidak terdaftar di dalam whitelist sistem router aplikasi.</p>
    <a href="index.php?page=dashboard" class="btn btn-primary">&larr; Kembali ke Dashboard</a>
</div>
