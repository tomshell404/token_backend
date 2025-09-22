<?php
// admin_logout.php
header("Content-Type: application/json");
// header("Access-Control-Allow-Origin: *");
// header("Access-Control-Allow-Headers: Content-Type");

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$session_token = $data["session_token"] ?? "";

if (empty($session_token)) {
    echo json_encode(["success" => false, "message" => "No session token provided"]);
    exit();
}

// Clear session token in DB
$stmt = $conn->prepare("UPDATE admin_users SET session_token = NULL WHERE session_token = ?");
$stmt->bind_param("s", $session_token);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(["success" => true, "message" => "Logout successful"]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid session token"]);
}
