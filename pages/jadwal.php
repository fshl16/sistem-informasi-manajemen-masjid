<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/prayer_service.php';
ensurePrayerSchedule($pdo);
require_once __DIR__ . '/../includes/public_helpers.php';
$stmt = $pdo->prepare("SELECT * FROM jadwal_sholat WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 1");
$stmt->execute(); $jadwal = $stmt->fetch();
if (!$jadwal) $jadwal = $pdo->query("SELECT * FROM jadwal_sholat ORDER BY tanggal DESC LIMIT 1")->fetch();
$stmt = $pdo->prepare("SELECT jp.tanggal, jp.waktu, jp.jenis_agenda, jp.keterangan, pm.nama AS nama_petugas FROM jadwal_petugas jp INNER JOIN petugas_masjid pm ON pm.id = jp.petugas_id WHERE jp.tanggal >= CURDATE() ORDER BY jp.tanggal, jp.waktu LIMIT 30");
$stmt->execute(); $petugas = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Jadwal Ibadah - SIMAS</title><link rel="stylesheet" href="../assets/css/style.css?v=20261214-glass-final"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main><section class="section"><div class="container"><div class="section-heading"><span class="eyebrow">WAKTU IBADAH</span><h2>Jadwal Salat</h2><p><?= $jadwal ? 'Tanggal ' . e(tanggalIndonesia($jadwal['tanggal'])) : 'Jadwal belum tersedia.'; ?></p></div>
<?php if ($jadwal): ?><div class="prayer-grid"><?php foreach (['Subuh'=>'subuh','Dzuhur'=>'dzuhur','Ashar'=>'ashar','Maghrib'=>'maghrib','Isya'=>'isya'] as $label=>$field): ?><div class="prayer-card"><span><?= e($label); ?></span><strong><?= e(substr($jadwal[$field],0,5)); ?></strong></div><?php endforeach; ?></div><?php else: ?><p class="empty-state">Belum ada jadwal salat yang dimasukkan pengelola.</p><?php endif; ?></div></section>
<section class="section section-soft"><div class="container"><div class="section-heading"><span class="eyebrow">PETUGAS IBADAH</span><h2>Jadwal Imam, Khatib, dan Muadzin</h2></div><?php if ($petugas): ?><div class="table-wrap"><table class="public-table"><thead><tr><th>Tanggal</th><th>Waktu</th><th>Agenda</th><th>Petugas</th><th>Keterangan</th></tr></thead><tbody><?php foreach ($petugas as $p): ?><tr><td><?= e(tanggalIndonesia($p['tanggal'])); ?></td><td><?= e($p['waktu'] ? substr($p['waktu'],0,5) : '-'); ?></td><td><?= e(ucfirst($p['jenis_agenda'])); ?></td><td><?= e($p['nama_petugas']); ?></td><td><?= e($p['keterangan'] ?: '-'); ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p class="empty-state">Belum ada jadwal petugas mendatang.</p><?php endif; ?></div></section></main>
<?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js?v=20261214-3"></script></body></html>
