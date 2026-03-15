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
    isset($data->admin_id) &&
    isset($data->admin_email) &&
    isset($data->phone_number)
) {
    $admin_id     = $data->admin_id;
    $admin_email  = $data->admin_email;
    $phone_number = $data->phone_number;

    // ✅ Update admin_signup
    $stmt = $conn->prepare("UPDATE admin_signup 
                            SET admin_email=?, phone_number=? 
                            WHERE admin_id=?");
    $stmt->bind_param("sss", $admin_email, $phone_number, $admin_id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Admin profile updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update admin profile"]);
    }

    $stmt->close();
    $conn->close();

} else {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
}
?>
