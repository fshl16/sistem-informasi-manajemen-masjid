
<?php
require_once '../../config/auth.php';
requireRole(['admin', 'bendahara']);

require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kategori.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    exit('Permintaan tidak valid.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: kategori.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM transaksi_keuangan
    WHERE kategori_id = ?
");
$stmt->execute([$id]);

if ($stmt->fetchColumn() > 0) {
    header('Location: kategori.php?pesan=kategori_digunakan');
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM kategori_infaq WHERE id = ?
");
$stmt->execute([$id]);

header('Location: kategori.php?pesan=kategori_dihapus');
exit;
