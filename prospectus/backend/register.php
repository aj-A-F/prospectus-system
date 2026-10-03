<?php
// Page sends: { student_id, full_name, email, password, block }
require __DIR__ . '/common.php';
post_only();

$in    = json_input();
$id    = trim($in['student_id'] ?? '');
$name  = trim($in['full_name'] ?? '');
$email = trim($in['email'] ?? '');
$block = trim($in['block'] ?? '');
$pass  = $in['password'] ?? '';

if (!preg_match('/^[A-Za-z0-9-]{3,20}$/', $id)) fail('Student number must be 3 to 20 letters, numbers or dashes.');
if ($name === '' || mb_strlen($name) > 100)      fail('Enter your full name.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL))  fail('Enter a valid email address.');
if ($block === '' || mb_strlen($block) > 20)     fail('Enter your block.');
if (strlen($pass) < 6)                           fail('Password must be at least 6 characters.');

$check = db()->prepare('SELECT 1 FROM students WHERE student_id = ?');
$check->execute([$id]);
if ($check->fetch()) fail('That student number is already registered.', 409);

$insert = db()->prepare(
    'INSERT INTO students (student_id, full_name, email, block, password_hash) VALUES (?, ?, ?, ?, ?)'
);
$insert->execute([$id, $name, $email, $block, password_hash($pass, PASSWORD_DEFAULT)]);

send(['ok' => true], 201);
