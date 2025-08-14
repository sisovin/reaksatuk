<?php
session_start();

$host = 'localhost';
$dbname = 'reaksatuk';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Define colors and labels
$colors = [];
if (isset($pdo) && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT DISTINCT color FROM labels WHERE user_id = ? AND color IS NOT NULL");
    $stmt->execute([$_SESSION['user_id']]);
    $colors = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
}

$allLabels = [];
if (isset($pdo) && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT name FROM labels WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $allLabels = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
}
