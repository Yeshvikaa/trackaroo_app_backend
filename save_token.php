<?php
include 'includes/config.php'; // database connection

$data = json_decode(file_get_contents("php://input"), true);
$token = $data['device_token'] ?? null;
$role = $data['role'] ?? null;

if ($token && $role) {
    // REPLACE INTO updates the token if it already exists
    $stmt = $conn->prepare("REPLACE INTO notification_tokens (device_token, role) VALUES (?, ?)");
    $stmt->bind_param("ss", $token, $role);
    $stmt->execute();
    $stmt->close();
    echo json_encode(["status"=>"success","message"=>"Token saved"]);
} else {
    echo json_encode(["status"=>"error","message"=>"Missing token or role"]);
}
?>
