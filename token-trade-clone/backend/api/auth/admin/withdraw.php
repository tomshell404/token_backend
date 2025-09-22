<?php
// backend/api/auth/admin/withdraw.php

// --- Enable error reporting ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// --- Database connection ---
require_once __DIR__ . "/../db.php"; // adjust path if needed

// --- Read JSON body ---
$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON body"]);
    exit();
}

$userId = intval($data["user_id"] ?? 0);
$amount = -abs(floatval($data["amount"] ?? 0)); // always negative for withdrawal
$currency = $mysqli->real_escape_string($data["currency"] ?? '');
$address = $mysqli->real_escape_string($data["address"] ?? '');
$status = $mysqli->real_escape_string($data["status"] ?? 'pending');
$description = $mysqli->real_escape_string($data["description"] ?? ("User withdrawal request to " . $address));
$txHash = bin2hex(random_bytes(16)); // unique transaction hash

// --- Check if user exists ---
$userCheck = $mysqli->query("SELECT id FROM users WHERE id = $userId");
if (!$userCheck || $userCheck->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid user_id", "details" => "User with ID $userId does not exist"]);
    exit();
}

// --- Insert withdrawal ---
$stmt = $mysqli->prepare("
    INSERT INTO transactions 
    (user_id, type, amount, currency, status, tx_hash, address, description, admin_notes, created_at, updated_at)
    VALUES (?, 'withdrawal', ?, ?, ?, ?, ?, ?, NULL, NOW(), NOW())
");

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["error" => "Prepare failed", "details" => $mysqli->error]);
    exit();
}

$stmt->bind_param("idsssss", $userId, $amount, $currency, $status, $txHash, $address, $description);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(["error" => "Withdrawal insert failed", "details" => $stmt->error]);
    exit();
}

$id = $stmt->insert_id;
$row = $mysqli->query("SELECT * FROM transactions WHERE id = $id")->fetch_assoc();

// Response
echo json_encode([
    "id" => $row["id"],
    "type" => $row["type"],
    "amount" => (float)$row["amount"],
    "currency" => $row["currency"],
    "status" => $row["status"],
    "txHash" => $row["tx_hash"],
    "description" => $row["description"],
    "address" => $row["address"],
    "createdAt" => $row["created_at"],
    "completedAt" => $row["completed_at"],
    "updatedAt" => $row["updated_at"],
]);
