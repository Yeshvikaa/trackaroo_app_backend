<?php
include 'includes/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$driver_id = trim($data['driver_id'] ?? '');
$driver_email = trim($data['driver_email'] ?? '');

// Validate inputs
if (empty($driver_id) || empty($driver_email)) {
    echo json_encode(["status" => "error", "message" => "Driver ID and Email are required"]);
    exit;
}

// Validate email format and Gmail restriction
if (!filter_var($driver_email, FILTER_VALIDATE_EMAIL) || !str_ends_with($driver_email, '@gmail.com')) {
    echo json_encode(["status" => "error", "message" => "Only Gmail addresses are allowed"]);
    exit;
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO driver_account_setup (driver_id, driver_email) VALUES (?, ?)");
$stmt->bind_param("ss", $driver_id, $driver_email);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Driver account setup successful"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
