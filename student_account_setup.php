<?php
include 'includes/config.php';
header('Content-Type: application/json');

// Decode raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id       = $data['student_id'] ?? '';
    $student_email    = $data['student_email'] ?? '';
    $password         = $data['password'] ?? '';
    $confirm_password = $data['confirm_password'] ?? '';

    // Validate input
    if (!$student_id || !$student_email || !$password || !$confirm_password) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    // Validate email format and Gmail restriction
    if (!filter_var($student_email, FILTER_VALIDATE_EMAIL) || !str_ends_with($student_email, '@gmail.com')) {
        echo json_encode(["status" => "error", "message" => "Only Gmail addresses are allowed"]);
        exit;
    }

    if ($password !== $confirm_password) {
        echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
        exit;
    }

    // ✅ Require at least one special character
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        echo json_encode(["status" => "error", "message" => "Password must contain at least one special character"]);
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO student_account_setup (student_id, student_email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $student_id, $student_email, $hashed_password);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Account setup successful!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Insert failed: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>
