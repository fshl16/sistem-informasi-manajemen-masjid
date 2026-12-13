
<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../config/auth.php';

requireRole(['admin', 'pengurus']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    exit('Token keamanan tidak valid.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit('ID petugas tidak valid.');
}

try {
    $stmt = $pdo->prepare("DELETE FROM petugas_masjid WHERE id = ?");
    $stmt->execute([$id]);

    unset($_SESSION['csrf_token']);
    header('Location: index.php?pesan=berhasil_hapus');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

   
    header('Location: index.php?pesan=petugas_memiliki_jadwal');
    exit;
}
