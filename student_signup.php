<?php
include 'includes/config.php'; // Adjust path if needed
header('Content-Type: application/json');

// Decode JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Extract fields safely
$student_id = isset($data['student_id']) ? trim($data['student_id']) : '';
$name       = isset($data['name']) ? trim($data['name']) : '';
$age        = isset($data['age']) ? intval($data['age']) : 0;
$grade      = isset($data['grade']) ? trim($data['grade']) : '';
$school     = isset($data['school']) ? trim($data['school']) : '';
$address    = isset($data['address']) ? trim($data['address']) : '';

// Validate
if (empty($student_id) || empty($name) || $age <= 0 || empty($grade) || empty($school) || empty($address)) {
    echo json_encode(["status"=>"error","message"=>"Please fill all required fields"]);
    exit;
}

// Insert into database
$sql  = "INSERT INTO student_signup (student_id, name, age, grade, school, address)
         VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisss", $student_id, $name, $age, $grade, $school, $address);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success","message"=>"Signup successful"]);
} else {
    echo json_encode(["status"=>"error","message"=>"Insert failed: ".$stmt->error]);
}

$stmt->close();
$conn->close();
?>
