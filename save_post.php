<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $tutor_id = $_SESSION['user_id'] ?? 1;
    $headline = htmlspecialchars(trim($data['content'] ?? ''), ENT_QUOTES, 'UTF-8');
    $subject_focus = htmlspecialchars(trim($data['subject'] ?? ''), ENT_QUOTES, 'UTF-8');
    $grade_level = htmlspecialchars(trim($data['level'] ?? ''), ENT_QUOTES, 'UTF-8');
    $rate_per_hour = floatval($data['rate'] ?? 0);
    $mode = htmlspecialchars(trim($data['mode'] ?? ''), ENT_QUOTES, 'UTF-8');
    $area_location = htmlspecialchars(trim($data['location'] ?? ''), ENT_QUOTES, 'UTF-8');

    if ($headline === '' || $subject_focus === '' || $rate_per_hour <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid post details."]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO tutoring_posts (tutor_id, headline, subject_focus, grade_level, rate_per_hour, mode, area_location) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssdss", $tutor_id, $headline, $subject_focus, $grade_level, $rate_per_hour, $mode, $area_location);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Securely saved to MySQL!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error."]);
    }

    $stmt->close();
}
$conn->close();
?>
