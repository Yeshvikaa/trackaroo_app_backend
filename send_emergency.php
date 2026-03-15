<?php
include 'includes/config.php';
header("Content-Type: application/json");

// Enable errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Read JSON from Android
$data = json_decode(file_get_contents("php://input"), true);

// Log incoming request
$logFile = __DIR__ . "/debug.txt";
file_put_contents($logFile, date('Y-m-d H:i:s') . " - Incoming data: " . print_r($data, true) . "\n", FILE_APPEND);

// Extract fields
$user_type    = $data['user_type'] ?? null;
$user_id      = $data['user_id'] ?? null;
$message      = $data['message'] ?? null;
$route_number = $data['route_number'] ?? null;

// Validate required fields
if (!$user_type || !$user_id || !$message) {
    $error = ["status"=>"error","message"=>"Missing user_type, user_id, or message"];
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - ERROR: Missing fields\n", FILE_APPEND);
    echo json_encode($error);
    exit;
}

// Optional: check if user exists
$table = ($user_type === "driver") ? "driver_signup" : "admin_signup";
$userExists = false;
$stmt = $conn->prepare("SELECT id FROM $table WHERE id=?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows > 0){
    $userExists = true;
}
$stmt->close();

if (!$userExists) {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - WARNING: User not found: $user_type - $user_id\n", FILE_APPEND);
}

// Insert alert
$stmt = $conn->prepare("INSERT INTO emergency_alerts (user_type, user_id, route_number, message_original, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("ssss", $user_type, $user_id, $route_number, $message);

if($stmt->execute()){
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - SUCCESS: Alert stored: $message\n", FILE_APPEND);
    echo json_encode(["status"=>"success","message"=>"Alert stored successfully"]);
} else {
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - ERROR: Failed to store alert: " . $stmt->error . "\n", FILE_APPEND);
    echo json_encode(["status"=>"error","message"=>"Failed to store alert"]);
}

$stmt->close();
$conn->close();
?>
