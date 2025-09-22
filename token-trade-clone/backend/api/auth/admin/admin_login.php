<?php
// admin_login.php
header("Content-Type: application/json");
// header("Access-Control-Allow-Origin: *");
// header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
// header("Access-Control-Allow-Methods: POST, OPTIONS");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once "db.php"; // your DB connection ($conn = new mysqli(...))

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Email and password are required"]);
    exit();
}

// Prepare SQL query
// $stmt = $conn->prepare("SELECT id, full_name, email, password_hash, role FROM admin_users WHERE email = ? LIMIT 1");
// $stmt->bind_param("s", $email);
$stmt = $conn->prepare("SELECT id, full_name, email, password_hash, role FROM admin_users WHERE email = ? LIMIT 1");

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]);
    exit();
}

$stmt->bind_param("s", $email);

$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(["success" => false, "message" => "Invalid email or password"]);
    exit();
}

// Verify password
if (!password_verify($password, $user["password_hash"])) {
    echo json_encode(["success" => false, "message" => "Invalid email or password"]);
    exit();
}

// Generate session token
$session_token = bin2hex(random_bytes(32));

// Store token in DB
$update = $conn->prepare("UPDATE admin_users SET session_token = ? WHERE id = ?");
$update->bind_param("si", $session_token, $user["id"]);
$update->execute();

// Success response
echo json_encode([
    "success" => true,
    "message" => "Login successful",
    "user" => [
        "id" => $user["id"],
        "email" => $user["email"],
        "full_name" => $user["full_name"],
        "role" => $user["role"]
    ],
    "session_token" => $session_token
]);
