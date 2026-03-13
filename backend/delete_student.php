<?php
// METHOD: DELETE
// BODY (JSON): {"student_id":1}
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Use DELETE method."]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$id   = 0;

if (isset($data['student_id'])) {
    $id = (int)$data['student_id'];
} elseif (isset($_GET['student_id'])) {
    $id = (int)$_GET['student_id'];
}

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "A valid student_id is required."]);
    exit();
}

$stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows === 0) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "No student found with that ID."]);
    } else {
        echo json_encode(["success" => true, "message" => "Student deleted successfully."]);
    }
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Delete failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>