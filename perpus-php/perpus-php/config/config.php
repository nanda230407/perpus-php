<?php
declare(strict_types=1);

define('BASE_URL', '/perpus-php'); // ubah jika nama folder project berbeda

$dbHost = '127.0.0.1';
$dbName = 'db_perpustakaan';
$dbUser = 'root';
$dbPass = ''; // sesuaikan dengan konfigurasi MySQL lokal

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        $options
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/config.php dan pastikan MySQL aktif.');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
