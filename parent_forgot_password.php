<?php
include 'includes/config.php'; // Database connection
header('Content-Type: application/json');

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// Read and decode the JSON request
$data = json_decode(file_get_contents("php://input"), true);

// Extract and sanitize inputs
$student_id = trim($data['student_id'] ?? '');
$new_password = trim($data['new_password'] ?? '');
$confirm_password = trim($data['confirm_password'] ?? '');

if (!$student_id || !$new_password || !$confirm_password) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

if ($new_password !== $confirm_password) {
    echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
    exit;
}

// Hash the new password securely
$hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

// Update password in parent_signup table
$stmt = $conn->prepare("UPDATE parent_signup SET password = ? WHERE student_id = ?");
$stmt->bind_param("ss", $hashed_password, $student_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode([
        "status" => "success",
        "message" => "Password updated successfully",
        "student_id" => $student_id
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update password or student not found"]);
}

$stmt->close();
$conn->close();
?>
