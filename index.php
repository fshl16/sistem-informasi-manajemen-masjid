<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAS - Sistem Informasi Manajemen Masjid</title>
    <meta name="description" content="Portal informasi dan manajemen masjid.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<main>
    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container hero-content">
            <div class="hero-text">
                <span class="eyebrow">SELAMAT DATANG DI PORTAL MASJID</span>

                <h1>
                    Memakmurkan Masjid,<br>
                    <span>Membangun Umat.</span>
                </h1>

                <p>
                    Pusat informasi kegiatan, jadwal ibadah,
                    serta pengelolaan infaq dan sedekah masjid
                    secara transparan dan modern.
                </p>

                <div class="hero-buttons">
                    <a href="#jadwal" class="btn btn-primary">Lihat Jadwal Salat</a>
                    <a href="#profil" class="btn btn-outline">Tentang Masjid</a>
                </div>
            </div>

            <div class="hero-card">
                <span class="moon-icon">☪</span>
                <p class="hero-card-label">Sistem Informasi</p>
                <h2>Masjid yang Makmur</h2>
                <p>Tempat ibadah, belajar, dan mempererat ukhuwah Islamiyah.</p>
            </div>
        </div>
    </section>

    <!-- PROFIL -->
    <section class="section" id="profil">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">MENGENAL MASJID</span>
                <h2>Pusat Ibadah dan Kegiatan Umat</h2>
                <p>
                    Masjid bukan hanya tempat melaksanakan ibadah,
                    tetapi juga pusat pendidikan, sosial, dan kebersamaan umat.
                </p>
            </div>
        </div>
    </section>

    <!-- JADWAL SALAT -->
    <section class="section section-soft" id="jadwal">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">WAKTU IBADAH</span>
                <h2>Jadwal Salat</h2>
                <p>Contoh jadwal salat. Nantinya dapat diperbarui secara dinamis.</p>
            </div>

            <div class="prayer-grid">
                <?php
                $jadwal = [
                    "Subuh" => "04:15",
                    "Zuhur" => "11:45",
                    "Asar" => "15:10",
                    "Magrib" => "17:45",
                    "Isya" => "18:55"
                ];

                foreach ($jadwal as $nama => $waktu) :
                ?>
                    <div class="prayer-card">
                        <span><?= htmlspecialchars($nama); ?></span>
                        <strong><?= htmlspecialchars($waktu); ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- KEGIATAN -->
    <section class="section" id="kegiatan">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">AGENDA MASJID</span>
                <h2>Kegiatan Masjid</h2>
                <p>Berbagai kegiatan untuk meningkatkan keimanan dan kebersamaan.</p>
            </div>

            <div class="content-grid">
                <article class="info-card">
                    <span class="card-icon">📖</span>
                    <h3>Kajian Rutin</h3>
                    <p>Kegiatan kajian keislaman bersama jamaah.</p>
                </article>

                <article class="info-card">
                    <span class="card-icon">🤝</span>
                    <h3>Santunan Sosial</h3>
                    <p>Program kepedulian kepada masyarakat yang membutuhkan.</p>
                </article>

                <article class="info-card">
                    <span class="card-icon">🌙</span>
                    <h3>Kegiatan Ramadan</h3>
                    <p>Informasi kegiatan ibadah dan program Ramadan.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- DONASI -->
    <section class="section section-soft" id="donasi">
        <div class="container donation-banner">
            <div>
                <span class="eyebrow">BERBAGI KEBAIKAN</span>
                <h2>Salurkan Infaq dan Sedekah</h2>
                <p>
                    Dukung kegiatan dan kemakmuran masjid melalui
                    program infaq dan sedekah.
                </p>
            </div>
            <a href="pages/donasi.php" class="btn btn-primary">Lihat Program</a>
        </div>
    </section>

    <!-- BERITA -->
    <section class="section" id="berita">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">INFORMASI TERBARU</span>
                <h2>Berita dan Informasi</h2>
                <p>Informasi kegiatan dan artikel keislaman untuk jamaah.</p>
            </div>

            <div class="content-grid">
                <article class="info-card">
                    <span class="card-icon">📰</span>
                    <h3>Informasi Masjid</h3>
                    <p>Berita dan pengumuman terbaru dari pengurus masjid.</p>
                </article>

                <article class="info-card">
                    <span class="card-icon">📚</span>
                    <h3>Artikel Keislaman</h3>
                    <p>Pengetahuan dan wawasan keislaman bagi jamaah.</p>
                </article>

                <article class="info-card">
                    <span class="card-icon">📢</span>
                    <h3>Pengumuman</h3>
                    <p>Informasi penting mengenai agenda dan kegiatan masjid.</p>
                </article>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/script.js"></script>
</body>
</html>