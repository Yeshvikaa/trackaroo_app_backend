<?php 
include 'includes/config.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$driver_id        = trim($data['driver_id'] ?? '');
$driver_name      = trim($data['driver_name'] ?? '');
$phone_number     = trim($data['phone_number'] ?? '');
$license_number   = trim($data['license_number'] ?? '');
$password         = trim($data['password'] ?? '');
$confirm_password = trim($data['confirm_password'] ?? '');

// Validate required fields
if (in_array('', [$driver_id, $driver_name, $phone_number, $license_number, $password, $confirm_password], true)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

// Validate phone number
if (!preg_match("/^[0-9]{10}$/", $phone_number)) {
    echo json_encode(["status" => "error", "message" => "Phone number must be exactly 10 digits"]);
    exit;
}

// Password match
if ($password !== $confirm_password) {
    echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
    exit;
}

// Require at least one special character
if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
    echo json_encode(["status" => "error", "message" => "Password must contain at least one special character"]);
    exit;
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// ✅ Use INSERT IGNORE to skip duplicate key errors automatically
$query = "INSERT IGNORE INTO driver_signup (driver_id, driver_name, phone_number, license_number, password) 
          VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("sssss", $driver_id, $driver_name, $phone_number, $license_number, $hashed_password);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Driver registered successfully"]);
    } else {
        // This happens if the row was duplicate (ignored)
        echo json_encode(["status" => "success", "message" => "Duplicate found — old record kept, new data ignored"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Failed to register driver"]);
}

$stmt->close();
$conn->close();
?>
