<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/prayer_service.php';
ensurePrayerSchedule($pdo);
require_once __DIR__ . '/includes/public_helpers.php';

// Profil masjid
$profil = $pdo->query("SELECT * FROM profil_masjid ORDER BY id ASC LIMIT 1")->fetch();

// Jadwal salat terdekat (hari ini atau tanggal berikutnya)
$stmt = $pdo->prepare("SELECT * FROM jadwal_sholat WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 1");
$stmt->execute();
$jadwalSholat = $stmt->fetch();
if (!$jadwalSholat) {
    $jadwalSholat = $pdo->query("SELECT * FROM jadwal_sholat ORDER BY tanggal DESC LIMIT 1")->fetch();
}

// Kegiatan yang sudah dipublikasikan
$stmt = $pdo->prepare("SELECT judul, deskripsi, tanggal, waktu, lokasi, gambar FROM kegiatan WHERE status = 'publikasi' ORDER BY tanggal DESC LIMIT 6");
$stmt->execute();
$kegiatan = $stmt->fetchAll();

// Jadwal petugas yang akan datang
$stmt = $pdo->prepare("SELECT jp.tanggal, jp.waktu, jp.jenis_agenda, jp.keterangan, pm.nama AS nama_petugas FROM jadwal_petugas jp INNER JOIN petugas_masjid pm ON pm.id = jp.petugas_id WHERE jp.tanggal >= CURDATE() ORDER BY jp.tanggal ASC, jp.waktu ASC LIMIT 8");
$stmt->execute();
$jadwalPetugas = $stmt->fetchAll();

// Ringkasan keuangan publik: hanya transaksi yang sudah diverifikasi.
$ringkasanKeuangan = $pdo->query("SELECT jenis, COALESCE(SUM(jumlah), 0) AS total FROM transaksi_keuangan WHERE status = 'diverifikasi' GROUP BY jenis")->fetchAll();
$totalPemasukan = 0;
$totalPengeluaran = 0;
foreach ($ringkasanKeuangan as $item) {
    if ($item['jenis'] === 'pemasukan') {
        $totalPemasukan = (float) $item['total'];
    } elseif ($item['jenis'] === 'pengeluaran') {
        $totalPengeluaran = (float) $item['total'];
    }
}
$saldo = $totalPemasukan - $totalPengeluaran;

