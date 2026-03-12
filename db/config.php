<?php
$host = "localhost";
$dbname = "u568071775_cropcare_db";
$username = "u568071775_ronansanico";
$password = "Display:flex;1";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+08:00'"
    ]);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>