<?php
// php/config.php
// Database configuration and composer autoload (Predis)
ini_set('display_errors', 0);
error_reporting(E_ALL);

$DB_HOST = '127.0.0.1';
$DB_NAME = 'internship';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP root password is empty; change if you set one

try {
    $pdo = new PDO("mysql:host={$DB_HOST};port=3309;dbname={$DB_NAME};charset=utf8mb4",
                   $DB_USER, $DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'DB connection failed']);
    exit;
}

// composer autoload (for Predis). Run `composer require predis/predis` in project root.
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}
