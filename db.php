<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "admin";
$pass = "password123";
$dbname = "tutorlink_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["status" => "error", "message" => "Database service temporarily unavailable."]));
}

$conn->set_charset("utf8mb4");
?>
