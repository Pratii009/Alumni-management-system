<?php
session_start();

$host = 'localhost';
$db   = 'alumni_management';
$user = 'root';
$pass = '';
$opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, $opts);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}
?>
