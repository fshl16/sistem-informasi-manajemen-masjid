
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

requireRole(['admin', 'pengurus']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$petugas = $pdo->query("
    SELECT id, nama, jenis
    FROM petugas_masjid
    ORDER BY nama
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

    $agendaValid = ['imam', 'khatib', 'muadzin'];

    if (!$petugasId || $tanggal === '') {
        $error = 'Petugas dan tanggal wajib diisi.';
    } elseif (!in_array($agenda, $agendaValid, true)) {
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
                    INSERT INTO jadwal_petugas
                        (petugas_id, tanggal, waktu, jenis_agenda, keterangan)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $petugasId,
                    $tanggal,
                    $waktu !== '' ? $waktu : null,
                    $agenda,
                    $keterangan !== '' ? $keterangan : null
                ]);

                unset($_SESSION['csrf_token']);
                header('Location: index.php?pesan=berhasil_tambah');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Gagal menyimpan jadwal.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Jadwal - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Tambah Jadwal Petugas</h1>

<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (!$petugas): ?>
    <p>Belum ada petugas. Tambahkan data petugas terlebih dahulu.</p>
    <a href="petugas/tambah.php">Tambah Petugas</a>
<?php else: ?>

<form method="POST">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Jenis Agenda</label><br>
    <select name="jenis_agenda" required>
        <option value="">-- Pilih Agenda --</option>
        <option value="imam">Imam</option>
        <option value="khatib">Khotib</option>
        <option value="muadzin">Muadzin</option>
    </select>
    <br><br>

    <label>Nama Petugas</label><br>
    <select name="petugas_id" required>
        <option value="">-- Pilih Petugas --</option>
        <?php foreach ($petugas as $p): ?>
            <option value="<?= (int)$p['id'] ?>">
                <?= htmlspecialchars($p['nama']) ?>
                (<?= htmlspecialchars($p['jenis']) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal" required>
    <br><br>

    <label>Waktu</label><br>
    <input type="time" name="waktu">
    <br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan" rows="4"></textarea>
    <br><br>

    <button type="submit">Simpan Jadwal</button>
    <a href="index.php">Batal</a>
</form>
<?php endif; ?>

</body>
</html>
