<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/public_helpers.php';

$profil = $pdo->query("SELECT nama_masjid, telepon, email, alamat FROM profil_masjid ORDER BY id ASC LIMIT 1")->fetch();
$nama = $profil['nama_masjid'] ?? 'Masjid';
$qrisPath = __DIR__ . '/../assets/uploads/qris-masjid.png';
$qrisUrl = '../assets/uploads/qris-masjid.png';
$hasQris = is_file($qrisPath);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Infaq dan Sedekah - <?= e($nama); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20261214-glass-final">
</head>
<body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">BERBAGI KEBAIKAN</span>
            <h2>Infaq dan Sedekah</h2>
            <p>Dukungan jamaah membantu kegiatan ibadah, pendidikan, dan sosial masjid.</p>
        </div>

        <div class="donation-options">
            <section class="donation-option">
                <span class="eyebrow">PEMBAYARAN DIGITAL</span>
                <h3>Infaq melalui QRIS</h3>
                <?php if ($hasQris): ?>
                    <p>Pindai kode QRIS resmi masjid menggunakan aplikasi pembayaran pilihan Anda.</p>
                    <a href="<?= e($qrisUrl); ?>" target="_blank" rel="noopener">
                        <img class="qris-image" src="<?= e($qrisUrl); ?>" alt="Kode QRIS resmi <?= e($nama); ?>">
                    </a>
                    <p class="donation-note">Pastikan nama penerima sesuai dengan nama masjid sebelum menyelesaikan pembayaran.</p>
                <?php else: ?>
                    <div class="qris-placeholder">
                        <strong>QRIS belum tersedia</strong>
                        <p>Pengurus masjid perlu memasang gambar QRIS resmi terlebih dahulu.</p>
                    </div>
                <?php endif; ?>
            </section>

            <section class="donation-option">
                <span class="eyebrow">PEMBAYARAN LANGSUNG</span>
                <h3>Infaq secara tunai</h3>
                <p>Jamaah dapat menyerahkan infaq atau sedekah secara langsung kepada pengurus atau bendahara masjid.</p>
                <ol class="cash-steps">
                    <li>Datang ke masjid pada waktu kegiatan atau saat pengurus berada di lokasi.</li>
                    <li>Sampaikan bahwa Anda ingin memberikan infaq atau sedekah.</li>
                    <li>Serahkan dana kepada pengurus/bendahara dan mintalah bukti penerimaan jika diperlukan.</li>
                </ol>
                <p class="donation-note">Jangan menyerahkan uang kepada pihak yang tidak dikenal atau tidak ditunjuk oleh pengurus masjid.</p>
            </section>
        </div>

        <section class="public-info donation-contact">
            <h3>Informasi dan Kontak Pengurus</h3>
            <p>Jika membutuhkan konfirmasi pembayaran atau informasi lebih lanjut, silakan hubungi pengurus melalui kontak resmi berikut.</p>
            <p><strong>Nama masjid:</strong> <?= e($nama); ?></p>
            <p><strong>Alamat:</strong> <?= e($profil['alamat'] ?? '-'); ?></p>
            <p><strong>Telepon:</strong> <?= e($profil['telepon'] ?? '-'); ?></p>
            <p><strong>Email:</strong> <?= e($profil['email'] ?? '-'); ?></p>
            <p><a class="btn btn-primary" href="keuangan.php">Lihat Transparansi Keuangan</a></p>
        </section>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="../assets/js/script.js?v=20261214-3"></script>
</body>
</html>
