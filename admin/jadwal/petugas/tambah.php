
<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../config/auth.php';

requireRole(['admin', 'pengurus']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$nama = '';
$jenis = '';
$nomor_telepon = '';
$alamat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        exit('Token keamanan tidak valid.');
    }

    $nama = trim($_POST['nama'] ?? '');
    $jenis = $_POST['jenis'] ?? '';
    $nomor_telepon = trim($_POST['nomor_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    $jenis_valid = ['imam', 'khatib', 'muadzin', 'keduanya'];

    if ($nama === '') {
        $error = 'Nama petugas wajib diisi.';
    } elseif (!in_array($jenis, $jenis_valid, true)) {
        $error = 'Jenis petugas tidak valid.';
    } elseif (strlen($nama) > 100) {
        $error = 'Nama maksimal 100 karakter.';
    } elseif (strlen($nomor_telepon) > 20) {
        $error = 'Nomor telepon maksimal 20 karakter.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO petugas_masjid
                    (nama, jenis, nomor_telepon, alamat)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $nama,
                $jenis,
                $nomor_telepon !== '' ? $nomor_telepon : null,
                $alamat !== '' ? $alamat : null
            ]);

            unset($_SESSION['csrf_token']);

            header('Location: index.php?pesan=berhasil_tambah');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Gagal menyimpan data petugas.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Petugas - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Tambah Petugas Masjid</h1>

<?php if ($error !== ''): ?>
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

    <label>Nama Petugas</label><br>
    <input
        type="text"
        name="nama"
        maxlength="100"
        required
        value="<?= htmlspecialchars($nama) ?>"
    >
    <br><br>

    <label>Jenis Petugas</label><br>
    <select name="jenis" required>
        <option value="">-- Pilih Jenis --</option>

        <option value="imam" <?= $jenis === 'imam' ? 'selected' : '' ?>>
            Imam
        </option>

        <option value="khatib" <?= $jenis === 'khatib' ? 'selected' : '' ?>>
            Khotib
        </option>

        <option value="muadzin" <?= $jenis === 'muadzin' ? 'selected' : '' ?>>
            Muadzin
        </option>

        <option value="keduanya" <?= $jenis === 'keduanya' ? 'selected' : '' ?>>
            Imam dan Khotib
        </option>
    </select>
    <br><br>

    <label>Nomor Telepon</label><br>
    <input
        type="text"
        name="nomor_telepon"
        maxlength="20"
        value="<?= htmlspecialchars($nomor_telepon) ?>"
    >
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" rows="4"><?= htmlspecialchars($alamat) ?></textarea>
    <br><br>

    <button type="submit">Simpan Petugas</button>
    <a href="index.php">Batal</a>

</form>

</body>
</html>
