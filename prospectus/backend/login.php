<?php
require_once __DIR__ . "/../config.php";

$in = json_input();
$student_id = trim($in['student_id'] ?? '');
$password   = $in['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student || !password_verify($password, $student['password_hash'])) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid student number or password"]);
    exit;
}

unset($student['password_hash']);
echo json_encode(["success" => true, "student" => $student]);
