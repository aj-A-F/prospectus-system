<?php
// Page sends: { student_id, course_code, grade }   (an empty grade removes it)
require __DIR__ . '/common.php';
post_only();
$id = signed_in_student();

$in    = json_input();
$code  = trim($in['course_code'] ?? '');
$grade = strtoupper(trim($in['grade'] ?? ''));

$validGrades = ['1.00','1.25','1.50','1.75','2.00','2.25','2.50','2.75','3.00','4.00','5.00','INC','DRP'];

if (!preg_match('/^[A-Za-z0-9]{2,20}$/', $code)) fail('Invalid course code.');

if ($grade === '') {
    $stmt = db()->prepare('DELETE FROM grades WHERE student_id = ? AND course_code = ?');
    $stmt->execute([$id, $code]);
    send(['ok' => true]);
}

if (!in_array($grade, $validGrades, true)) fail('Invalid grade.');

// Insert the grade, or update it if this course already has one.
$stmt = db()->prepare(
    'INSERT INTO grades (student_id, course_code, grade) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE grade = VALUES(grade)'
);
$stmt->execute([$id, $code, $grade]);

send(['ok' => true]);
