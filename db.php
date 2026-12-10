<?php
// db.php - connects to the database
// Every page uses this file with: require 'db.php';


session_start();

$host     = "localhost";
$dbname   = "moviehub";
$username = "root";   // XAMPP default
$password = "";       // XAMPP default (empty)

$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

// Näyttää SQL-virheet selvästi.
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Rivit tulevat taulukkona, esim. $movie['title'].
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
?>
