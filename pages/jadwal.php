<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/prayer_service.php';
ensurePrayerSchedule($pdo);
require_once __DIR__ . '/../includes/public_helpers.php';
$stmt = $pdo->prepare("SELECT * FROM jadwal_sholat WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 1"); $stmt->execute(); $jadwal = $stmt->fetch();
if (!$jadwal) $jadwal = $pdo->query("SELECT * FROM jadwal_sholat ORDER BY tanggal DESC LIMIT 1")->fetch();
$stmt = $pdo->prepare("SELECT jp.tanggal, jp.waktu, jp.jenis_agenda, jp.keterangan, pm.nama AS nama_petugas FROM jadwal_petugas jp INNER JOIN petugas_masjid pm ON pm.id = jp.petugas_id WHERE jp.tanggal >= CURDATE() ORDER BY jp.tanggal, jp.waktu LIMIT 30"); $stmt->execute(); $petugas = $stmt->fetchAll();
$prayers = [
 ['Subuh','subuh','Fajar menyingsing','https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?auto=format&fit=crop&w=900&q=80','☀'],
 ['Dzuhur','dzuhur','Terang di tengah hari','https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80','☼'],
 ['Ashar','ashar','Sore yang teduh','https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=900&q=80','◒'],
 ['Maghrib','maghrib','Senja menjelang malam','https://images.unsplash.com/photo-1500534314209-a25ccb2d2f2b?auto=format&fit=crop&w=900&q=80','☾'],
 ['Isya','isya','Malam yang tenang','https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=900&q=80','✦']
];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Jadwal Salat - SIMAS</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main><section class="page-masthead" style="--masthead-image:url('https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1800&q=85')"><div class="container"><span class="eyebrow">JAGA WAKTU, JAGA IBADAH</span><h1>Jadwal Salat</h1><p>Lima waktu, lima kesempatan untuk kembali mengingat-Nya.</p></div></section>
<section class="section"><div class="container"><div class="section-heading"><span class="eyebrow">WAKTU HARI INI</span><h2>Jadwal Ibadah</h2><p><?= $jadwal ? 'Jadwal tanggal ' . e(tanggalIndonesia($jadwal['tanggal'])) : 'Jadwal belum tersedia.'; ?></p></div>
<?php if ($jadwal): ?><div class="prayer-visual-grid"><?php foreach ($prayers as $i=>$p): ?><article class="prayer-visual" style="--prayer-image:url('<?= e($p[3]); ?>')"><div class="prayer-visual-overlay"></div><div class="prayer-visual-content"><span class="prayer-symbol"><?= $p[4]; ?></span><small><?= e($p[2]); ?></small><h3><?= e($p[0]); ?></h3><strong><?= e(substr($jadwal[$p[1]],0,5)); ?></strong></div></article><?php endforeach; ?></div><?php else: ?><p class="empty-state">Belum ada jadwal salat yang dimasukkan pengelola.</p><?php endif; ?></div></section>
<section class="section section-soft"><div class="container"><div class="section-heading"><span class="eyebrow">JAMAAH DAN PELAYANAN</span><h2>Jadwal Petugas Ibadah</h2><p>Informasi imam, khatib, dan muadzin yang bertugas.</p></div><?php if ($petugas): ?><div class="table-wrap"><table class="public-table"><thead><tr><th>Tanggal</th><th>Waktu</th><th>Agenda</th><th>Petugas</th><th>Keterangan</th></tr></thead><tbody><?php foreach ($petugas as $p): ?><tr><td><?= e(tanggalIndonesia($p['tanggal'])); ?></td><td><?= e($p['waktu'] ? substr($p['waktu'],0,5) : '-'); ?></td><td><?= e(ucfirst($p['jenis_agenda'])); ?></td><td><?= e($p['nama_petugas']); ?></td><td><?= e($p['keterangan'] ?: '-'); ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p class="empty-state">Belum ada jadwal petugas mendatang.</p><?php endif; ?></div></section></main>
<?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js"></script></body></html>