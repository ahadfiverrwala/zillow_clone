<?php
$host = 'localhost';
$dbname = 'dbv3ago7djt3gw';
$username = 'uccum1oo9ko4y';
$password = 'ahad@server';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>