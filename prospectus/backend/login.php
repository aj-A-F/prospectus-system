<?php
// Page sends: { student_id, password }
// Page expects: { student: { student_id, specialization } }
require __DIR__ . '/common.php';
post_only();

$in   = json_input();
$id   = trim($in['student_id'] ?? '');
$pass = $in['password'] ?? '';

$stmt = db()->prepare('SELECT student_id, password_hash, specialization FROM students WHERE student_id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student || !password_verify($pass, $student['password_hash'])) {
    fail('Wrong student number or password.', 401);
}

session_regenerate_id(true);
$_SESSION['student_id'] = $student['student_id'];

send(['student' => [
    'student_id'     => $student['student_id'],
    'specialization' => $student['specialization'],
]]);
