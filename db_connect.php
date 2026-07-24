<?php
// db_connect.php - Database connection file
// Connects to the obituary_platform MySQL database

$host       = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName     = "obituary_platform";

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
