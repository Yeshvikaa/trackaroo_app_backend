<?php
include 'includes/config.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$driver_id = $data['driver_id'] ?? '';

if (!$driver_id) {
    echo json_encode(["status" => "error", "message" => "Driver ID is required"]);
    exit;
}

// 1. Get all route_numbers assigned to this driver
$stmt = $conn->prepare("SELECT route_number FROM assign_driver_3 WHERE driver_id = ?");
$stmt->bind_param("s", $driver_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "No routes found for this driver."]);
    exit;
}

// Collect all route_numbers
$route_numbers = [];
while ($row = $result->fetch_assoc()) {
    $route_numbers[] = $row['route_number'];
}
$total_routes = count($route_numbers);

// 2. Get bus numbers for all these routes
$bus_numbers = [];
if (!empty($route_numbers)) {
    $placeholders = implode(',', array_fill(0, count($route_numbers), '?'));
    $types = str_repeat('s', count($route_numbers));

    $stmt2 = $conn->prepare("SELECT bus_number FROM add_routes WHERE route_number IN ($placeholders)");
    $stmt2->bind_param($types, ...$route_numbers);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    while ($bus_data = $result2->fetch_assoc()) {
        $bus_numbers[] = $bus_data['bus_number'];
    }
}

$response = [
    "status" => "success",
    "total_stops" => $total_routes,   // ✅ renamed to total_stops for clarity
    "bus_numbers" => $bus_numbers     // can show multiple buses if needed
];

echo json_encode($response);

$stmt->close();
if (isset($stmt2)) $stmt2->close();
$conn->close();
?>
