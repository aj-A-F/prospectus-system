<?php
require_once __DIR__ . "/../config.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $student_id = $_GET['student_id'] ?? '';
    $stmt = $pdo->prepare("SELECT course_code, grade FROM grades WHERE student_id = ?");
    $stmt->execute([$student_id]);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_input();
    $student_id  = $in['student_id']  ?? '';
    $course_code = $in['course_code'] ?? '';
    $grade       = $in['grade']       ?? '';

    $valid = ["1.00","1.25","1.50","1.75","2.00","2.25","2.50","2.75","3.00","4.00","5.00","INC","DRP"];
    if (!$student_id || !$course_code || !in_array($grade, $valid)) {
        http_response_code(400);
        echo json_encode(["error" => "student_id, course_code, and a valid grade are required"]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO grades (student_id, course_code, grade) VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE grade = VALUES(grade)");
    $stmt->execute([$student_id, $course_code, $grade]);
    echo json_encode(["success" => true]);
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);
