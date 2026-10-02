<?php
require_once __DIR__ . "/../config.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $student_id = $_GET['student_id'] ?? '';
    $stmt = $pdo->prepare("SELECT m.*, s.specialization FROM milestones m
                            JOIN students s ON s.student_id = m.student_id
                            WHERE m.student_id = ?");
    $stmt->execute([$student_id]);
    $row = $stmt->fetch();
    echo json_encode($row ?: ["completed" => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sent as multipart/form-data, not JSON, because it carries files.
    $student_id     = $_POST['student_id'] ?? '';
    $specialization = $_POST['specialization'] ?? ''; // 'DD' or 'AP'

    if (!$student_id || !in_array($specialization, ['DD','AP'])
        || empty($_FILES['certificate']) || empty($_FILES['award'])) {
        http_response_code(400);
        echo json_encode(["error" => "student_id, specialization, certificate, and award are all required"]);
        exit;
    }

    $uploadDir = __DIR__ . "/../uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    function save_upload($file, $prefix, $dir) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $safeName = $prefix . "_" . time() . "." . preg_replace('/[^a-zA-Z0-9]/', '', $ext);
        move_uploaded_file($file['tmp_name'], $dir . $safeName);
        return "uploads/" . $safeName;
    }

    $certPath  = save_upload($_FILES['certificate'], $student_id . "_cert", $uploadDir);
    $awardPath = save_upload($_FILES['award'], $student_id . "_award", $uploadDir);

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE students SET specialization = ? WHERE student_id = ?")
        ->execute([$specialization, $student_id]);
    $pdo->prepare("INSERT INTO milestones (student_id, certificate_path, award_path, specialization)
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE certificate_path = VALUES(certificate_path),
                                            award_path = VALUES(award_path),
                                            specialization = VALUES(specialization)")
        ->execute([$student_id, $certPath, $awardPath, $specialization]);
    $pdo->commit();

    echo json_encode(["success" => true, "certificate_path" => $certPath, "award_path" => $awardPath]);
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);
