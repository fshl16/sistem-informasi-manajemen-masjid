
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

requireRole(['admin', 'pengurus']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) exit('ID jadwal tidak valid.');

$stmt = $pdo->prepare("SELECT * FROM jadwal_petugas WHERE id = ?");
$stmt->execute([$id]);
$jadwal = $stmt->fetch();

if (!$jadwal) {
    http_response_code(404);
    exit('Jadwal tidak ditemukan.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$petugas = $pdo->query("
    SELECT id, nama, jenis FROM petugas_masjid ORDER BY nama
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        exit('Token keamanan tidak valid.');
    }

    $petugasId = filter_input(INPUT_POST, 'petugas_id', FILTER_VALIDATE_INT);
    $tanggal = $_POST['tanggal'] ?? '';
    $waktu = $_POST['waktu'] ?? '';
    $agenda = $_POST['jenis_agenda'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (!$petugasId || $tanggal === '') {
        $error = 'Petugas dan tanggal wajib diisi.';
    } elseif (!in_array($agenda, ['imam', 'khatib', 'muadzin'], true)) {
        $error = 'Jenis agenda tidak valid.';
    } else {
        $cek = $pdo->prepare("
            SELECT COUNT(*)
            FROM petugas_masjid
            WHERE id = ?
            AND (
                jenis = ?
                OR (jenis = 'keduanya' AND ? IN ('imam','khatib'))
            )
        ");
        $cek->execute([$petugasId, $agenda, $agenda]);

        if ((int)$cek->fetchColumn() === 0) {
            $error = 'Petugas tidak sesuai dengan jenis agenda.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    UPDATE jadwal_petugas
                    SET petugas_id = ?, tanggal = ?, waktu = ?,
                        jenis_agenda = ?, keterangan = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $petugasId,
                    $tanggal,
                    $waktu !== '' ? $waktu : null,
                    $agenda,
                    $keterangan !== '' ? $keterangan : null,
                    $id
                ]);

                unset($_SESSION['csrf_token']);
                header('Location: index.php?pesan=berhasil_edit');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Gagal memperbarui jadwal.';
            }
        }
    }

    $jadwal['petugas_id'] = $petugasId;
    $jadwal['tanggal'] = $tanggal;
    $jadwal['waktu'] = $waktu;
    $jadwal['jenis_agenda'] = $agenda;
    $jadwal['keterangan'] = $keterangan;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Jadwal - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Edit Jadwal Petugas</h1>

<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Jenis Agenda</label><br>
    <select name="jenis_agenda" required>
        <?php foreach (['imam'=>'Imam','khatib'=>'Khotib','muadzin'=>'Muadzin'] as $v=>$label): ?>
            <option value="<?= $v ?>"
                <?= $jadwal['jenis_agenda'] === $v ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Nama Petugas</label><br>
    <select name="petugas_id" required>
        <?php foreach ($petugas as $p): ?>
            <option value="<?= (int)$p['id'] ?>"
                <?= (int)$jadwal['petugas_id'] === (int)$p['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nama']) ?>
                (<?= htmlspecialchars($p['jenis']) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal" required
           value="<?= htmlspecialchars($jadwal['tanggal']) ?>">
    <br><br>

    <label>Waktu</label><br>
    <input type="time" name="waktu"
           value="<?= htmlspecialchars(substr($jadwal['waktu'] ?? '', 0, 5)) ?>">
    <br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan" rows="4"><?= htmlspecialchars($jadwal['keterangan'] ?? '') ?></textarea>
    <br><br>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>

</body>
</html>
