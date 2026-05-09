<?php
// 1. Load Composer tools 
//require_once __DIR__ . '/../vendor/autoload.php';

// 2. Hardcode your Secrets
$host = "localhost";
$user = "root";       // Default XAMPP user
$pass = "";           // Default XAMPP password is empty
$dbname = "medistore_db";


// 3. Connect to the MySQL Database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>