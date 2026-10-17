<?php

require __DIR__ . '/../config.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
header('Content-Type: application/json; charset=utf-8');

function send($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function fail($message, $status = 400) {
    send(['error' => $message], $status);
}

set_exception_handler(function ($e) {
    error_log($e->getMessage());
    fail('Server error. Please try again.', 500);
});

function db() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            fail('Cannot connect to the database. Check backend/config.php.', 500);
        }
    }
    return $pdo;
}

function post_only() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        fail('Method not allowed.', 405);
    }
}

// Reads the JSON the page sends in the request body.
function json_input() {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

// Returns the signed-in student number. The student number sent by the page is
// ignored on purpose, so one student cannot read or change another's data.
function signed_in_student() {
    if (empty($_SESSION['student_id'])) {
        fail('Please sign in again.', 401);
    }
    return $_SESSION['student_id'];
}
