<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/public_helpers.php';
$rows = $pdo->query("SELECT jenis, COALESCE(SUM(jumlah),0) AS total FROM transaksi_keuangan WHERE status='diverifikasi' GROUP BY jenis")->fetchAll();
$masuk = 0; $keluar = 0;
foreach ($rows as $row) { if ($row['jenis'] === 'pemasukan') $masuk = (float)$row['total']; if ($row['jenis'] === 'pengeluaran') $keluar = (float)$row['total']; }
$saldo = $masuk - $keluar;
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Transparansi Keuangan - SIMAS</title><link rel="stylesheet" href="../assets/css/style.css?v=20261214-glass-final"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main class="section"><div class="container"><div class="section-heading"><span class="eyebrow">TRANSPARANSI</span><h2>Ringkasan Keuangan Masjid</h2><p>Data berikut hanya menghitung transaksi yang telah diverifikasi. Nama donatur, bukti transaksi, dan rincian pribadi tidak ditampilkan.</p></div><div class="finance-grid"><div class="finance-card"><span>Total Pemasukan Terverifikasi</span><strong><?= e(rupiah($masuk)); ?></strong></div><div class="finance-card"><span>Total Pengeluaran Terverifikasi</span><strong><?= e(rupiah($keluar)); ?></strong></div><div class="finance-card"><span>Saldo Terverifikasi</span><strong><?= e(rupiah($saldo)); ?></strong></div></div></div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js?v=20261214-3"></script></body></html>
