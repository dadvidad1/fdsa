<?php
$host = '127.0.0.1'; 
$port = '3306';      // Standard MySQL port
$db   = 'microfinance_db';
$user = 'root';
$pass = ''; 

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>