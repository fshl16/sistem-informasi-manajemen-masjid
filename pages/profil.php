<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/public_helpers.php';
$profil = $pdo->query("SELECT * FROM profil_masjid ORDER BY id ASC LIMIT 1")->fetch();
$nama = $profil['nama_masjid'] ?? 'Masjid';
$foto = 'https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1600&q=85';
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Profil Masjid - <?= e($nama); ?></title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main>
<section class="page-masthead" style="--masthead-image:url('https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=1800&q=85')"><div class="container"><span class="eyebrow">MENGENAL RUMAH ALLAH</span><h1>Profil Masjid</h1><p>Tempat bertumbuhnya iman, ilmu, dan kepedulian umat.</p></div></section>
<section class="section"><div class="container profile-layout"><div class="profile-photo"><img src="<?= e($foto); ?>" alt="Foto masjid"><span class="photo-caption">Rumah ibadah, pusat ilmu dan kebersamaan</span></div><div class="profile-copy"><span class="eyebrow">TENTANG KAMI</span><h2><?= e($nama); ?></h2><p><?= nl2br(e($profil['deskripsi'] ?? 'Informasi profil masjid belum tersedia.')); ?></p><div class="profile-details"><div><span class="detail-icon">⌖</span><p><small>Alamat</small><strong><?= e($profil['alamat'] ?? 'Belum diisi'); ?></strong></p></div><div><span class="detail-icon">☎</span><p><small>Telepon</small><strong><?= e($profil['telepon'] ?? '-'); ?></strong></p></div><div><span class="detail-icon">✉</span><p><small>Email</small><strong><?= e($profil['email'] ?? '-'); ?></strong></p></div></div></div></div></section>
<section class="section section-soft"><div class="container values-strip"><div><b>☪</b><h3>Pusat Ibadah</h3><p>Menumbuhkan kedekatan kepada Allah melalui ibadah.</p></div><div><b>✧</b><h3>Pusat Pendidikan</h3><p>Ruang belajar Al-Qur'an dan ilmu keislaman.</p></div><div><b>♡</b><h3>Pusat Kepedulian</h3><p>Menguatkan ukhuwah dan kepedulian sosial.</p></div></div></section>
</main><?php include __DIR__ . '/../includes/footer.php'; ?><script src="../assets/js/script.js"></script></body></html>