
<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireRole(['admin']);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $tanggal = $_POST['tanggal'] ?? '';
        $subuh = $_POST['subuh'] ?? '';
        $dzuhur = $_POST['dzuhur'] ?? '';
        $ashar = $_POST['ashar'] ?? '';
        $maghrib = $_POST['maghrib'] ?? '';
        $isya = $_POST['isya'] ?? '';

        if (
            !$tanggal || !$subuh || !$dzuhur ||
            !$ashar || !$maghrib || !$isya
        ) {
            $error = 'Semua kolom wajib diisi.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO jadwal_sholat
                    (tanggal, subuh, dzuhur, ashar, maghrib, isya)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $tanggal,
                    $subuh,
                    $dzuhur,
                    $ashar,
                    $maghrib,
                    $isya
                ]);

                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'Jadwal untuk tanggal tersebut sudah tersedia.';
                } else {
                    $error = 'Terjadi kesalahan saat menyimpan jadwal.';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jadwal Sholat</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h2>Tambah Jadwal Sholat</h2>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Tanggal</label><br>
    <input type="date" name="tanggal" required>
    <br><br>

    <label>Subuh</label><br>
    <input type="time" name="subuh" required>
    <br><br>

    <label>Dzuhur</label><br>
    <input type="time" name="dzuhur" required>
    <br><br>

    <label>Ashar</label><br>
    <input type="time" name="ashar" required>
    <br><br>

    <label>Maghrib</label><br>
    <input type="time" name="maghrib" required>
    <br><br>

    <label>Isya</label><br>
    <input type="time" name="isya" required>
    <br><br>

    <button type="submit">Simpan Jadwal</button>
    <a href="index.php">Kembali</a>
</form>

</body>
</html>
