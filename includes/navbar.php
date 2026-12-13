<?php $baseUrl = basePublicUrl(); ?>
<header class="site-header">
    <div class="container navbar">
        <a href="<?= e($baseUrl); ?>/index.php" class="brand">
            <span class="brand-icon">☪</span>
            <span><strong>SIMAS</strong><small>Manajemen Masjid</small></span>
        </a>
        <button class="menu-toggle" id="menuToggle" aria-label="Buka navigasi" aria-expanded="false">☰</button>
        <nav class="nav-menu" id="navMenu">
            <a href="<?= e($baseUrl); ?>/index.php#beranda">Beranda</a>
            <a href="<?= e($baseUrl); ?>/pages/profil.php">Tentang Kami</a>
            <a href="<?= e($baseUrl); ?>/pages/jadwal.php">Jadwal Ibadah</a>
            <a href="<?= e($baseUrl); ?>/index.php#layanan">Layanan</a>
            <a href="<?= e($baseUrl); ?>/pages/kegiatan.php">Kalender &amp; Kegiatan</a>
            <a href="<?= e($baseUrl); ?>/pages/keuangan.php">Transparansi</a>
            <a href="<?= e($baseUrl); ?>/pages/donasi.php">Infaq &amp; Sedekah</a>
            <a href="<?= e($baseUrl); ?>/admin/auth/login.php" class="nav-login">Login Pengelola</a>
        </nav>
    </div>
</header>
