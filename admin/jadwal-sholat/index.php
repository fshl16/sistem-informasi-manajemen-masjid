
<?php
require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../includes/prayer_service.php';

requireRole(['admin']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesanSinkronisasi = '';
$jenisPesan = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'sinkronisasi') {
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $pesanSinkronisasi = 'Token keamanan tidak valid.';
        $jenisPesan = 'error';
    } else {
        $hasilSinkronisasi = syncPrayerSchedule($pdo, true);
        $pesanSinkronisasi = $hasilSinkronisasi['message'];
        $jenisPesan = $hasilSinkronisasi['success'] ? 'success' : 'error';
    }
}

$lastSyncAt = null;
try {
    prayerEnsureSettingsTable($pdo);
    $lastSyncAt = prayerGetSetting($pdo, 'jadwal_sholat_sync_at');
} catch (Throwable $e) {
    error_log('SIMAS prayer settings: ' . $e->getMessage());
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
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Pengelolaan Jadwal Sholat</h1>

<a href="../dashboard.php">Kembali ke Dashboard</a> |
<a href="tambah.php">+ Tambah Jadwal Manual</a>

<form method="POST" style="display:inline-block; margin: 12px 0;">
    <input type="hidden" name="aksi" value="sinkronisasi">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Perbarui Jadwal Otomatis Sekarang</button>
</form>
<p>Lokasi: Kabupaten Ponorogo, Jawa Timur (WIB / Asia Jakarta).</p>
<p>Sinkronisasi terakhir: <?= $lastSyncAt ? htmlspecialchars($lastSyncAt, ENT_QUOTES, 'UTF-8') . ' WIB' : 'Belum pernah'; ?></p>
<?php if ($pesanSinkronisasi): ?>
    <p style="color:<?= $jenisPesan === 'success' ? 'green' : 'red'; ?>;">
        <?= htmlspecialchars($pesanSinkronisasi, ENT_QUOTES, 'UTF-8'); ?>
    </p>
<?php endif; ?>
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
