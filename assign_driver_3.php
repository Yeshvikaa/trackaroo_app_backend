<?php
include 'includes/config.php';
header("Content-Type: application/json");

// Receive input
$data = json_decode(file_get_contents("php://input"), true);
$route_number = $data['route_number'] ?? null;
$driver_id = $data['driver_id'] ?? null;

if (!$route_number || !$driver_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Route number or Driver ID not provided"
    ]);
    exit;
}

// ✅ Get route details
$stmt = $conn->prepare("SELECT route_number, route, time, bus_number FROM add_routes WHERE route_number = ?");
$stmt->bind_param("s", $route_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $route = $result->fetch_assoc();

    // ✅ Insert into driver_navigation (full details)
    $insert1 = $conn->prepare("INSERT INTO driver_navigation (driver_id, route_number, route, time, bus_number) VALUES (?, ?, ?, ?, ?)");
    $insert1->bind_param("sssss", $driver_id, $route['route_number'], $route['route'], $route['time'], $route['bus_number']);
    $insert1->execute();
    $insert1->close();

    // ✅ Insert into assign_driver_3 (only driver_id & route_number)
    $insert2 = $conn->prepare("INSERT INTO assign_driver_3 (driver_id, route_number) VALUES (?, ?)");
    $insert2->bind_param("ss", $driver_id, $route['route_number']);
    $insert2->execute();
    $insert2->close();

    echo json_encode([
        "status" => "success",
        "message" => "Route assigned to driver successfully",
        "data" => [
            "driver_id" => $driver_id,
            "route_number" => $route['route_number'],
            "route" => $route['route'],
            "time" => $route['time'],
            "bus_number" => $route['bus_number']
        ]
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Route not found"
    ]);
}

$stmt->close();
$conn->close();
?>
