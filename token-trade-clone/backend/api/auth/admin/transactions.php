<?php
// backend/api/auth/admin/transactions.php

// --- Enable error reporting (dev only, remove in prod) ---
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
// --- Database connection ---
require_once "db.php"; // make sure db.php defines $mysqli

// Helper: map DB -> frontend format
function mapTransaction($row) {
    return [
        "id" => $row["id"],
        "type" => $row["type"], // deposit | withdrawal | fee | trade
        "amount" => (float)$row["amount"],
        "currency" => $row["currency"],
        "status" => $row["status"],
        "txHash" => $row["tx_hash"] ?? null,
        "description" => $row["description"] ?? null,
        "address" => $row["address"] ?? null,
        "createdAt" => $row["created_at"],
        "completedAt" => $row["completed_at"],
        "updatedAt" => $row["updated_at"],
    ];
}

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET['action'] ?? '';

// --- POST /admin/transactions.php?action=deposit ---
if ($method === "POST" && $action === "deposit") {
    $data = json_decode(file_get_contents("php://input"), true);

    $userId = intval($data["user_id"]);
    $amount = floatval($data["amount"]);
    $currency = $mysqli->real_escape_string($data["currency"] ?? 'USDT');
    $description = $mysqli->real_escape_string($data["description"] ?? "User deposit request");

    // Check if user exists
    $userCheck = $mysqli->query("SELECT id FROM users WHERE id = $userId");
    if (!$userCheck || $userCheck->num_rows === 0) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid user_id"]);
        exit();
    }

    $stmt = $mysqli->prepare("
        INSERT INTO transactions 
        (user_id, type, amount, currency, status, description, created_at, updated_at)
        VALUES (?, 'deposit', ?, ?, 'pending', ?, NOW(), NOW())
    ");
    $stmt->bind_param("idss", $userId, $amount, $currency, $description);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(["error" => "Deposit insert failed", "details" => $stmt->error]);
        exit();
    }

    $id = $stmt->insert_id;
    $row = $mysqli->query("SELECT * FROM transactions WHERE id = $id")->fetch_assoc();
    echo json_encode(mapTransaction($row));
    exit();
}

// --- POST /admin/transactions.php?action=withdraw ---
if ($method === "POST" && $action === "withdraw") {
    $data = json_decode(file_get_contents("php://input"), true);

    $userId = intval($data["user_id"]);
    $amount = -abs(floatval($data["amount"])); // withdrawals are negative
    $currency = $mysqli->real_escape_string($data["currency"] ?? 'USDT');
    $address = $mysqli->real_escape_string($data["address"] ?? '');
    $status = $mysqli->real_escape_string($data["status"] ?? 'pending');
    $description = $mysqli->real_escape_string($data["description"] ?? "User withdrawal request");
    $txHash = bin2hex(random_bytes(16));

    // Check if user exists
    $userCheck = $mysqli->query("SELECT id FROM users WHERE id = $userId");
    if (!$userCheck || $userCheck->num_rows === 0) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid user_id"]);
        exit();
    }

    $stmt = $mysqli->prepare("
        INSERT INTO transactions 
        (user_id, type, amount, currency, status, tx_hash, address, description, admin_notes, created_at, updated_at)
        VALUES (?, 'withdrawal', ?, ?, ?, ?, ?, ?, NULL, NOW(), NOW())
    ");
    $stmt->bind_param("idsssss", $userId, $amount, $currency, $status, $txHash, $address, $description);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(["error" => "Withdrawal insert failed", "details" => $stmt->error]);
        exit();
    }

    $id = $stmt->insert_id;
    $row = $mysqli->query("SELECT * FROM transactions WHERE id = $id")->fetch_assoc();
    echo json_encode(mapTransaction($row));
    exit();
}

// --- GET /admin/transactions.php?user_id=151 ---
if ($method === "GET") {
    $userId = intval($_GET["user_id"] ?? 0);

    $result = $mysqli->query("
        SELECT * FROM transactions 
        WHERE user_id = $userId 
        ORDER BY created_at DESC
    ");

    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = mapTransaction($row);
    }

    echo json_encode($transactions);
    exit();
}

// If nothing matches
http_response_code(404);
echo json_encode(["error" => "Endpoint not found"]);
