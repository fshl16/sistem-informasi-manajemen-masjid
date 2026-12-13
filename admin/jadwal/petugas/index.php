
<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../config/auth.php';

requireRole(['admin', 'pengurus']);

if (empty($_SESSION
['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $pdo->query("
    SELECT *
    FROM petugas_masjid
    ORDER BY nama ASC
");

$petugas = $stmt->fetchAll();

$pesan = $_GET['pesan'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas Masjid - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Data Petugas Masjid</h1>

<?php if ($pesan === 'berhasil_tambah'): ?>
    <p style="color:green;">Petugas berhasil ditambahkan.</p>
<?php elseif ($pesan === 'berhasil_edit'): ?>
    <p style="color:green;">Data petugas berhasil diperbarui.</p>
<?php elseif ($pesan === 'berhasil_hapus'): ?>
    <p style="color:green;">Petugas berhasil dihapus.</p>
<?php elseif ($pesan === 'petugas_memiliki_jadwal'): ?>
    <p style="color:red;">
        Petugas tidak dapat dihapus karena masih memiliki jadwal.
        Hapus atau pindahkan jadwalnya terlebih dahulu.
    </p>
<?php endif; ?>

<a href="tambah.php">+ Tambah Petugas</a>

<hr>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jenis Petugas</th>
            <th>No. Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    <?php if (count($petugas) > 0): ?>

        <?php foreach ($petugas as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>

                <td>
                    <?= htmlspecialchars($item['nama']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($item['jenis']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($item['nomor_telepon'] ?? '-') ?>
                </td>

                <td>
                    <?= htmlspecialchars($item['alamat'] ?? '-') ?>
                </td>

                <td>
                    <a href="edit.php?id=<?= (int) $item['id'] ?>">
                        Edit
                    </a>
                    |
                    <form action="hapus.php" method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Hapus data petugas ini?');">

                        <input type="hidden" name="id"
                               value="<?= (int) $item['id'] ?>">

                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="6">Belum ada data petugas.</td>
        </tr>

    <?php endif; ?>

    </tbody>
</table>

<br>

<a href="../index.php">Manajemen Jadwal</a>
<br><br>
<a href="../../dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
