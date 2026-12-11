
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

requireRole(['admin', 'pengurus']);

$stmt = $pdo->query(
    "SELECT kegiatan.*, users.nama AS pembuat
     FROM kegiatan
     LEFT JOIN users ON kegiatan.created_by = users.id
     ORDER BY kegiatan.tanggal DESC"
);

$kegiatan = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kegiatan - SIMAS</title>
</head>
<body>

    <h1>Manajemen Kegiatan Masjid</h1>

    <p>
        Selamat datang,
        <?= htmlspecialchars($_SESSION['user']['nama']) ?>
    </p>

    <a href="tambah.php">+ Tambah Kegiatan</a>

    <hr>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Judul Kegiatan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Pembuat</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($kegiatan) > 0): ?>

            <?php foreach ($kegiatan as $i => $item): ?>

                <tr>
                    <td><?= $i + 1 ?></td>

                    <td>
                        <?= htmlspecialchars($item['judul']) ?>
                    </td>

                    <td><?= htmlspecialchars($item['tanggal']) ?></td>

                    <td><?= htmlspecialchars($item['waktu'] ?? '-') ?></td>

                    <td>
                        <?= htmlspecialchars($item['lokasi'] ?? '-') ?>
                    </td>

                    <td><?= htmlspecialchars($item['status']) ?></td>

                    <td>
                        <?= htmlspecialchars($item['pembuat'] ?? '-') ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">Belum ada kegiatan.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="../dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
