<?php
// Turn off error display for clean JSON responses
ini_set('display_errors', 0);
error_reporting(0);

// Handle CORS and preflight
// header("Access-Control-Allow-Origin: *");
// header("Content-Type: application/json; charset=UTF-8");
// header("Access-Control-Allow-Methods: GET, OPTIONS");
// header("Access-Control-Max-Age: 3600");
// header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../../config/database.php';
include_once '../../models/User.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

if ($db == null) {
    http_response_code(500);
    echo json_encode(array("message" => "Database connection failed."));
    exit();
}

// Initialize user object
$user = new User($db);

// Get Authorization header
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

if (!$authHeader) {
    http_response_code(401);
    echo json_encode(array("message" => "Authorization token required."));
    exit();
}

// Extract token (Bearer <token>)
$token = str_replace('Bearer ', '', $authHeader);

// Validate session using your existing method
if ($user->validateSession($token)) {
    http_response_code(200);
    echo json_encode([
        "message" => "User retrieved successfully.",
        "user" => $user->getProfile()
    ]);
} else {
    http_response_code(401);
    echo json_encode(["message" => "Invalid or expired session token."]);
}
?>
