<?php
// Start the session (used for the logged in user and the cart)
session_start();
// Database connection settings (XAMPP defaults)
$host = "localhost";
$user = "root";
$password = "";
$database = "handicrafts";
// Connect to MySQL; $conn is used by every query
$conn = mysqli_connect($host, $user, $password, $database);
mysqli_set_charset($conn, "utf8mb4");
?>
