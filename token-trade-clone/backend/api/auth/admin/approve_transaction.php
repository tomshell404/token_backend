<?php
include 'db.php'; // your DB connection

$id = $_POST['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing transaction ID']);
    exit;
}

// Fetch the transaction first
$stmt = $conn->prepare("SELECT user_id, type, amount, status FROM transactions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$transaction = $result->fetch_assoc();

if (!$transaction) {
    http_response_code(404);
    echo json_encode(['error' => 'Transaction not found']);
    exit;
}

if ($transaction['status'] !== 'pending') {
    http_response_code(400);
    echo json_encode(['error' => 'Transaction already processed']);
    exit;
}

$userId = $transaction['user_id'];
$amount = $transaction['amount'];
$type = $transaction['type'];

// Start transaction for atomicity
$conn->begin_transaction();

try {
    // 1️⃣ Update transaction status
    $stmt = $conn->prepare("UPDATE transactions SET status='completed', updated_at=NOW() WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // 2️⃣ Update user balance
    if ($type === 'deposit') {
        $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id=?");
    } elseif ($type === 'withdrawal') {
        $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id=?"); 
        // Your withdrawal amounts are stored negative, so adding works
    } else {
        $stmt = null; // other types: trade, fee, etc. – no balance change
    }

    if ($stmt) {
        $stmt->bind_param("di", $amount, $userId);
        $stmt->execute();
    }

    $conn->commit();

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['error' => 'Failed to approve transaction', 'details' => $e->getMessage()]);
}
