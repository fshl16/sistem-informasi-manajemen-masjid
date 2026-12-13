
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

requireRole(['admin', 'pengurus']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }

    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $waktu = $_POST['waktu'] ?? '';
    $lokasi = trim($_POST['lokasi'] ?? '');
    $status = $_POST['status'] ?? 'draft';

    if ($judul === '' || $tanggal === '') {
        $error = 'Judul dan tanggal wajib diisi.';
    } elseif (
        !DateTime::createFromFormat('Y-m-d', $tanggal) ||
        DateTime::createFromFormat('Y-m-d', $tanggal)->format('Y-m-d') !== $tanggal
    ) {
        $error = 'Format tanggal tidak valid.';
    } elseif (!in_array($status, ['draft', 'publikasi'], true)) {
        $error = 'Status kegiatan tidak valid.';
    } else {

        try {
            $sql = "INSERT INTO kegiatan
                    (judul, deskripsi, tanggal, waktu,
                     lokasi, status, created_by)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $judul,
                $deskripsi,
                $tanggal,
                $waktu !== '' ? $waktu : null,
                $lokasi,
                $status,
                $_SESSION['user']['id']
            ]);

            unset($_SESSION['csrf_token']);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Gagal menyimpan kegiatan.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kegiatan - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

    <h1>Tambah Kegiatan Masjid</h1>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Judul Kegiatan</label><br>
        <input type="text" name="judul"
               maxlength="150" required><br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="5"></textarea><br><br>

        <label>Tanggal Kegiatan</label><br>
        <input type="date" name="tanggal" required><br><br>

        <label>Waktu Kegiatan</label><br>
        <input type="time" name="waktu"><br><br>

        <label>Lokasi</label><br>
        <input type="text" name="lokasi"
               maxlength="150"><br><br>

        <label>Status Publikasi</label><br>
        <select name="status">
            <option value="draft">Draft</option>
            <option value="publikasi">Publikasikan</option>
        </select><br><br>

        <button type="submit">Simpan Kegiatan</button>

    </form>

    <br>

    <a href="index.php">Kembali</a>

</body>
</html>
