<?php
// ---- Edit these three if your XAMPP setup differs ----
$DB_HOST = "localhost";
$DB_NAME = "ascot_prospectus";
$DB_USER = "root";
$DB_PASS = "";   // default XAMPP MySQL password is empty

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // fine for local dev; tighten for production
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $e->getMessage()]);
    exit;
}

function json_input() {
    return json_decode(file_get_contents("php://input"), true) ?? [];
}
