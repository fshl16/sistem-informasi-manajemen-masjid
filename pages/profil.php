<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/public_helpers.php';
$profil = $pdo->query("SELECT * FROM profil_masjid ORDER BY id ASC LIMIT 1")->fetch();
$nama = $profil['nama_masjid'] ?? 'Masjid';
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Profil Masjid - <?= e($nama); ?></title><link rel="stylesheet" href="../assets/css/style.css?v=20261214-glass-final"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main class="section"><div class="container"><div class="section-heading"><span class="eyebrow">PROFIL MASJID</span><h2><?= e($nama); ?></h2><p>Informasi identitas dan kontak masjid.</p></div>
<div class="public-info"><p><strong>Nama:</strong> <?= e($nama); ?></p><p><strong>Alamat:</strong> <?= e($profil['alamat'] ?? 'Belum diisi'); ?></p><p><strong>Deskripsi:</strong><br><?= nl2br(e($profil['deskripsi'] ?? 'Informasi profil belum tersedia.')); ?></p><p><strong>Telepon:</strong> <?= e($profil['telepon'] ?? '-'); ?></p><p><strong>Email:</strong> <?= e($profil['email'] ?? '-'); ?></p></div></div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js?v=20261214-3"></script></body></html>
