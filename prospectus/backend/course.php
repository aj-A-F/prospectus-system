<?php
require_once __DIR__ . "/../config.php";

// ?track=DD or ?track=AP returns COMMON courses plus that track's electives.
// No ?track param returns everything.
$track = $_GET['track'] ?? null;

if ($track) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE track = 'COMMON' OR track = ?
                            ORDER BY year_level, FIELD(term,'1st Semester','2nd Semester','Summer')");
    $stmt->execute([$track]);
} else {
    $stmt = $pdo->query("SELECT * FROM courses
                          ORDER BY year_level, FIELD(term,'1st Semester','2nd Semester','Summer')");
}

echo json_encode($stmt->fetchAll());
