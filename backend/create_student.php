<?php
// METHOD: POST
// BODY (JSON): {"student_name":"...","email":"...","course":"...","phone":"..."}
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Use POST method."]);
    exit();
}

$data   = json_decode(file_get_contents("php://input"), true);
$name   = isset($data['student_name']) ? trim($data['student_name']) : '';
$email  = isset($data['email'])        ? trim($data['email'])        : '';
$course = isset($data['course'])       ? trim($data['course'])       : '';
$phone  = isset($data['phone'])        ? trim($data['phone'])        : '';

if (empty($name) || empty($email) || empty($course) || empty($phone)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "All fields are required."]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid email address."]);
    exit();
}

$stmt = $conn->prepare(
    "INSERT INTO students (student_name, email, course, phone) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $name, $email, $course, $phone);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode([
        "success"    => true,
        "message"    => "Student record created successfully.",
        "student_id" => $conn->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Insert failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>