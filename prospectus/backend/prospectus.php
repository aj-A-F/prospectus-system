<?php
require_once __DIR__ . "/../config.php";

$student_id = $_GET['student_id'] ?? '';
if (!$student_id) {
    http_response_code(400);
    echo json_encode(["error" => "student_id is required"]);
    exit;
}

$stu = $pdo->prepare("SELECT student_id, full_name, block, specialization FROM students WHERE student_id = ?");
$stu->execute([$student_id]);
$student = $stu->fetch();
if (!$student) { http_response_code(404); echo json_encode(["error" => "Student not found"]); exit; }

// Courses visible to this student: all COMMON courses, plus their track's electives once chosen.
$track = $student['specialization'];
$courseStmt = $pdo->prepare(
    "SELECT * FROM courses WHERE track = 'COMMON' OR track = ?
     ORDER BY year_level, FIELD(term,'1st Semester','2nd Semester','Summer')"
);
$courseStmt->execute([$track ?: '__none__']);
$courses = $courseStmt->fetchAll();

$gradeStmt = $pdo->prepare("SELECT course_code, grade FROM grades WHERE student_id = ?");
$gradeStmt->execute([$student_id]);
$grades = array_column($gradeStmt->fetchAll(), 'grade', 'course_code');

$totalUnits = 0; $totalPoints = 0;
foreach ($courses as &$c) {
    $g = $grades[$c['course_code']] ?? null;
    $c['grade'] = $g;
    if ($g !== null && is_numeric($g)) {
        $totalUnits  += $c['units'];
        $totalPoints += $c['units'] * $g;
    }
}
unset($c);

$msStmt = $pdo->prepare("SELECT certificate_path, award_path, completed_at FROM milestones WHERE student_id = ?");
$msStmt->execute([$student_id]);
$milestone = $msStmt->fetch();

echo json_encode([
    "student"   => $student,
    "gwa"       => $totalUnits > 0 ? round($totalPoints / $totalUnits, 2) : null,
    "milestone" => $milestone ?: null,
    "courses"   => $courses,
]);
