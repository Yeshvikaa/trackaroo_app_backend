<?php
include 'includes/config.php'; // Database connection
header('Content-Type: application/json');

// Handle only GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(["status" => "error", "message" => "Invalid request method. Use GET."]);
    exit;
}

// Prepare SQL statement to fetch the latest contact numbers
// ORDER BY id DESC and LIMIT 1 ensures you get the most recent entry
$stmt = $conn->prepare("SELECT transport, admin FROM admin_contacts ORDER BY id DESC LIMIT 1");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Database query failed."]);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch the single row
    $contacts = $result->fetch_assoc();

    // ✅ Return the numbers within a 'data' key as the app expects
    echo json_encode([
        "status" => "success",
        "data" => [
            "transport" => $contacts['transport'],
            "admin" => $contacts['admin']
        ]
    ]);
} else {
    // Return an error if no contacts are found in the table
    echo json_encode(["status" => "error", "message" => "No contacts found"]);
}

$stmt->close();
$conn->close();
?>