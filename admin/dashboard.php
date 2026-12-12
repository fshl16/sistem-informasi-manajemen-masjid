
<?php

require_once __DIR__ . '/../config/auth.php';

requireLogin();

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIMAS</title>
</head>

<body>

    <h1>Dashboard SIMAS</h1>

    <h3>
        Selamat datang,
        <?= htmlspecialchars($user['nama']) ?>
    </h3>

    <p>
        Role:
        <?= htmlspecialchars($user['role']) ?>
    </p>

    <hr>

    <?php if ($user['role'] === 'admin'): ?>

        <h3>Menu Administrator</h3>

        <p>Kelola seluruh sistem SIMAS.</p>

        <a href="profil/index.php">Profil Masjid</a>
        <br>
        <a href="jadwal-sholat/index.php">Jadwal Sholat</a>

        <br><br>

    <?php endif; ?>

    <?php if (in_array($user['role'], ['admin', 'pengurus'], true)): ?>

        <h3>Menu Pengurus</h3>

        <a href="kegiatan/index.php">Manajemen Kegiatan</a>
        <br>
        <a href="jadwal/index.php">Manajemen Jadwal Petugas</a>

        <br><br>

    <?php endif; ?>

    <?php if (in_array($user['role'], ['admin', 'bendahara'], true)): ?>

        <h3>Menu Keuangan</h3>

        <a href="keuangan/index.php">Manajemen Keuangan</a>

        <br><br>

    <?php endif; ?>

    <hr>

    <a href="auth/logout.php">Logout</a>

</body>

</html>
