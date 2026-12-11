
<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

requireRole(['admin']);

$users = [
    [
        'nama' => 'Bendahara SIMAS',
        'username' => 'bendahara',
        'password' => 'BendaharaSIMAS123',
        'role' => 'bendahara'
    ],
    [
        'nama' => 'Pengurus SIMAS',
        'username' => 'pengurus',
        'password' => 'PengurusSIMAS123',
        'role' => 'pengurus'
    ]
];

foreach ($users as $user) {

    $check = $pdo->prepare(
        "SELECT id FROM users WHERE username = ?"
    );
    $check->execute([$user['username']]);

    if ($check->fetch()) {
        echo $user['username'] . " sudah tersedia.<br>";
        continue;
    }

    $hash = password_hash(
        $user['password'],
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare(
        "INSERT INTO users
        (nama, username, password, role, status)
        VALUES (?, ?, ?, ?, 'aktif')"
    );

    $stmt->execute([
        $user['nama'],
        $user['username'],
        $hash,
        $user['role']
    ]);

    echo $user['username'] . " berhasil dibuat.<br>";
}

?>
