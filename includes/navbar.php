<?php $baseUrl = basePublicUrl(); ?>
<header class="site-header">
    <div class="container navbar">
        <a href="<?= e($baseUrl); ?>/index.php" class="brand" aria-label="SIMAS - Beranda">
            <span class="brand-icon" aria-hidden="true">☪</span>
            <span class="brand-copy"><strong>SIMAS</strong><small>Manajemen Masjid</small></span>
        </a>

        <button class="menu-toggle" id="menuToggle" type="button"
                aria-label="Buka navigasi" aria-controls="navMenu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="nav-menu" id="navMenu" aria-label="Navigasi utama">
            <a class="nav-link" href="<?= e($baseUrl); ?>/index.php#beranda">Beranda</a>
            <a class="nav-link" href="<?= e($baseUrl); ?>/pages/profil.php">Tentang Kami</a>
            <a class="nav-link" href="<?= e($baseUrl); ?>/pages/jadwal.php">Jadwal Ibadah</a>

            <div class="nav-dropdown">
                <button class="nav-link nav-dropdown-toggle" type="button" aria-expanded="false">
                    Layanan <span class="nav-chevron" aria-hidden="true">⌄</span>
                </button>
                <div class="nav-dropdown-menu">
                    <a href="<?= e($baseUrl); ?>/pages/jadwal.php">Jadwal Ibadah</a>
                    <a href="<?= e($baseUrl); ?>/pages/kegiatan.php">Agenda &amp; Kegiatan</a>
                    <a href="<?= e($baseUrl); ?>/pages/berita.php">Berita Masjid</a>
                    <a href="<?= e($baseUrl); ?>/pages/keuangan.php">Transparansi Keuangan</a>
                    <a href="<?= e($baseUrl); ?>/admin/auth/login.php">Login Pengelola</a>
                </div>
            </div>

            <a class="nav-link" href="<?= e($baseUrl); ?>/pages/kegiatan.php">Kalender &amp; Kegiatan</a>
            <a class="nav-link" href="<?= e($baseUrl); ?>/pages/keuangan.php">Transparansi</a>
            <a class="nav-donation" href="<?= e($baseUrl); ?>/pages/donasi.php"><span aria-hidden="true">♥</span> Donasi</a>
        </nav>
    </div>
</header>
