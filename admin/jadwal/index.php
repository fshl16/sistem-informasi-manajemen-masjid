
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

requireRole(['admin', 'pengurus']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $pdo->query("
    SELECT j.*, p.nama AS nama_petugas
    FROM jadwal_petugas j
    JOIN petugas_masjid p ON p.id = j.petugas_id
    ORDER BY j.tanggal DESC, j.waktu DESC
");

$jadwal = $stmt->fetchAll();
$pesan = $_GET['pesan'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Jadwal - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Manajemen Jadwal Petugas Masjid</h1>

<?php if ($pesan === 'berhasil_tambah'): ?>
    <p style="color:green;">Jadwal berhasil ditambahkan.</p>
<?php elseif ($pesan === 'berhasil_edit'): ?>
    <p style="color:green;">Jadwal berhasil diperbarui.</p>
<?php elseif ($pesan === 'berhasil_hapus'): ?>
    <p style="color:green;">Jadwal berhasil dihapus.</p>
<?php endif; ?>

<p><a href="tambah.php">+ Tambah Jadwal</a></p>
<p><a href="petugas/index.php">Kelola Data Petugas</a></p>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Petugas</th>
            <th>Agenda</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($jadwal): ?>
        <?php foreach ($jadwal as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($item['nama_petugas']) ?></td>
                <td><?= htmlspecialchars(ucfirst($item['jenis_agenda'])) ?></td>
                <td><?= htmlspecialchars($item['tanggal']) ?></td>
                <td><?= htmlspecialchars($item['waktu'] ?? '-') ?></td>
                <td><?= htmlspecialchars($item['keterangan'] ?? '-') ?></td>
                <td>
                    <a href="edit.php?id=<?= (int)$item['id'] ?>">Edit</a>
                    |
                    <form action="hapus.php" method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Hapus jadwal ini?');">
                        <input type="hidden" name="id"
                               value="<?= (int)$item['id'] ?>">
                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">Belum ada jadwal petugas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<br>
<a href="../dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
