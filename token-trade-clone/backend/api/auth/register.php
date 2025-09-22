<?php
// Turn off error display for clean JSON responses
ini_set('display_errors', 0);
error_reporting(0);

// header("Access-Control-Allow-Origin: *");
// header("Content-Type: application/json; charset=UTF-8");
// // header("Access-Control-Allow-Methods: POST, OPTIONS");
// header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json; charset=UTF-8');

// header("Access-Control-Max-Age: 3600");
// header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../../config/database.php';
include_once '../../models/User.php';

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
if(empty($data->email) || empty($data->password) || empty($data->full_name)) {
    http_response_code(400);
    echo json_encode(array("message" => "Email, password, and full name are required."));
    exit();
}

// Validate email format
if(!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid email format."));
    exit();
}

// Validate password strength
if(strlen($data->password) < 6) {
    http_response_code(400);
    echo json_encode(array("message" => "Password must be at least 6 characters long."));
    exit();
}

// Set user properties
$user->email = $data->email;
$user->password_hash = $data->password; // Will be hashed in the model
$user->full_name = $data->full_name;
$user->phone = isset($data->phone) ? $data->phone : null;
$user->country = isset($data->country) ? $data->country : null;
$user->balance = 100.00; // Welcome bonus

// Check if email already exists
if($user->emailExists()) {
    http_response_code(400);
    echo json_encode(array("message" => "Email already exists."));
    exit();
}

// Attempt to register user
if($user->register()) {
    // Create session
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    $session_token = $user->createSession($ip_address, $user_agent);

    if($session_token) {
        http_response_code(201);
        echo json_encode(array(
            "message" => "User registered successfully.",
            "user" => $user->getProfile(),
            "session_token" => $session_token
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "User registered but session creation failed."));
    }
} else {
    http_response_code(500);
    echo json_encode(array("message" => "Unable to register user."));
}
?>
