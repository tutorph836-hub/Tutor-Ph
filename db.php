<?php
$host = "localhost";
$user = "admin";
$pass = "password123";
$dbname = "tutorlink_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
