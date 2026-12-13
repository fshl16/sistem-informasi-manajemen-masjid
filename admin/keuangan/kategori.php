<?php
require_once '../../config/auth.php';
requireRole(['admin', 'bendahara']);

require_once '../../config/database.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$kategori = $pdo->query("
    SELECT * FROM kategori_infaq
    ORDER BY jenis, nama_kategori
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kategori Infaq</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>

<body>

    <h2>Pengelolaan Kategori Infaq</h2>
    <?php if (($_GET['pesan'] ?? '') === 'kategori_digunakan'): ?>
        <p style="color:red;">Kategori tidak bisa dihapus karena sudah digunakan transaksi.</p>
    <?php elseif (($_GET['pesan'] ?? '') === 'kategori_dihapus'): ?>
        <p style="color:green;">Kategori berhasil dihapus.</p>
    <?php endif; ?>
    <a href="index.php">Kembali ke Keuangan</a> |
    <a href="kategori_tambah.php">+ Tambah Kategori</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Jenis</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($kategori as $i => $k): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                <td><?= htmlspecialchars($k['jenis']) ?></td>
                <td><?= htmlspecialchars($k['keterangan'] ?? '-') ?></td>
                <td>
                    <a href="kategori_edit.php?id=<?= $k['id'] ?>">Edit</a>

                    <form action="kategori_hapus.php" method="POST" style="display:inline"
                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                        <input type="hidden" name="id" value="<?= $k['id'] ?>">

                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (empty($kategori)): ?>
            <tr>
                <td colspan="5">Belum ada kategori.</td>
            </tr>
        <?php endif; ?>

    </table>

</body>

</html>