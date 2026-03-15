<?php
include 'includes/config.php';
include 'includes/send_email.php'; // PHPMailer function
header('Content-Type: application/json');

// ✅ Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);
$driver_id    = trim($data['driver_id'] ?? '');
$driver_email = trim($data['driver_email'] ?? '');

// 1️⃣ Validate empty inputs
if (empty($driver_id) || empty($driver_email)) {
    echo json_encode(["status" => "error", "message" => "Driver ID and Driver Email are required"]);
    exit;
}

// 2️⃣ Check if Driver ID exists in driver_signup
$stmt = $conn->prepare("SELECT driver_id FROM driver_signup WHERE driver_id = ?");
$stmt->bind_param("s", $driver_id);
$stmt->execute();
$res_driver = $stmt->get_result();

if ($res_driver->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Driver ID not found in driver records"]);
    exit;
}

// 3️⃣ Check if Email matches with same Driver ID in driver_account_setup table
$stmt2 = $conn->prepare("SELECT driver_email FROM driver_account_setup WHERE driver_id = ? AND driver_email = ?");
$stmt2->bind_param("ss", $driver_id, $driver_email);
$stmt2->execute();
$res_account = $stmt2->get_result();

if ($res_account->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Email does not match with Driver ID"]);
    exit;
}

// 4️⃣ Generate OTP & expiry
$otp = rand(100000, 999999);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// Remove any old OTP for this driver (in driver_otp table)
$deleteStmt = $conn->prepare("DELETE FROM driver_otp WHERE driver_id = ?");
$deleteStmt->bind_param("s", $driver_id);
$deleteStmt->execute();

// Insert new OTP
$stmt3 = $conn->prepare("INSERT INTO driver_otp (driver_id, otp, expiry) VALUES (?, ?, ?)");
$stmt3->bind_param("sss", $driver_id, $otp, $expiry);
$stmt3->execute();

// 5️⃣ Send OTP email to driver
if (sendOtpEmail($driver_email, $otp)) {
    echo json_encode(["status" => "success", "message" => "OTP sent successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to send OTP"]);
}
?>
