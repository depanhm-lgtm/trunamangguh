<?php
$host = 'localhost';
$db   = 'trynammgh';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $pdo->exec("ALTER TABLE anggota DROP INDEX nomor_absen");
    echo "Index dropped successfully.\n";
} catch (\PDOException $e) {
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "Wrong DB name. Trying kaminet_tv...\n";
        $dsn = "mysql:host=$host;dbname=kaminet_tv;charset=$charset";
        $pdo = new PDO($dsn, $user, $pass, $options);
        $pdo->exec("ALTER TABLE anggota DROP INDEX nomor_absen");
        echo "Index dropped successfully.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