$namaMasjid = $profil['nama_masjid'] ?? 'Masjid';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($namaMasjid); ?> - Sistem Informasi Manajemen Masjid</title>
    <meta name="description" content="Portal informasi jadwal ibadah, kegiatan, petugas, dan transparansi keuangan masjid.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<main>
    <section class="hero" id="beranda">
        <div class="container hero-content">
            <div class="hero-text">
                <span class="eyebrow">SELAMAT DATANG DI PORTAL MASJID</span>
                <h1><?= e($namaMasjid); ?><br><span>Memakmurkan Masjid, Membangun Umat.</span></h1>
                <p>Temukan informasi jadwal ibadah, agenda kegiatan, petugas masjid, dan laporan keuangan yang telah diverifikasi.</p>
                <div class="hero-buttons">
                    <a href="#jadwal" class="btn btn-primary">Lihat Jadwal Salat</a>
                    <a href="#profil" class="btn btn-outline">Tentang Masjid</a>
                </div>
            </div>
            <div class="hero-card">
                <span class="moon-icon">☪</span>
                <p class="hero-card-label">Portal Informasi</p>
                <h2><?= e($namaMasjid); ?></h2>
                <p><?= e($profil['alamat'] ?? 'Pusat ibadah, pendidikan, dan kegiatan umat.'); ?></p>
            </div>
        </div>
    </section>

    <section class="section" id="profil">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">MENGENAL MASJID</span>
                <h2><?= e($namaMasjid); ?></h2>
                <p><?= nl2br(e($profil['deskripsi'] ?? 'Masjid menjadi pusat ibadah, pendidikan, kegiatan sosial, dan kebersamaan umat.')); ?></p>
                <p><a class="section-action" href="pages/profil.php">Lihat profil lengkap</a></p>
            </div>
            <div class="public-info">
                <p><strong>Alamat:</strong> <?= e($profil['alamat'] ?? 'Belum diisi pengelola'); ?></p>
                <p><strong>Telepon:</strong> <?= e($profil['telepon'] ?? '-'); ?></p>
                <p><strong>Email:</strong> <?= e($profil['email'] ?? '-'); ?></p>
            </div>
        </div>
    </section>

    <section class="section section-soft" id="jadwal">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">WAKTU IBADAH</span>
                <h2>Jadwal Salat</h2>
                <p><?= $jadwalSholat ? 'Jadwal tanggal ' . e(tanggalIndonesia($jadwalSholat['tanggal'])) : 'Jadwal salat belum tersedia. Silakan hubungi pengelola masjid.'; ?></p>
                <p><a class="section-action" href="pages/jadwal.php">Lihat jadwal lengkap dan petugas ibadah</a></p>
            </div>
            <?php if ($jadwalSholat): ?>
                <div class="prayer-grid">
                    <?php foreach (['Subuh' => 'subuh', 'Dzuhur' => 'dzuhur', 'Ashar' => 'ashar', 'Maghrib' => 'maghrib', 'Isya' => 'isya'] as $nama => $kolom): ?>
                        <div class="prayer-card"><span><?= e($nama); ?></span><strong><?= e(substr($jadwalSholat[$kolom], 0, 5)); ?></strong></div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-state">Belum ada data jadwal salat.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section" id="petugas">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">PETUGAS IBADAH</span>
                <h2>Jadwal Imam, Khatib, dan Muadzin</h2>
                <p>Jadwal petugas yang telah dimasukkan oleh pengurus masjid.</p>
                <p><a class="section-action" href="pages/jadwal.php">Lihat jadwal petugas ibadah</a></p>
            </div>
            <?php if ($jadwalPetugas): ?>
                <div class="table-wrap"><table class="public-table">
                    <thead><tr><th>Tanggal</th><th>Waktu</th><th>Agenda</th><th>Petugas</th><th>Keterangan</th></tr></thead>
                    <tbody>
                    <?php foreach ($jadwalPetugas as $item): ?>
                        <tr>
                            <td><?= e(tanggalIndonesia($item['tanggal'])); ?></td>
                            <td><?= e($item['waktu'] ? substr($item['waktu'], 0, 5) : '-'); ?></td>
                            <td><?= e(ucfirst($item['jenis_agenda'])); ?></td>
                            <td><?= e($item['nama_petugas']); ?></td>
                            <td><?= e($item['keterangan'] ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php else: ?>
                <p class="empty-state">Belum ada jadwal petugas yang akan datang.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section section-soft" id="kegiatan">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">AGENDA MASJID</span>
                <h2>Kegiatan Masjid</h2>
                <p>Informasi kegiatan yang telah dipublikasikan oleh pengurus.</p>
                <p><a class="section-action" href="pages/kegiatan.php">Lihat semua kegiatan</a></p>
            </div>
            <?php if ($kegiatan): ?>
                <div class="content-grid">
                    <?php foreach ($kegiatan as $item): ?>
                        <article class="info-card">
                            <span class="card-icon">📖</span>
                            <h3><?= e($item['judul']); ?></h3>
                            <p><?= nl2br(e($item['deskripsi'] ?: 'Informasi kegiatan masjid.')); ?></p>
                            <p class="card-meta"><strong>Tanggal:</strong> <?= e(tanggalIndonesia($item['tanggal'])); ?></p>
                            <p class="card-meta"><strong>Waktu:</strong> <?= e($item['waktu'] ? substr($item['waktu'], 0, 5) : '-'); ?></p>
                            <p class="card-meta"><strong>Lokasi:</strong> <?= e($item['lokasi'] ?: '-'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-state">Belum ada kegiatan yang dipublikasikan.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section" id="keuangan">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">TRANSPARANSI</span>
                <h2>Ringkasan Keuangan Masjid</h2>
                <p>Ringkasan berikut hanya menghitung transaksi yang sudah diverifikasi bendahara/admin. Rincian pribadi tidak ditampilkan kepada publik.</p>
                <p><a class="section-action" href="pages/keuangan.php">Lihat laporan keuangan lengkap</a></p>
            </div>
            <div class="finance-grid">
                <div class="finance-card"><span>Total Pemasukan Terverifikasi</span><strong><?= e(rupiah($totalPemasukan)); ?></strong></div>
                <div class="finance-card"><span>Total Pengeluaran Terverifikasi</span><strong><?= e(rupiah($totalPengeluaran)); ?></strong></div>
                <div class="finance-card"><span>Saldo Terverifikasi</span><strong><?= e(rupiah($saldo)); ?></strong></div>
            </div>
        </div>
    </section>

    <section class="section section-soft" id="donasi">
        <div class="container donation-banner">
            <div>
                <span class="eyebrow">BERBAGI KEBAIKAN</span>
                <h2>Infaq dan Sedekah</h2>
                <p>Untuk informasi penyaluran infaq dan sedekah, silakan menghubungi pengurus masjid secara langsung.</p>
                <p><a class="section-action" href="pages/donasi.php">Lihat informasi infaq dan sedekah</a></p>
                <?php if (!empty($profil['telepon'])): ?><p><strong>Kontak:</strong> <?= e($profil['telepon']); ?></p><?php endif; ?>
            </div>
            <a href="#keuangan" class="btn btn-primary">Lihat Transparansi</a>
        </div>
    </section>

    <section class="section" id="berita">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">INFORMASI</span>
                <h2>Berita dan Pengumuman</h2>
                <p>Untuk sementara, informasi terbaru masjid dapat dilihat melalui bagian kegiatan dan jadwal di halaman ini.</p>
                <p><a class="section-action" href="pages/kegiatan.php">Lihat informasi kegiatan dan pengumuman</a></p>
            </div>
            <div class="content-grid">
                <a class="info-card public-link-card" href="#kegiatan"><span class="card-icon">📅</span><h3>Agenda Kegiatan</h3><p>Lihat kegiatan masjid yang telah dipublikasikan.</p></a>
                <a class="info-card public-link-card" href="#petugas"><span class="card-icon">🕌</span><h3>Jadwal Petugas</h3><p>Lihat jadwal imam, khatib, dan muadzin.</p></a>
                <a class="info-card public-link-card" href="#keuangan"><span class="card-icon">📊</span><h3>Laporan Keuangan</h3><p>Lihat ringkasan keuangan yang telah diverifikasi.</p></a>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/script.js"></script>
</body>
</html>
