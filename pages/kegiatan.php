<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/public_helpers.php';

$bulan = filter_input(INPUT_GET, 'bulan', FILTER_VALIDATE_INT);
$tahun = filter_input(INPUT_GET, 'tahun', FILTER_VALIDATE_INT);
$bulan = ($bulan && $bulan >= 1 && $bulan <= 12) ? $bulan : (int) date('n');
$tahun = ($tahun && $tahun >= 2000 && $tahun <= 2100) ? $tahun : (int) date('Y');
$awalBulan = new DateTimeImmutable(sprintf('%04d-%02d-01', $tahun, $bulan));
$jumlahHari = (int) $awalBulan->format('t');
$offsetAwal = (int) $awalBulan->format('N') - 1; // Senin sebagai hari pertama
$prev = $awalBulan->modify('-1 month');
$next = $awalBulan->modify('+1 month');
$selected = $_GET['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected) || substr($selected, 0, 7) !== $awalBulan->format('Y-m')) {
    $selected = $awalBulan->format('Y-m-01');
}

$stmt = $pdo->prepare("SELECT judul, deskripsi, tanggal, waktu, lokasi, gambar FROM kegiatan WHERE status='publikasi' AND tanggal >= ? AND tanggal <= ? ORDER BY tanggal ASC, waktu ASC");
$stmt->execute([$awalBulan->format('Y-m-01'), $awalBulan->format('Y-m-t')]);
$kegiatanBulan = $stmt->fetchAll();
$eventsByDate = [];
foreach ($kegiatanBulan as $event) $eventsByDate[$event['tanggal']][] = $event;
$kegiatanTerpilih = $eventsByDate[$selected] ?? [];
$namaBulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
$namaHari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kalender & Kegiatan Masjid - SIMAS</title><link rel="stylesheet" href="../assets/css/style.css?v=20261214-glass-final"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main class="section agenda-page"><div class="container">
    <div class="section-heading"><span class="eyebrow">KALENDER ISLAMI</span><h2>Kalender & Kegiatan Masjid</h2><p>Temukan jadwal kajian, pengajian, kegiatan sosial, dan agenda ibadah masjid.</p></div>
    <section class="calendar-layout" aria-label="Kalender kegiatan masjid">
        <div class="calendar-panel">
            <div class="calendar-top"><div><span class="calendar-kicker">AGENDA BULANAN</span><h3><?= e($namaBulan[$bulan] . ' ' . $tahun); ?></h3></div><div class="calendar-nav"><a href="?bulan=<?= $prev->format('n'); ?>&tahun=<?= $prev->format('Y'); ?>" aria-label="Bulan sebelumnya">‹</a><a href="?bulan=<?= $next->format('n'); ?>&tahun=<?= $next->format('Y'); ?>" aria-label="Bulan berikutnya">›</a></div></div>
            <div class="calendar-grid calendar-weekdays"><?php foreach ($namaHari as $hari): ?><span><?= e(substr($hari,0,3)); ?></span><?php endforeach; ?></div>
            <div class="calendar-grid calendar-days">
                <?php for ($i=0; $i<$offsetAwal; $i++): ?><span class="calendar-empty"></span><?php endfor; ?>
                <?php for ($hari=1; $hari<=$jumlahHari; $hari++): $tanggal = sprintf('%04d-%02d-%02d',$tahun,$bulan,$hari); $punyaEvent = !empty($eventsByDate[$tanggal]); $aktif = $tanggal === $selected; ?>
                    <a class="calendar-day<?= $punyaEvent ? ' has-event' : ''; ?><?= $aktif ? ' is-selected' : ''; ?><?= $tanggal === date('Y-m-d') ? ' is-today' : ''; ?>" href="?bulan=<?= $bulan; ?>&tahun=<?= $tahun; ?>&tanggal=<?= $tanggal; ?>"><span><?= $hari; ?></span><?php if ($punyaEvent): ?><i></i><?php endif; ?></a>
                <?php endfor; ?>
            </div>
            <div class="calendar-legend"><span><i></i> Ada kegiatan</span><span><b></b> Hari ini</span></div>
        </div>
        <aside class="calendar-detail"><span class="calendar-kicker">AGENDA TERPILIH</span><h3><?= e(date('d', strtotime($selected)) . ' ' . $namaBulan[(int)date('n', strtotime($selected))] . ' ' . date('Y', strtotime($selected))); ?></h3>
            <?php if ($kegiatanTerpilih): foreach ($kegiatanTerpilih as $item): ?><article class="calendar-event"><span class="event-time">◷ <?= e($item['waktu'] ? substr($item['waktu'],0,5) : 'Waktu belum ditentukan'); ?></span><h4><?= e($item['judul']); ?></h4><p><?= e($item['lokasi'] ?: 'Masjid'); ?></p><?php if (!empty($item['deskripsi'])): ?><p><?= nl2br(e($item['deskripsi'])); ?></p><?php endif; ?></article><?php endforeach; ?>
            <?php else: ?><div class="calendar-no-event"><span>☾</span><strong>Belum ada agenda</strong><p>Belum ada kegiatan yang dipublikasikan pada tanggal ini.</p></div><?php endif; ?>
        </aside>
    </section>
    <div class="section-heading agenda-list-heading"><span class="eyebrow">JADWAL TERPUBLIKASI</span><h2>Seluruh Kegiatan Bulan Ini</h2></div>
    <?php if ($kegiatanBulan): ?><div class="content-grid"><?php foreach ($kegiatanBulan as $item): ?><article class="info-card"><span class="card-icon">📖</span><h3><?= e($item['judul']); ?></h3><p><?= nl2br(e($item['deskripsi'] ?: 'Informasi kegiatan masjid.')); ?></p><p class="card-meta"><strong>Tanggal:</strong> <?= e(tanggalIndonesia($item['tanggal'])); ?></p><p class="card-meta"><strong>Waktu:</strong> <?= e($item['waktu'] ? substr($item['waktu'],0,5) : '-'); ?></p><p class="card-meta"><strong>Lokasi:</strong> <?= e($item['lokasi'] ?: '-'); ?></p></article><?php endforeach; ?></div><?php else: ?><p class="empty-state">Belum ada kegiatan yang dipublikasikan pada bulan ini.</p><?php endif; ?>
</div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js?v=20261214-3"></script></body></html>
