<?php
// header("Content-Type: application/json");

require_once "../../config/db.php";
header('Content-Type: application/json; charset=UTF-8');
// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['userId'])) {
    echo json_encode(["error" => "Missing required parameters"]);
    http_response_code(400);
    exit();
}

$userId = intval($data['userId']);

// Fetch current balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["error" => "User not found"]);
    http_response_code(404);
    exit();
}

$newBalance = $user['balance'];

/**
 * Case 1: Trade START → deduct amount only
 */
if (isset($data['amount']) && !isset($data['profit'])) {
    $amount = floatval($data['amount']);
    $newBalance -= $amount;
    if ($newBalance < 0) {
        echo json_encode(["error" => "Insufficient balance"]);
        http_response_code(400);
        exit();
    }
}

/**
 * Case 2: Trade COMPLETE (WIN) → restore amount + add profit
 *         (amount is optional, but if provided we add it back)
 */
if (isset($data['profit'])) {
    $profit = floatval($data['profit']);
    if (isset($data['amount'])) {
        $amount = floatval($data['amount']);
        $newBalance += ($amount + $profit); // ✅ restore amount + profit
    } else {
        $newBalance += $profit;
    }
}

// Update user's balance
$stmt = $pdo->prepare("UPDATE users SET balance = ? WHERE id = ?");
if ($stmt->execute([$newBalance, $userId])) {
    echo json_encode([
        "message" => "Balance updated successfully",
        "newBalance" => $newBalance
    ]);
} else {
    echo json_encode(["error" => "Failed to update balance"]);
    http_response_code(500);
}
