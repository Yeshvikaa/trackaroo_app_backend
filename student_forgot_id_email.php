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
$student_id = trim($data['student_id'] ?? '');
$student_email = trim($data['student_email'] ?? '');

// 1️⃣ Validate empty inputs
if (empty($student_id) || empty($student_email)) {
    echo json_encode(["status" => "error", "message" => "Student ID and Email are required"]);
    exit;
}

// 2️⃣ Check if Student ID exists in student_signup
$stmt = $conn->prepare("SELECT student_id FROM student_signup WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$res_signup = $stmt->get_result();

if ($res_signup->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Student ID not found"]);
    exit;
}

// 3️⃣ Check if Email matches with same Student ID in student_account_setup
$stmt2 = $conn->prepare("SELECT student_email FROM student_account_setup WHERE student_id = ? AND student_email = ?");
$stmt2->bind_param("ss", $student_id, $student_email);
$stmt2->execute();
$res_account = $stmt2->get_result();

if ($res_account->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Email does not match with Student ID"]);
    exit;
}

// 4️⃣ Generate OTP & expiry
$otp = rand(100000, 999999);
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// Remove any old OTP for this student
$deleteStmt = $conn->prepare("DELETE FROM student_otp WHERE student_id = ?");
$deleteStmt->bind_param("s", $student_id);
$deleteStmt->execute();

// Insert new OTP
$stmt3 = $conn->prepare("INSERT INTO student_otp (student_id, otp, expiry) VALUES (?, ?, ?)");
$stmt3->bind_param("sss", $student_id, $otp, $expiry);
$stmt3->execute();

// 5️⃣ Send OTP email
if (sendOtpEmail($student_email, $otp)) {
    echo json_encode(["status" => "success", "message" => "OTP sent successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to send OTP"]);
}
?>
