<?php
include 'includes/config.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$driver_id = $data['driver_id'] ?? null;
$message   = $data['message'] ?? null;
$role      = $data['role'] ?? null; // parent/student/admin

if (!$driver_id || !$message || !$role) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

// 1. Save to DB
$stmt = $conn->prepare("INSERT INTO driver_emergency_messages (driver_id, message, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $driver_id, $message, $role);
$stmt->execute();

// 2. Get tokens of users with that role (changed table name)
$sql = "SELECT device_token FROM notification_tokens WHERE role = ?";
$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("s", $role);
$stmt2->execute();
$result = $stmt2->get_result();

$tokens = [];
while ($row = $result->fetch_assoc()) {
    $tokens[] = $row['device_token'];
}

// 3. Send notification via OneSignal
if (!empty($tokens)) {
    $content = ["en" => $message];

    $fields = [
        'app_id' => "a3f298f1-f768-4cf7-80c4-c68cdb7fafab",
        'include_player_ids' => $tokens,
        'contents' => $content,
        'headings' => ["en" => "Emergency Alert!"],
        'android_sound' => "alert", // custom sound in res/raw/alert.mp3
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json; charset=utf-8',
        'Authorization: os_v2_app_upzjr4pxnbgppagey2gnw75pvoty3k7njcrex2fnsv2xhbipobrwxjlyfcx5bkuvwbyfhhpnnxaa4t5hz2mgs5t4isqruarataaen7i' // from OneSignal
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

    $response = curl_exec($ch);
    curl_close($ch);
}

echo json_encode([
    "status" => "success",
    "message" => "Emergency alert sent",
    "data" => [
        "driver_id" => $driver_id,
        "role" => $role,
        "msg" => $message
    ]
]);
?>
