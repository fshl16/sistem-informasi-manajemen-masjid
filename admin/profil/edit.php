
<?php
require_once '../../config/auth.php';
requireRole(['admin']);

require_once '../../config/database.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $pdo->query("SELECT * FROM profil_masjid LIMIT 1");
$profil = $stmt->fetch();

if (!$profil) {
    $pdo->exec("INSERT INTO profil_masjid (nama_masjid) VALUES ('Masjid')");
    $stmt = $pdo->query("SELECT * FROM profil_masjid LIMIT 1");
    $profil = $stmt->fetch();
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        exit('Permintaan tidak valid.');
    }

    $nama = trim($_POST['nama_masjid'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '') {
        $pesan = 'Nama masjid wajib diisi.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
    } else {

        $logo = $profil['logo'];

        if (!empty($_FILES['logo']['name'])) {

            $folder = '../../assets/uploads/';

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $file = $_FILES['logo'];

            $ukuranMaksimal = 2 * 1024 * 1024;

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $format = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $pesan = 'Upload logo gagal.';
            } elseif ($file['size'] > $ukuranMaksimal) {
                $pesan = 'Ukuran logo maksimal 2 MB.';
            } elseif (!isset($format[$mime])) {
                $pesan = 'Logo harus JPG, PNG, atau WEBP.';
            } else {

                $namaFile = 'logo_' . bin2hex(random_bytes(12)) . '.' . $format[$mime];

                if (move_uploaded_file($file['tmp_name'], $folder . $namaFile)) {
                    $logo = $namaFile;
                } else {
                    $pesan = 'Logo gagal disimpan.';
                }
            }
        }

        if ($pesan === '') {

            $stmt = $pdo->prepare("
                UPDATE profil_masjid
                SET nama_masjid = ?,
                    alamat = ?,
                    deskripsi = ?,
                    telepon = ?,
                    email = ?,
                    logo = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $nama,
                $alamat,
                $deskripsi,
                $telepon,
                $email,
                $logo,
                $profil['id']
            ]);

            header('Location: index.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Masjid - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Edit Profil Masjid</h1>

<a href="index.php">Kembali</a>

<?php if ($pesan !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Nama Masjid</label><br>
    <input type="text" name="nama_masjid"
           value="<?= htmlspecialchars($profil['nama_masjid']) ?>" required>
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat"><?= htmlspecialchars($profil['alamat'] ?? '') ?></textarea>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi" rows="5"><?= htmlspecialchars($profil['deskripsi'] ?? '') ?></textarea>
    <br><br>

    <label>Nomor Telepon</label><br>
    <input type="text" name="telepon"
           value="<?= htmlspecialchars($profil['telepon'] ?? '') ?>">
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email"
           value="<?= htmlspecialchars($profil['email'] ?? '') ?>">
    <br><br>

    <label>Logo Masjid (JPG, PNG, WEBP - Maksimal 2 MB)</label><br>

    <?php if (!empty($profil['logo'])): ?>
        <img src="../../assets/uploads/<?= htmlspecialchars($profil['logo']) ?>"
             width="100" alt="Logo saat ini">
        <br><br>
    <?php endif; ?>

    <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp">
    <br><br>

    <button type="submit">Simpan Perubahan</button>

</form>

</body>
</html>
