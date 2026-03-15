<?php
include 'includes/config.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$student_id       = $data["student_id"] ?? '';
$student_name     = $data["student_name"] ?? '';
$phone_number     = $data["phone_number"] ?? '';
$parent_email     = $data["parent_email"] ?? '';
$password         = $data["password"] ?? '';
$confirm_password = $data["confirm_password"] ?? '';

// Validate input
if (empty($student_id) || empty($student_name) || empty($phone_number) || empty($parent_email) || empty($password) || empty($confirm_password)) {
    echo json_encode(["status" => "error", "message" => "All fields are required."]);
    exit;
}

// Validate phone number (10 digits only)
if (!preg_match("/^[0-9]{10}$/", $phone_number)) {
    echo json_encode(["status" => "error", "message" => "Phone number must be exactly 10 digits."]);
    exit;
}

// Validate email format and Gmail restriction
if (!filter_var($parent_email, FILTER_VALIDATE_EMAIL) || !str_ends_with($parent_email, '@gmail.com')) {
    echo json_encode(["status" => "error", "message" => "Only Gmail addresses are allowed."]);
    exit;
}

if ($password !== $confirm_password) {
    echo json_encode(["status" => "error", "message" => "Passwords do not match."]);
    exit;
}

// ✅ Require at least one special character
if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
    echo json_encode(["status" => "error", "message" => "Password must contain at least one special character."]);
    exit;
}

// Check if student ID exists
$check = $conn->prepare("SELECT student_id FROM student_signup WHERE student_id = ?");
$check->bind_param("s", $student_id);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Invalid Student ID."]);
    exit;
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert parent record
$insert = $conn->prepare("INSERT INTO parent_signup (student_id, student_name, phone_number, parent_email, password) VALUES (?, ?, ?, ?, ?)");
$insert->bind_param("sssss", $student_id, $student_name, $phone_number, $parent_email, $hashed_password);

if ($insert->execute()) {
    echo json_encode(["status" => "success", "message" => "Parent registered successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to register parent."]);
}

$conn->close();
?>
