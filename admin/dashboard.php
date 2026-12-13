<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
$user = $_SESSION['user'];
$role = $user['role'];
function dashboardCount(PDO $pdo, string $sql): int {
    try { return (int) $pdo->query($sql)->fetchColumn(); }
    catch (Throwable $e) { return 0; }
}
$totalKegiatan = dashboardCount($pdo, "SELECT COUNT(*) FROM kegiatan");
$totalPetugas = dashboardCount($pdo, "SELECT COUNT(*) FROM petugas_masjid");
$totalTransaksi = dashboardCount($pdo, "SELECT COUNT(*) FROM transaksi_keuangan");
$menu = [];
if ($role === 'admin') {
    $menu[] = ['🏛️','Profil Masjid','Kelola identitas dan informasi masjid.','profil/index.php'];
    $menu[] = ['🕰️','Jadwal Salat','Atur dan perbarui jadwal salat.','jadwal-sholat/index.php'];
}
if (in_array($role, ['admin','pengurus'], true)) {
    $menu[] = ['📅','Kegiatan Masjid','Kelola agenda dan publikasi kegiatan.','kegiatan/index.php'];
    $menu[] = ['🧑‍🤝‍🧑','Data Petugas','Kelola imam, khatib, dan muadzin.','jadwal/petugas/index.php'];
    $menu[] = ['🗓️','Jadwal Petugas','Atur penugasan petugas masjid.','jadwal/index.php'];
}
if (in_array($role, ['admin','bendahara'], true)) {
    $menu[] = ['💰','Keuangan Masjid','Catat pemasukan dan pengeluaran.','keuangan/index.php'];
    $menu[] = ['📊','Laporan Keuangan','Lihat dan ekspor laporan keuangan.','keuangan/laporan.php'];
    $menu[] = ['🏷️','Kategori Infaq','Atur kategori transaksi infaq.','keuangan/kategori.php'];
}
$roleLabel = ['admin'=>'Administrator','bendahara'=>'Bendahara','pengurus'=>'Pengurus'][$role] ?? ucfirst($role);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard SIMAS</title>
<link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>
<header class="admin-topbar">
    <a class="admin-brand" href="dashboard.php"><span class="admin-brand-mark">☪</span><span>SIMAS <small style="display:block;font-size:10px;color:#718078;font-weight:500">Sistem Informasi Manajemen Masjid</small></span></a>
    <div class="admin-user">Masuk sebagai <strong><?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?></strong> · <?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?> <a class="admin-logout" href="auth/logout.php">Keluar ↗</a></div>
</header>
<main>
    <section class="admin-hero"><div><span class="admin-hero-kicker">PUSAT KENDALI SIMAS</span><h1>Dashboard Pengelola</h1><p>Assalamu’alaikum, <strong><?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?></strong>. Kelola informasi dan pelayanan masjid dengan lebih mudah.</p></div><span class="admin-hero-mark">☪</span></section>
    <section class="admin-grid" aria-label="Ringkasan data">
        <article class="admin-stat"><span>Total Kegiatan</span><strong><?= number_format($totalKegiatan, 0, ',', '.') ?></strong></article>
        <article class="admin-stat"><span>Total Petugas Masjid</span><strong><?= number_format($totalPetugas, 0, ',', '.') ?></strong></article>
        <?php if (in_array($role, ['admin','bendahara'], true)): ?>
        <article class="admin-stat"><span>Total Transaksi Tercatat</span><strong><?= number_format($totalTransaksi, 0, ',', '.') ?></strong></article>
        <?php else: ?>
        <article class="admin-stat"><span>Akses Akun</span><strong style="font-size:20px"><?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?></strong></article>
        <?php endif; ?>
    </section>
    <h2 class="admin-section-title">Menu Pengelolaan</h2>
    <section class="admin-menu-grid">
        <?php foreach ($menu as $item): ?>
        <a class="admin-menu-card" href="<?= htmlspecialchars($item[3], ENT_QUOTES, 'UTF-8') ?>">
            <span class="admin-menu-icon"><?= $item[0] ?></span><span><strong><?= htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($item[2], ENT_QUOTES, 'UTF-8') ?></small></span>
        </a>
        <?php endforeach; ?>
    </section>
    <a class="admin-back" href="../index.php">← Lihat halaman publik</a>
</main>
</body>
</html>
