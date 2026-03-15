<?php
include 'includes/config.php'; 
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['route_number'])) {
    echo json_encode(["status" => "error", "message" => "Route number missing"]);
    exit;
}

$route_number = $data['route_number'];

// Delete the route
$stmt = $conn->prepare("DELETE FROM add_routes WHERE route_number = ?");
$stmt->bind_param("s", $route_number);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Route deleted"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to delete"]);
}

$stmt->close();
$conn->close();
?>
