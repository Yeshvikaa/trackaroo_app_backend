<?php
include 'includes/config.php';
include 'includes/send_email2.php';
header('Content-Type: application/json');

// ✅ Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// Get JSON input from scanner
$data = json_decode(file_get_contents("php://input"), true);
$student_id = trim($data['student_id'] ?? '');
$status     = trim($data['status'] ?? ''); // boarded or departed

if (!$student_id || !$status) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// 1️⃣ Check if student exists in student_signup
$stmt = $conn->prepare("SELECT student_id, name, grade, route_number FROM student_signup WHERE student_id=?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Student not registered"]);
    exit;
}

$student = $result->fetch_assoc();
$student_name = $student['name'];
$grade = $student['grade'];
$route_number = $student['route_number'];

// 2️⃣ Get bus number from driver_navigation (latest bus info)
$stmt2 = $conn->prepare("SELECT bus_number FROM driver_navigation WHERE route_number=? ORDER BY id DESC LIMIT 1");
$stmt2->bind_param("s", $route_number);
$stmt2->execute();
$result2 = $stmt2->get_result();
$bus_number = ($result2->num_rows > 0) ? $result2->fetch_assoc()['bus_number'] : 'N/A';

// 3️⃣ Insert attendance log
$stmt3 = $conn->prepare("INSERT INTO attendance_log(student_id, student_name, status, bus_number, timestamp) VALUES(?,?,?,?,NOW())");
$stmt3->bind_param("ssss", $student_id, $student_name, $status, $bus_number);
$stmt3->execute();

// --- MODIFIED LOGIC: Always return success after logging attendance ---
// Set an initial successful response.
$response = ["status" => "success", "message" => "Attendance logged successfully."];
$email_sent = false;

// 4️⃣ Get parent email using student_id directly
$stmt4 = $conn->prepare("SELECT parent_email FROM parent_signup WHERE student_id=?");
$stmt4->bind_param("s", $student_id);
$stmt4->execute();
$result4 = $stmt4->get_result();

if ($result4->num_rows > 0) {
    $parent_email = $result4->fetch_assoc()['parent_email'];
    $subject = "Student $status Notification";
    $body = "Hello Parent,<br><br>
            Your child <b>$student_name</b> (ID: $student_id, Grade: $grade) has <b>$status</b> the bus <b>$bus_number</b>.<br><br>
            Regards,<br>School Admin";

    // Attempt to send the email
    if (sendEmail2($parent_email, $subject, $body)) {
        $response["message"] = "Attendance logged. Email sent to parent.";
        $response["parent_email"] = $parent_email;
        $email_sent = true;
    } else {
        $response["message"] = "Attendance logged. Failed to send email to parent.";
    }
} else {
    $response["message"] = "Attendance logged. No parent email found.";
}

// Echo the final response
echo json_encode($response);
?>