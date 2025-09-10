<?php
$host = 'localhost';
$dbname = 'lexicon_db';
$username = 'root'; // Default MySQL username for XAMPP/WAMP
$password = '';     // Default MySQL password for XAMPP/WAMP (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>