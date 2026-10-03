<?php

require __DIR__ . '/common.php';
$id = signed_in_student();

$stmt = db()->prepare('SELECT student_id, full_name, email, block, specialization FROM students WHERE student_id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) fail('Student not found.', 404);

$stmt = db()->prepare('SELECT certificate_path, award_path FROM milestones WHERE student_id = ?');
$stmt->execute([$id]);
$milestone = $stmt->fetch() ?: null;   // null means the milestone is not done yet

$stmt = db()->prepare('SELECT course_code, grade FROM grades WHERE student_id = ?');
$stmt->execute([$id]);

send(['student' => $student, 'milestone' => $milestone, 'courses' => $stmt->fetchAll()]);
