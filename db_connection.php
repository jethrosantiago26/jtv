<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host = "localhost";  // Change if your database is hosted remotely
$user = "root";       // Default XAMPP user
$pass = "";           // Default XAMPP password (empty)
$dbname = "JTV";   // Change to your actual database name
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
