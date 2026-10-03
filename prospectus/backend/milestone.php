<?php

require __DIR__ . '/common.php';
post_only();
$id = signed_in_student();

$specialization = $_POST['specialization'] ?? '';
if (!in_array($specialization, ['DD', 'AP'], true)) fail('Choose a specialization.');

$allowedTypes = [
    'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp',
    'image/gif'  => 'gif', 'application/pdf' => 'pdf',
];
$folder = __DIR__ . '/../uploads/' . $id;
if (!is_dir($folder)) mkdir($folder, 0755, true);

function save_upload($field, $label, $folder, $studentId, $allowedTypes) {
    $file = $_FILES[$field] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) fail("Choose a file for: $label.");
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > 5 * 1024 * 1024) {
        fail("$label is too large. Each file must be 5 MB or smaller.");
    }
    if ($file['error'] !== UPLOAD_ERR_OK) fail("Could not upload: $label.");

    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowedTypes[$type])) fail("$label must be a JPG, PNG, WEBP, GIF or PDF file.");

    $name = $field . '_' . bin2hex(random_bytes(8)) . '.' . $allowedTypes[$type];
    if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $name)) fail('Could not save the file.', 500);
    return 'uploads/' . $studentId . '/' . $name;
}

$certificate = save_upload('certificate', 'Certificate of ACT Graduation', $folder, $id, $allowedTypes);
$award       = save_upload('award', 'Award / Certification Proof', $folder, $id, $allowedTypes);

$stmt = db()->prepare('SELECT certificate_path, award_path FROM milestones WHERE student_id = ?');
$stmt->execute([$id]);
$old = $stmt->fetch();

$stmt = db()->prepare(
    'INSERT INTO milestones (student_id, certificate_path, award_path) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE certificate_path = VALUES(certificate_path), award_path = VALUES(award_path)'
);
$stmt->execute([$id, $certificate, $award]);

$stmt = db()->prepare('UPDATE students SET specialization = ? WHERE student_id = ?');
$stmt->execute([$specialization, $id]);

if ($old) {
    foreach ($old as $path) {
        $full = __DIR__ . '/../' . $path;
        if (strpos($path, 'uploads/' . $id . '/') === 0 && is_file($full)) unlink($full);
    }
}

send(['certificate_path' => $certificate, 'award_path' => $award]);
