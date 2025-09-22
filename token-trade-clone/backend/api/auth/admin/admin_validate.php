<?php
// admin_validate.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$session_token = $data["session_token"] ?? "";

if (empty($session_token)) {
    echo json_encode(["success" => false, "message" => "No session token provided"]);
    exit();
}

// Lookup session
$stmt = $conn->prepare("SELECT id, email, role FROM admin_users WHERE session_token = ? LIMIT 1");
$stmt->bind_param("s", $session_token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Invalid or expired session"]);
    exit();
}

$user = $result->fetch_assoc();

echo json_encode([
    "success" => true,
    "user" => $user
]);
