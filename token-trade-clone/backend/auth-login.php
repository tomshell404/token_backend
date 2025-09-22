<?php
// Turn off error display for clean JSON responses
ini_set('display_errors', 0);
error_reporting(0);

// header("Access-Control-Allow-Origin: *");
// header("Content-Type: application/json; charset=UTF-8");
// header("Access-Control-Allow-Methods: POST, OPTIONS");
// header("Access-Control-Max-Age: 3600");
// header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Handle different request methods for testing
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // For testing - return info about required fields
    http_response_code(200);
    echo json_encode(array(
        "message" => "Login API ready. Use POST with email and password.",
        "method" => "POST",
        "required_fields" => ["email", "password"],
        "endpoint" => "auth-login.php"
    ));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed. Use POST."));
    exit();
}

include_once 'config/database.php';
include_once 'models/User.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

if($db == null) {
    http_response_code(500);
    echo json_encode(array("message" => "Database connection failed."));
    exit();
}

// Initialize user object
$user = new User($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate input
if(empty($data->email) || empty($data->password)) {
    http_response_code(400);
    echo json_encode(array("message" => "Email and password are required."));
    exit();
}

// Validate email format
if(!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid email format."));
    exit();
}

// Attempt to login
if($user->login($data->email, $data->password)) {
    // Create session
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    $session_token = $user->createSession($ip_address, $user_agent);

    if($session_token) {
        http_response_code(200);
        echo json_encode(array(
            "message" => "Login successful.",
            "user" => $user->getProfile(),
            "session_token" => $session_token
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Login successful but session creation failed."));
    }
} else {
    http_response_code(401);
    echo json_encode(array("message" => "Invalid email or password."));
}
?>
