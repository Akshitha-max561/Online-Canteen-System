<?php
// db.php - database connection
$host = 'localhost';
$user = 'root';
$pass = ''; // XAMPP default
$db   = 'canteen_db';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Connection error: ' . mysqli_connect_error());
}

// Start session globally
if (session_status() == PHP_SESSION_NONE) session_start();
?>