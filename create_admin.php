
<?php

require_once __DIR__ . '/config/database.php';

$nama = 'Administrator SIMAS';
$username = 'admin';
$email = 'admin@simas.local';
$password = 'AdminSIMAS123';

try {
    $check = $pdo->prepare(
        "SELECT id FROM users WHERE role = 'admin' LIMIT 1"
    );
    $check->execute();

    if ($check->fetch()) {
        exit('Akun admin sudah tersedia.');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users
            (nama, username, email, password, role, status)
            VALUES (?, ?, ?, ?, 'admin', 'aktif')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $nama,
        $username,
        $email,
        $hash
    ]);

    echo "Akun admin berhasil dibuat.";

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Gagal membuat akun admin.";
}
