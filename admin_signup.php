<?php 
include 'includes/config.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$admin_id         = $data['admin_id'] ?? '';
$phone_number     = $data['phone_number'] ?? '';
$admin_email      = $data['admin_email'] ?? '';
$password         = $data['password'] ?? '';
$confirm_password = $data['confirm_password'] ?? '';

// Validate required fields
if (!$admin_id || !$phone_number || !$admin_email || !$password || !$confirm_password) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

// Validate phone number
if (!preg_match("/^[0-9]{10}$/", $phone_number)) {
    echo json_encode(["status" => "error", "message" => "Phone number must be exactly 10 digits"]);
    exit;
}

// Validate email format and Gmail restriction
if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL) || !str_ends_with($admin_email, '@gmail.com')) {
    echo json_encode(["status" => "error", "message" => "Only Gmail addresses are allowed"]);
    exit;
}

// Passwords match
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

// Check if admin_id exists
$check = $conn->prepare("SELECT * FROM admin_signup WHERE admin_id = ?");
$check->bind_param("s", $admin_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Admin ID already exists"]);
} else {
    $stmt = $conn->prepare("INSERT INTO admin_signup (admin_id, phone_number, admin_email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $admin_id, $phone_number, $admin_email, $hashed_password);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Admin registered successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed"]);
    }
}

$conn->close();
?>
