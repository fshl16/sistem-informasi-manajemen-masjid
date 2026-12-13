
<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (
    empty($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
) {
    die('Permintaan tidak valid. Silakan kembali dan coba lagi.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: index.php?pesan=transaksi_tidak_ditemukan');
    exit;
}

$stmt = $pdo->prepare("
    SELECT id, status
    FROM transaksi_keuangan
    WHERE id = ?
");
$stmt->execute([$id]);

$transaksi = $stmt->fetch();

if (!$transaksi) {
    header('Location: index.php?pesan=transaksi_tidak_ditemukan');
    exit;
}

if ($transaksi['status'] === 'diverifikasi') {
    header('Location: index.php?pesan=transaksi_sudah_diverifikasi');
    exit;
}

$stmt = $pdo->prepare("
    UPDATE transaksi_keuangan
    SET status = 'diverifikasi'
    WHERE id = ?
      AND status <> 'diverifikasi'
");

$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    header('Location: index.php?pesan=transaksi_terverifikasi');
} else {
    header('Location: index.php?pesan=transaksi_gagal_verifikasi');
}

exit;
