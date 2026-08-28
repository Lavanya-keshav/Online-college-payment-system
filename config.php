<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "college_fee_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>