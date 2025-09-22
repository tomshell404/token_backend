<?php
// Turn off error display for clean JSON
ini_set('display_errors', 0);
error_reporting(0);

// header("Access-Control-Allow-Origin: *");
// header("Content-Type: application/json; charset=UTF-8");
// header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json; charset=UTF-8');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../../config/database.php';
include_once '../../models/User.php';

// Get DB connection
$database = new Database();
$db = $database->getConnection();
if(!$db) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed."]);
    exit();
}

// Get Authorization header
$headers = apache_request_headers();
$authHeader = $headers['Authorization'] ?? '';
if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    http_response_code(401);
    echo json_encode(["message" => "Authorization token required."]);
    exit();
}

$token = $matches[1];
$user = new User($db);

if ($user->validateSession($token)) {
    http_response_code(200);
    echo json_encode([
        "user" => $user->getProfile()
    ]);
} else {
    http_response_code(401);
    echo json_encode(["message" => "Invalid or expired session."]);
}
?>
