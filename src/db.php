<?php

// Basic MySQL connection using PDO.
// Adjust these values to match your local MySQL/XAMPP setup.

$DB_HOST = 'localhost';
$DB_NAME = 'computerspecs';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default is empty password for root

$pdo = null;

try {
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // In production you would log this instead of echoing.
    // For now we just keep $pdo = null so the app can still render.
    $pdo = null;
}


