<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/public_helpers.php';
$stmt = $pdo->prepare("SELECT judul, deskripsi, tanggal, waktu, lokasi, gambar FROM kegiatan WHERE status='publikasi' ORDER BY tanggal DESC LIMIT 50");
$stmt->execute(); $kegiatan = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kegiatan Masjid - SIMAS</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main class="section"><div class="container"><div class="section-heading"><span class="eyebrow">AGENDA MASJID</span><h2>Kegiatan Masjid</h2><p>Hanya kegiatan dengan status publikasi yang ditampilkan.</p></div>
<?php if ($kegiatan): ?><div class="content-grid"><?php foreach ($kegiatan as $item): ?><article class="info-card"><span class="card-icon">📖</span><h3><?= e($item['judul']); ?></h3><p><?= nl2br(e($item['deskripsi'] ?: 'Informasi kegiatan masjid.')); ?></p><p class="card-meta"><strong>Tanggal:</strong> <?= e(tanggalIndonesia($item['tanggal'])); ?></p><p class="card-meta"><strong>Waktu:</strong> <?= e($item['waktu'] ? substr($item['waktu'],0,5) : '-'); ?></p><p class="card-meta"><strong>Lokasi:</strong> <?= e($item['lokasi'] ?: '-'); ?></p></article><?php endforeach; ?></div><?php else: ?><p class="empty-state">Belum ada kegiatan yang dipublikasikan.</p><?php endif; ?></div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js"></script></body></html>
