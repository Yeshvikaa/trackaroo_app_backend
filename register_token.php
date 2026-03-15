<?php
include 'includes/config.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$user_id = $data['user_id'] ?? null;
$role = $data['role'] ?? null; // 'student' | 'parent' | 'admin' | 'driver'
$device_token = $data['device_token'] ?? null;
$platform = $data['platform'] ?? 'android';

if (!$user_id || !$role || !$device_token) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$sql = "INSERT INTO notification_tokens (user_id, role, device_token, platform)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE device_token = VALUES(device_token), platform = VALUES(platform)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $user_id, $role, $device_token, $platform);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Token registered"]);
} else {
    echo json_encode(["status" => "error", "message" => "DB error"]);
}
$stmt->close();
$conn->close();
