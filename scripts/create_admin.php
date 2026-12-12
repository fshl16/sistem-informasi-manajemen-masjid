<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Script ini hanya boleh dijalankan melalui PHP CLI.');
}

require_once __DIR__ . '/../config/database.php';

$adminExists = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
if ($adminExists > 0) {
    fwrite(STDERR, "Akun Admin sudah tersedia. Script dihentikan demi keamanan.\n");
    exit(1);
}

function ask(string $label): string
{
    fwrite(STDOUT, $label);
    return trim((string) fgets(STDIN));
}

$nama = ask('Nama Admin: ');
$username = ask('Username Admin: ');
$email = ask('Email (boleh dikosongkan): ');
$password = ask('Password (minimal 10 karakter): ');

if ($nama === '' || $username === '') {
    fwrite(STDERR, "Nama dan username wajib diisi.\n");
    exit(1);
}
if (strlen($nama) > 100 || strlen($username) > 50) {
    fwrite(STDERR, "Nama maksimal 100 karakter dan username maksimal 50 karakter.\n");
    exit(1);
}
if (strlen($password) < 10) {
    fwrite(STDERR, "Password minimal 10 karakter.\n");
    exit(1);
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Format email tidak valid.\n");
    exit(1);
}

try {
    $stmt = $pdo->prepare('INSERT INTO users (nama, username, email, password, role, status) VALUES (?, ?, ?, ?, \'admin\', \'aktif\')');
    $stmt->execute([
        $nama,
        $username,
        $email !== '' ? $email : null,
        password_hash($password, PASSWORD_DEFAULT)
    ]);
    fwrite(STDOUT, "Akun Admin berhasil dibuat. Silakan login melalui /admin/auth/login.php.\n");
} catch (PDOException $e) {
    error_log('Pembuatan Admin SIMAS gagal: ' . $e->getMessage());
    fwrite(STDERR, "Akun gagal dibuat. Pastikan username/email belum digunakan.\n");
    exit(1);
}
