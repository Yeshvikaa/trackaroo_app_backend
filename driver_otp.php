<?php
include 'includes/config.php';
include 'includes/send_email.php';
header('Content-Type: application/json');

// Allow both POST and GET
$request_method = $_SERVER['REQUEST_METHOD'];
if ($request_method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
} else {
    $data = $_GET;
}

$action = trim($data['action'] ?? '');
$driver_id = trim($data['driver_id'] ?? '');

if (!$driver_id) {
    echo json_encode(["status" => "error", "message" => "Driver ID is required"]);
    exit;
}

// Fetch driver email
$stmt_email = $conn->prepare("SELECT driver_email FROM driver_account_setup WHERE driver_id = ?");
$stmt_email->bind_param("s", $driver_id);
$stmt_email->execute();
$result_email = $stmt_email->get_result()->fetch_assoc();

if (!$result_email) {
    echo json_encode(["status" => "error", "message" => "Driver not found"]);
    exit;
}

$driver_email = $result_email['driver_email'];

// ----------------- OTP VERIFY -----------------
if ($action === 'verify') {
    $otp = trim($data['otp'] ?? '');
    if (!$otp) {
        echo json_encode(["status" => "error", "message" => "OTP is required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT otp, expiry FROM driver_otp WHERE driver_id = ?");
    $stmt->bind_param("s", $driver_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if (!$result) {
        echo json_encode(["status" => "error", "message" => "OTP not found"]);
    } elseif ($result['otp'] != $otp) {
        echo json_encode(["status" => "error", "message" => "Invalid OTP"]);
    } elseif (strtotime($result['expiry']) < time()) {
        echo json_encode(["status" => "error", "message" => "OTP expired"]);
    } else {
        echo json_encode(["status" => "success", "message" => "OTP verified"]);
    }

// ----------------- OTP RESEND -----------------
} elseif ($action === 'resend') {
    $otp = rand(100000, 999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));
    $created_at = date("Y-m-d H:i:s");

    $conn->query("DELETE FROM driver_otp WHERE driver_id = '$driver_id'");

    $stmt2 = $conn->prepare("INSERT INTO driver_otp (driver_id, otp, expiry, created_at) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("ssss", $driver_id, $otp, $expiry, $created_at);
    $stmt2->execute();

    if (sendOtpEmail($driver_email, $otp)) {
        echo json_encode([
            "status" => "success",
            "message" => "OTP sent to registered driver email",
            "email" => $driver_email
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to send OTP"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action"]);
}
?>
