<?php
include 'includes/config.php';
header("Content-Type: application/json");

$last_id = $_GET['last_id'] ?? 0;

$stmt = $conn->prepare("SELECT id, user_type, user_id, route_number, message_original, created_at FROM emergency_alerts WHERE id > ? ORDER BY id ASC");
$stmt->bind_param("i", $last_id);
$stmt->execute();
$res = $stmt->get_result();

$alerts = [];
while($row = $res->fetch_assoc()) $alerts[] = $row;
$stmt->close();

echo json_encode(["status"=>"success","alerts"=>$alerts]);
$conn->close();
?>
