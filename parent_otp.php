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
$student_id = trim($data['student_id'] ?? '');

if (!$student_id) {
    echo json_encode(["status" => "error", "message" => "Student ID is required"]);
    exit;
}

// Fetch parent email first
$stmt_email = $conn->prepare("SELECT parent_email FROM parent_signup WHERE student_id = ?");
$stmt_email->bind_param("s", $student_id);
$stmt_email->execute();
$result_email = $stmt_email->get_result()->fetch_assoc();

if (!$result_email) {
    echo json_encode(["status" => "error", "message" => "Student not found"]);
    exit;
}

$parent_email = $result_email['parent_email'];

// ----------------- OTP VERIFY -----------------
if ($action === 'verify') {
    $otp = trim($data['otp'] ?? '');
    if (!$otp) {
        echo json_encode(["status" => "error", "message" => "OTP is required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT otp, expiry FROM parent_otp WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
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

    $conn->query("DELETE FROM parent_otp WHERE student_id = '$student_id'");

    $stmt2 = $conn->prepare("INSERT INTO parent_otp (student_id, otp, expiry, created_at) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("ssss", $student_id, $otp, $expiry, $created_at);
    $stmt2->execute();

    if (sendOtpEmail($parent_email, $otp)) {
        echo json_encode([
            "status" => "success",
            "message" => "OTP sent to registered parent email",
            "email" => $parent_email
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to send OTP"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action"]);
}
?>
