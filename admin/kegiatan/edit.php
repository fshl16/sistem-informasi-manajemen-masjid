
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

requireRole(['admin', 'pengurus']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit('ID kegiatan tidak valid.');
}

$stmt = $pdo->prepare("SELECT * FROM kegiatan WHERE id = ?");
$stmt->execute([$id]);
$kegiatan = $stmt->fetch();

if (!$kegiatan) {
    http_response_code(404);
    exit('Kegiatan tidak ditemukan.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        exit('Token keamanan tidak valid.');
    }

    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $waktu = $_POST['waktu'] ?? '';
    $lokasi = trim($_POST['lokasi'] ?? '');
    $status = $_POST['status'] ?? 'draft';

    if ($judul === '' || $tanggal === '') {
        $error = 'Judul dan tanggal wajib diisi.';
    } elseif (!in_array($status, ['draft', 'publikasi'], true)) {
        $error = 'Status kegiatan tidak valid.';
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE kegiatan
                SET judul = ?,
                    deskripsi = ?,
                    tanggal = ?,
                    waktu = ?,
                    lokasi = ?,
                    status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $judul,
                $deskripsi !== '' ? $deskripsi : null,
                $tanggal,
                $waktu !== '' ? $waktu : null,
                $lokasi !== '' ? $lokasi : null,
                $status,
                $id
            ]);

            unset($_SESSION['csrf_token']);

            header('Location: index.php?pesan=berhasil_edit');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Gagal memperbarui kegiatan.';
        }
    }

    $kegiatan['judul'] = $judul;
    $kegiatan['deskripsi'] = $deskripsi;
    $kegiatan['tanggal'] = $tanggal;
    $kegiatan['waktu'] = $waktu;
    $kegiatan['lokasi'] = $lokasi;
    $kegiatan['status'] = $status;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

    <h2>Edit Kegiatan</h2>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
        >

        <label>Judul Kegiatan</label><br>
        <input
            type="text"
            name="judul"
            maxlength="150"
            required
            value="<?= htmlspecialchars($kegiatan['judul']) ?>"
        >
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="5"><?= htmlspecialchars($kegiatan['deskripsi'] ?? '') ?></textarea>
        <br><br>

        <label>Tanggal</label><br>
        <input
            type="date"
            name="tanggal"
            required
            value="<?= htmlspecialchars($kegiatan['tanggal']) ?>"
        >
        <br><br>

        <label>Waktu</label><br>
        <input
            type="time"
            name="waktu"
            value="<?= htmlspecialchars(substr($kegiatan['waktu'] ?? '', 0, 5)) ?>"
        >
        <br><br>

        <label>Lokasi</label><br>
        <input
            type="text"
            name="lokasi"
            maxlength="150"
            value="<?= htmlspecialchars($kegiatan['lokasi'] ?? '') ?>"
        >
        <br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="draft"
                <?= $kegiatan['status'] === 'draft' ? 'selected' : '' ?>>
                Draft
            </option>

            <option value="publikasi"
                <?= $kegiatan['status'] === 'publikasi' ? 'selected' : '' ?>>
                Publikasi
            </option>
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Batal</a>

    </form>

</body>
</html>
