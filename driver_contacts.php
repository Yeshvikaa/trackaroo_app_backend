<?php
include 'includes/config.php';
header("Content-Type: application/json");

// Step 1: Fetch route_number & driver_id from assign_driver_3
$sql = "SELECT route_number, driver_id FROM assign_driver_3";
$result = $conn->query($sql);

$contacts = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $route_number = $row['route_number'];
        $driver_id = $row['driver_id'];

        // Step 2: Fetch phone_number using driver_id from driver_signup
        $stmt = $conn->prepare("SELECT phone_number FROM driver_signup WHERE driver_id = ?");
        $stmt->bind_param("s", $driver_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $driver = $res->fetch_assoc();
            $phone_number = $driver['phone_number'];

            // Step 3: Add route_number + phone_number to response
            $contacts[] = [
                "route_number" => $route_number,
                "phone_number" => $phone_number
            ];
        }
        $stmt->close();
    }

    echo json_encode([
        "status" => "success",
        "data" => $contacts
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No driver assignments found."
    ]);
}

$conn->close();
?>
