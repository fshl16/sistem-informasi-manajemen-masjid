
<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../config/auth.php';

requireRole(['admin', 'pengurus']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) exit('ID petugas tidak valid.');

$stmt = $pdo->prepare("SELECT * FROM petugas_masjid WHERE id = ?");
$stmt->execute([$id]);
$petugas = $stmt->fetch();

if (!$petugas) {
    http_response_code(404);
    exit('Petugas tidak ditemukan.');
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

    $nama = trim($_POST['nama'] ?? '');
    $jenis = $_POST['jenis'] ?? '';
    $telepon = trim($_POST['nomor_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    $jenisValid = ['imam', 'khatib', 'muadzin', 'keduanya'];

    if ($nama === '' || strlen($nama) > 100) {
        $error = 'Nama wajib diisi dan maksimal 100 karakter.';
    } elseif (!in_array($jenis, $jenisValid, true)) {
        $error = 'Jenis petugas tidak valid.';
    } elseif (strlen($telepon) > 20) {
        $error = 'Nomor telepon maksimal 20 karakter.';
    } else {
        try {
           
            $cek = $pdo->prepare("
                SELECT COUNT(*) FROM jadwal_petugas
                WHERE petugas_id = ?
                AND (
                    jenis_agenda = 'muadzin' AND ? NOT IN ('muadzin')
                    OR jenis_agenda IN ('imam','khatib')
                       AND ? NOT IN ('keduanya', jenis_agenda)
                )
            ");
            $cek->execute([$id, $jenis, $jenis]);

            if ((int)$cek->fetchColumn() > 0) {
                $error = 'Jenis petugas tidak cocok dengan jadwal yang sudah dimiliki. Periksa atau ubah jadwalnya terlebih dahulu.';
            } else {
                $stmt = $pdo->prepare("
                    UPDATE petugas_masjid
                    SET nama = ?, jenis = ?, nomor_telepon = ?, alamat = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $nama,
                    $jenis,
                    $telepon !== '' ? $telepon : null,
                    $alamat !== '' ? $alamat : null,
                    $id
                ]);

                unset($_SESSION['csrf_token']);
                header('Location: index.php?pesan=berhasil_edit');
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Gagal memperbarui data petugas.';
        }
    }

    $petugas['nama'] = $nama;
    $petugas['jenis'] = $jenis;
    $petugas['nomor_telepon'] = $telepon;
    $petugas['alamat'] = $alamat;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Petugas - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>
<h1>Edit Petugas Masjid</h1>

<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Nama Petugas</label><br>
    <input name="nama" maxlength="100" required
           value="<?= htmlspecialchars($petugas['nama']) ?>">
    <br><br>

    <label>Jenis Petugas</label><br>
    <select name="jenis" required>
        <?php
        $jenisList = [
            'imam' => 'Imam',
            'khatib' => 'Khotib',
            'muadzin' => 'Muadzin',
            'keduanya' => 'Imam dan Khotib'
        ];
        foreach ($jenisList as $value => $label):
        ?>
            <option value="<?= $value ?>"
                <?= $petugas['jenis'] === $value ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Nomor Telepon</label><br>
    <input name="nomor_telepon" maxlength="20"
           value="<?= htmlspecialchars($petugas['nomor_telepon'] ?? '') ?>">
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" rows="4"><?= htmlspecialchars($petugas['alamat'] ?? '') ?></textarea>
    <br><br>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>
</body>
</html>
