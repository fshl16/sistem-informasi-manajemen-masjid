
<?php

// Samakan zona waktu seluruh aplikasi dengan waktu Indonesia Barat (WIB).
date_default_timezone_set('Asia/Jakarta');


$host = "localhost";
$dbname = "db_simas";
$username = "root";
$password = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

   
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

   
    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    error_log("Koneksi database SIMAS gagal: " . $e->getMessage());

    http_response_code(500);
    exit("Terjadi kesalahan pada koneksi database.");

}

?>
