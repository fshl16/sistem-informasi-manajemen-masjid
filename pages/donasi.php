<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/public_helpers.php';
$profil = $pdo->query("SELECT nama_masjid, telepon, email, alamat FROM profil_masjid ORDER BY id ASC LIMIT 1")->fetch();
$nama = $profil['nama_masjid'] ?? 'Masjid';
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Infaq dan Sedekah - <?= e($nama); ?></title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main class="section"><div class="container"><div class="section-heading"><span class="eyebrow">BERBAGI KEBAIKAN</span><h2>Infaq dan Sedekah</h2><p>Dukungan jamaah membantu kegiatan ibadah, pendidikan, dan sosial masjid.</p></div><div class="public-info"><h3><?= e($nama); ?></h3><p>Untuk informasi tata cara infaq dan sedekah, silakan menghubungi pengurus masjid melalui kontak resmi berikut.</p><p><strong>Alamat:</strong> <?= e($profil['alamat'] ?? '-'); ?></p><p><strong>Telepon:</strong> <?= e($profil['telepon'] ?? '-'); ?></p><p><strong>Email:</strong> <?= e($profil['email'] ?? '-'); ?></p><p><strong>Catatan:</strong> Informasi rekening atau QRIS belum ditampilkan karena belum tersedia pada data sistem.</p><p><a class="btn btn-primary" href="keuangan.php">Lihat Transparansi Keuangan</a></p></div></div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js"></script></body></html>
