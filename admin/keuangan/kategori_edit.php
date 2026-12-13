
<?php
require_once '../../config/auth.php';
requireRole(['admin', 'bendahara']);

require_once '../../config/database.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: kategori.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM kategori_infaq WHERE id = ?");
$stmt->execute([$id]);
$kategori = $stmt->fetch();

if (!$kategori) {
    header('Location: kategori.php');
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        exit('Permintaan tidak valid.');
    }

    $nama = trim($_POST['nama_kategori'] ?? '');
    $jenis = $_POST['jenis'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (
        $nama === '' ||
        !in_array($jenis, ['pemasukan', 'pengeluaran'], true)
    ) {
        $pesan = 'Nama dan jenis kategori wajib diisi.';
    } elseif (strlen($nama) > 100) {
        $pesan = 'Nama kategori maksimal 100 karakter.';
    } else {
        $cekDuplikat = $pdo->prepare('SELECT COUNT(*) FROM kategori_infaq WHERE nama_kategori = ? AND jenis = ? AND id <> ?');
        $cekDuplikat->execute([$nama, $jenis, $id]);

        if ((int) $cekDuplikat->fetchColumn() > 0) {
            $pesan = 'Kategori dengan nama dan jenis tersebut sudah ada.';
        } else {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM transaksi_keuangan WHERE kategori_id = ?');
            $stmt->execute([$id]);
            $jumlahTransaksi = (int) $stmt->fetchColumn();

            if ($jumlahTransaksi > 0 && $jenis !== $kategori['jenis']) {
                $pesan = 'Jenis kategori tidak bisa diubah karena sudah digunakan transaksi.';
            } else {
                $stmt = $pdo->prepare("
                    UPDATE kategori_infaq
                    SET nama_kategori = ?, jenis = ?, keterangan = ?
                    WHERE id = ?
                ");
                $stmt->execute([$nama, $jenis, $keterangan, $id]);

                header('Location: kategori.php');
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h2>Edit Kategori Infaq</h2>

<a href="kategori.php">Kembali</a>

<?php if ($pesan !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Nama Kategori</label><br>
    <input
        type="text"
        name="nama_kategori"
        value="<?= htmlspecialchars($kategori['nama_kategori'], ENT_QUOTES, 'UTF-8') ?>"
        required
    >

    <br><br>

    <label>Jenis</label><br>
    <select name="jenis" required>
        <option value="pemasukan"
            <?= $kategori['jenis'] === 'pemasukan' ? 'selected' : '' ?>>
            Pemasukan
        </option>

        <option value="pengeluaran"
            <?= $kategori['jenis'] === 'pengeluaran' ? 'selected' : '' ?>>
            Pengeluaran
        </option>
    </select>

    <br><br>

    <label>Keterangan</label><br>
    <textarea name="keterangan"><?= htmlspecialchars($kategori['keterangan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

    <br><br>

    <button type="submit">Simpan Perubahan</button>

</form>

</body>
</html>
