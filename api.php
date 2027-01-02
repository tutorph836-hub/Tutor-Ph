<?php
header('Content-Type: application/json');
include 'db.php';

$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents("php://input"), true);

if ($action === 'register' && $data) {
    $name = $data['fullName'] ?? '';
    $email = $data['email'] ?? '';
    $pass = $data['password'] ?? '';
    $role = $data['role'] ?? 'student';
    $edu = $data['education'] ?? null;
    $skills = is_array($data['skills'] ?? null) ? implode(', ', $data['skills']) : ($data['skills'] ?? null);

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, educational_background, skills) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $pass, $role, $edu, $skills);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "mysql_id" => $stmt->insert_id]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }
    $stmt->close();
} elseif ($action === 'login' && $data) {
    $email = $data['email'] ?? '';
    $pass = $data['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, full_name, email, role, points, badge FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $pass);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        echo json_encode(["status" => "success", "user" => $row]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not found in MySQL"]);
    }
    $stmt->close();
} elseif ($action === 'report' && $data) {
    $reported_id = 1;
    $reporter_id = 1;
    $reason = $data['reason'] ?? '';
    $details = ($data['reportedUserName'] ?? '') . " — " . ($data['details'] ?? '');

    $stmt = $conn->prepare("INSERT INTO reports (reported_user_id, reporter_user_id, reason, additional_details) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $reported_id, $reporter_id, $reason, $details);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }
    $stmt->close();
}
$conn->close();
?>
