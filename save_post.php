<?php
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $tutor_id = 1;
    $headline = $data['content'] ?? '';
    $subject_focus = $data['subject'] ?? '';
    $grade_level = $data['level'] ?? '';
    $rate_per_hour = $data['rate'] ?? 0;
    $mode = $data['mode'] ?? '';
    $area_location = $data['location'] ?? '';

    $stmt = $conn->prepare("INSERT INTO tutoring_posts (tutor_id, headline, subject_focus, grade_level, rate_per_hour, mode, area_location) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssdss", $tutor_id, $headline, $subject_focus, $grade_level, $rate_per_hour, $mode, $area_location);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Saved to MySQL!"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>
