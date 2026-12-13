
<?php
require_once '../../config/auth.php';
requireRole(['admin']);

require_once '../../config/database.php';

$stmt = $pdo->query("SELECT * FROM profil_masjid LIMIT 1");
$profil = $stmt->fetch();

if (!$profil) {
    $stmt = $pdo->prepare("
        INSERT INTO profil_masjid (nama_masjid)
        VALUES (?)
    ");
    $stmt->execute(['Masjid']);
    
    $stmt = $pdo->query("SELECT * FROM profil_masjid LIMIT 1");
    $profil = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Masjid - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>
<body>

<h1>Profil Masjid</h1>

<a href="../dashboard.php">Kembali ke Dashboard</a>

<hr>

<h2>Informasi Masjid</h2>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Nama Masjid</th>
        <td><?= htmlspecialchars($profil['nama_masjid']) ?></td>
    </tr>

    <tr>
        <th>Alamat</th>
        <td><?= htmlspecialchars($profil['alamat'] ?? '-') ?></td>
    </tr>

    <tr>
        <th>Telepon</th>
        <td><?= htmlspecialchars($profil['telepon'] ?? '-') ?></td>
    </tr>

    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($profil['email'] ?? '-') ?></td>
    </tr>

    <tr>
        <th>Deskripsi</th>
        <td><?= nl2br(htmlspecialchars($profil['deskripsi'] ?? '-')) ?></td>
    </tr>

    <tr>
        <th>Logo</th>
        <td>
            <?php if (!empty($profil['logo'])): ?>
                <img src="../../assets/uploads/<?= htmlspecialchars($profil['logo']) ?>"
                     width="120" alt="Logo Masjid">
            <?php else: ?>
                Belum ada logo.
            <?php endif; ?>
        </td>
    </tr>

</table>

<br>

<a href="edit.php">Edit Profil Masjid</a>

</body>
</html>
