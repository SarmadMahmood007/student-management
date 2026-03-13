<?php
// METHOD: PUT
// BODY (JSON): {"student_id":1,"student_name":"...","email":"...","course":"...","phone":"..."}
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Use PUT method."]);
    exit();
}

$data   = json_decode(file_get_contents("php://input"), true);
$id     = isset($data['student_id'])   ? (int)$data['student_id']   : 0;
$name   = isset($data['student_name']) ? trim($data['student_name']) : '';
$email  = isset($data['email'])        ? trim($data['email'])        : '';
$course = isset($data['course'])       ? trim($data['course'])       : '';
$phone  = isset($data['phone'])        ? trim($data['phone'])        : '';

if ($id <= 0 || empty($name) || empty($email) || empty($course) || empty($phone)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "All fields including student_id are required."]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid email address."]);
    exit();
}

$stmt = $conn->prepare(
    "UPDATE students SET student_name=?, email=?, course=?, phone=? WHERE student_id=?"
);
$stmt->bind_param("ssssi", $name, $email, $course, $phone, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows === 0) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "No student found with that ID."]);
    } else {
        echo json_encode(["success" => true, "message" => "Student updated successfully."]);
    }
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Update failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>