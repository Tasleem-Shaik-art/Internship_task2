<?php
// config.php - Reusable DB connection
$host     = "localhost";
$dbname   = "task3_db";   // ← change this to your database name
$username = "root";
$password = "";            // ← XAMPP default password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>