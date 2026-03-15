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
    isset($data->student_id) &&
    isset($data->student_name) &&
    isset($data->parent_email) &&
    isset($data->phone_number)
) {
    $student_id    = $data->student_id;
    $student_name  = $data->student_name;
    $parent_email  = $data->parent_email;
    $phone_number  = $data->phone_number;

    // Prepare update query
    $stmt = $conn->prepare("UPDATE parent_signup 
                            SET student_name=?, parent_email=?, phone_number=? 
                            WHERE student_id=?");
    $stmt->bind_param("ssss", $student_name, $parent_email, $phone_number, $student_id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Parent profile updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update parent profile"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
}
?>
