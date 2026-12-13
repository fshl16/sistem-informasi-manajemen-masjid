<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireRole(['admin', 'bendahara']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM transaksi_keuangan
    WHERE id = ?
");
$stmt->execute([$id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    header('Location: index.php?pesan=transaksi_tidak_ditemukan');
    exit;
}
if ($transaksi['status'] === 'diverifikasi') {
    header('Location: index.php?pesan=transaksi_sudah_diverifikasi');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('Permintaan tidak valid.');
    }

    $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
    $jenis = $_POST['jenis'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        $error = 'Jenis transaksi tidak valid.';
    } elseif ($kategoriId <= 0) {
        $error = 'Kategori wajib dipilih.';
    } elseif (!is_numeric($jumlah) || (float) $jumlah <= 0) {
        $error = 'Jumlah harus lebih dari nol.';
    } elseif (
        !$tanggal || !DateTime::createFromFormat('Y-m-d', $tanggal) ||
        DateTime::createFromFormat('Y-m-d', $tanggal)->format('Y-m-d') !== $tanggal
    ) {
        $error = 'Tanggal tidak valid.';
    } else {

        $stmt = $pdo->prepare("
            SELECT id
            FROM kategori_infaq
            WHERE id = ? AND jenis = ?
        ");
        $stmt->execute([$kategoriId, $jenis]);

        if (!$stmt->fetch()) {
            $error = 'Kategori tidak sesuai dengan jenis transaksi.';
        } else {

            $stmt = $pdo->prepare("
                UPDATE transaksi_keuangan
                SET kategori_id = ?,
                    jenis = ?,
                    jumlah = ?,
                    tanggal = ?,
                    keterangan = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $kategoriId,
                $jenis,
                $jumlah,
                $tanggal,
                $keterangan,
                $id
            ]);

            header('Location: index.php?pesan=transaksi_diperbarui');
            exit;
        }
    }

    $transaksi['kategori_id'] = $kategoriId;
    $transaksi['jenis'] = $jenis;
    $transaksi['jumlah'] = $jumlah;
    $transaksi['tanggal'] = $tanggal;
    $transaksi['keterangan'] = $keterangan;
}

$stmt = $pdo->query("
    SELECT id, nama_kategori, jenis
    FROM kategori_infaq
    ORDER BY nama_kategori ASC
");
$kategori = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>

<body>

    <h1>Edit Transaksi Keuangan</h1>

    <a href="index.php">Kembali</a>

    <hr>

    <?php if ($error): ?>
        <p style="color:red;"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <p>
            <label>Jenis Transaksi</label><br>
            <select name="jenis" required>
                <option value="pemasukan" <?= $transaksi['jenis'] === 'pemasukan' ? 'selected' : '' ?>>
                    Pemasukan
                </option>
                <option value="pengeluaran" <?= $transaksi['jenis'] === 'pengeluaran' ? 'selected' : '' ?>>
                    Pengeluaran
                </option>
            </select>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($kategori as $item): ?>
                    <option value="<?= e($item['id']) ?>" <?= (string) $transaksi['kategori_id'] === (string) $item['id'] ? 'selected' : '' ?>>
                        <?= e($item['nama_kategori']) ?>
                        (<?= e(ucfirst($item['jenis'])) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Jumlah (Rp)</label><br>
            <input type="number" name="jumlah" min="1" step="1" value="<?= e($transaksi['jumlah']) ?>" required>
        </p>

        <p>
            <label>Tanggal</label><br>
            <input type="date" name="tanggal" value="<?= e($transaksi['tanggal']) ?>" required>
        </p>

        <p>
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4"><?= e($transaksi['keterangan']) ?></textarea>
        </p>

        <button type="submit">Simpan Perubahan</button>

    </form>

</body>

</html>