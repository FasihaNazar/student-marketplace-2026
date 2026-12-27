<?php
$host     = "127.0.0.1";
$username = "root";
$password = "fasi1@mysql"; // Jo password aapne MySQL Workbench mein lagaya tha
$database = "student_marketplace";
$port     = 3306;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>