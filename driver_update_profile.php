<?php
include 'includes/config.php'; // Adjust path if needed
header('Content-Type: application/json');

// ✅ Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// Get JSON input
$data = json_decode(file_get_contents("php://input"));

if (
    isset($data->driver_id) &&
    isset($data->driver_name) &&
    isset($data->driver_email) &&
    isset($data->phone_number) &&
    isset($data->license_number)
) {
    $driver_id      = $data->driver_id;
    $driver_name    = $data->driver_name;
    $driver_email   = $data->driver_email;
    $phone_number   = $data->phone_number;
    $license_number = $data->license_number;

    $success = true;

    // ✅ Update driver_signup (name, phone, license)
    $stmt1 = $conn->prepare("UPDATE driver_signup 
                             SET driver_name=?, phone_number=?, license_number=? 
                             WHERE driver_id=?");
    $stmt1->bind_param("ssss", $driver_name, $phone_number, $license_number, $driver_id);

    if (!$stmt1->execute()) {
        $success = false;
    }
    $stmt1->close();

    // ✅ Update driver_account_setup (email only)
    $stmt2 = $conn->prepare("UPDATE driver_account_setup 
                             SET driver_email=? 
                             WHERE driver_id=?");
    $stmt2->bind_param("ss", $driver_email, $driver_id);

    if (!$stmt2->execute()) {
        $success = false;
    }
    $stmt2->close();

    $conn->close();

    if ($success) {
        echo json_encode(["status" => "success", "message" => "Driver profile updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update driver profile"]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
}
?>
