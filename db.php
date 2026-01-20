<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "appointment_system"; // Your DB name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
