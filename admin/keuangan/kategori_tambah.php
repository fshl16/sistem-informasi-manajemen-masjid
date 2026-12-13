
<?php
require_once '../../config/auth.php';
requireRole(['admin', 'bendahara']);

require_once '../../config/database.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        exit('Permintaan tidak valid.');
    }

    $nama = trim($_POST['nama_kategori'] ?? '');
    $jenis = $_POST['jenis'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($nama === '' || !in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        $pesan = 'Nama dan jenis kategori wajib diisi.';
    } elseif (strlen($nama) > 100) {
        $pesan = 'Nama kategori maksimal 100 karakter.';
    } else {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM kategori_infaq WHERE nama_kategori = ? AND jenis = ?');
        $cek->execute([$nama, $jenis]);

        if ((int) $cek->fetchColumn() > 0) {
            $pesan = 'Kategori dengan nama dan jenis tersebut sudah ada.';
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO kategori_infaq (nama_kategori, jenis, keterangan)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$nama, $jenis, $keterangan]);

            header('Location: kategori.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h2>Tambah Kategori Infaq</h2>

<a href="kategori.php">Kembali</a>

<p style="color:red;">
    <?= htmlspecialchars($pesan) ?>
</p>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Nama Kategori</label><br>
    <input type="text" name="nama_kategori" required>
    <br><br>

    <label>Jenis</label><br>
    <select name="jenis" required>
        <option value="">-- Pilih Jenis --</option>
        <option value="pemasukan">Pemasukan</option>
        <option value="pengeluaran">Pengeluaran</option>
    </select>
    <br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan"></textarea>
    <br><br>

    <button type="submit">Simpan Kategori</button>

</form>

</body>
</html>
