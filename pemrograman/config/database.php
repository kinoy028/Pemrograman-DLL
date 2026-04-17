<?php

declare(strict_types=1);

$host = '127.0.0.1';
$port = '3306';
$dbName = 'bantuan_pemerintah';
$username = 'root';
$password = '';

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $exception) {
    exit('Koneksi database gagal: ' . $exception->getMessage());
}
