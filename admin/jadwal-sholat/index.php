
<?php
require_once '../../config/auth.php';
require_once '../../config/database.php';

requireRole(['admin']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $pdo->query("
    SELECT * FROM jadwal_sholat
    ORDER BY tanggal DESC
");

$jadwal = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Sholat - SIMAS</title>
</head>
<body>

<h1>Pengelolaan Jadwal Sholat</h1>

<a href="../dashboard.php">Kembali ke Dashboard</a> |
<a href="tambah.php">+ Tambah Jadwal</a>

<hr>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Subuh</th>
        <th>Dzuhur</th>
        <th>Ashar</th>
        <th>Maghrib</th>
        <th>Isya</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($jadwal as $i => $j): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($j['tanggal']) ?></td>
        <td><?= htmlspecialchars(substr($j['subuh'], 0, 5)) ?></td>
        <td><?= htmlspecialchars(substr($j['dzuhur'], 0, 5)) ?></td>
        <td><?= htmlspecialchars(substr($j['ashar'], 0, 5)) ?></td>
        <td><?= htmlspecialchars(substr($j['maghrib'], 0, 5)) ?></td>
        <td><?= htmlspecialchars(substr($j['isya'], 0, 5)) ?></td>
        <td>
            <a href="edit.php?id=<?= (int) $j['id'] ?>">Edit</a> |

            <form action="hapus.php" method="POST"
                  style="display:inline"
                  onsubmit="return confirm('Hapus jadwal ini?')">

                <input type="hidden" name="id"
                       value="<?= (int) $j['id'] ?>">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

    <?php if (empty($jadwal)): ?>
    <tr>
        <td colspan="8">Belum ada jadwal sholat.</td>
    </tr>
    <?php endif; ?>
</table>

</body>
</html>
