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
$admin_id    = trim($data['admin_id'] ?? '');
$admin_email = trim($data['admin_email'] ?? '');

// 1️⃣ Validate empty inputs
if (empty($admin_id) || empty($admin_email)) {
    echo json_encode(["status" => "error", "message" => "Admin ID and Admin Email are required"]);
    exit;
}

// 2️⃣ Check if Admin ID exists in admin_signup
$stmt = $conn->prepare("SELECT admin_id, admin_email FROM admin_signup WHERE admin_id = ?");
$stmt->bind_param("s", $admin_id);
$stmt->execute();
$res_admin = $stmt->get_result();

if ($res_admin->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Admin ID not found"]);
    exit;
}

$row = $res_admin->fetch_assoc();

// 3️⃣ Verify that email matches with admin_id
if ($row['admin_email'] !== $admin_email) {
    echo json_encode(["status" => "error", "message" => "Admin Email does not match with Admin ID"]);
    exit;
}

// 4️⃣ Generate OTP & expiry
$otp = rand(100000, 999999);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// Remove any old OTP for this admin (in admin_otp table)
$deleteStmt = $conn->prepare("DELETE FROM admin_otp WHERE admin_id = ?");
$deleteStmt->bind_param("s", $admin_id);
$deleteStmt->execute();

// Insert new OTP
$stmt3 = $conn->prepare("INSERT INTO admin_otp (admin_id, otp, expiry) VALUES (?, ?, ?)");
$stmt3->bind_param("sss", $admin_id, $otp, $expiry);
$stmt3->execute();

// 5️⃣ Send OTP email to admin
if (sendOtpEmail($admin_email, $otp)) {
    echo json_encode(["status" => "success", "message" => "OTP sent successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to send OTP"]);
}
?>
