
<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireRole(['admin', 'bendahara']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

$stmt = $pdo->query("
    SELECT id, nama_kategori, jenis
    FROM kategori_infaq
    ORDER BY nama_kategori ASC
");

$kategori = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('Permintaan tidak valid. Silakan muat ulang halaman.');
    }

    $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
    $jenis = $_POST['jenis'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        $error = 'Jenis transaksi tidak valid.';
    } elseif ($kategoriId <= 0) {
        $error = 'Silakan pilih kategori.';
    } elseif (!is_numeric($jumlah) || (float) $jumlah <= 0) {
        $error = 'Jumlah transaksi harus lebih dari nol.';
    } elseif (!$tanggal) {
        $error = 'Tanggal transaksi wajib diisi.';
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
                INSERT INTO transaksi_keuangan
                (kategori_id, user_id, jenis, jumlah, tanggal, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $kategoriId,
                $_SESSION['user']['id'],
                $jenis,
                $jumlah,
                $tanggal,
                $keterangan
            ]);

            header('Location: index.php?pesan=transaksi_berhasil');
            exit;
        }
    }
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

    <h1>Tambah Transaksi Keuangan</h1>

    <a href="index.php">Kembali ke Daftar Keuangan</a>

    <hr>

    <?php if ($error): ?>
        <p style="color: red;">
            <?= e($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($_SESSION['csrf_token']) ?>"
        >

        <p>
            <label>Jenis Transaksi</label><br>

            <select name="jenis" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="pemasukan"
                    <?= ($_POST['jenis'] ?? '') === 'pemasukan' ? 'selected' : '' ?>>
                    Pemasukan
                </option>
                <option value="pengeluaran"
                    <?= ($_POST['jenis'] ?? '') === 'pengeluaran' ? 'selected' : '' ?>>
                    Pengeluaran
                </option>
            </select>
        </p>

        <p>
            <label>Kategori</label><br>

            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($kategori as $item): ?>
                    <option
                        value="<?= e($item['id']) ?>"
                        data-jenis="<?= e($item['jenis']) ?>"
                        <?= (string) ($_POST['kategori_id'] ?? '') === (string) $item['id'] ? 'selected' : '' ?>
                    >
                        <?= e($item['nama_kategori']) ?>
                        (<?= e(ucfirst($item['jenis'])) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Jumlah (Rp)</label><br>
            <input
                type="number"
                name="jumlah"
                min="1"
                step="1"
                value="<?= e($_POST['jumlah'] ?? '') ?>"
                required
            >
        </p>

        <p>
            <label>Tanggal Transaksi</label><br>
            <input
                type="date"
                name="tanggal"
                value="<?= e($_POST['tanggal'] ?? date('Y-m-d')) ?>"
                required
            >
        </p>

        <p>
            <label>Keterangan</label><br>
            <textarea
                name="keterangan"
                rows="4"
                cols="40"
            ><?= e($_POST['keterangan'] ?? '') ?></textarea>
        </p>

        <button type="submit">Simpan Transaksi</button>
        <a href="index.php">Batal</a>

    </form>

</body>
</html>
