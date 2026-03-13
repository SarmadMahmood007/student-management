<?php
// METHOD: GET
// Returns all students as JSON
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Use GET method."]);
    exit();
}

$result = $conn->query("SELECT * FROM students ORDER BY created_at DESC");

if ($result === false) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Query failed: " . $conn->error]);
    exit();
}

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode([
    "success"  => true,
    "count"    => count($students),
    "students" => $students
]);

$conn->close();
?>