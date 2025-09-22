<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);
$user_id = 1;

$stmt = $pdo->prepare("INSERT INTO deposits_withdrawals (user_id, type, amount, currency, screenshot) 
                       VALUES (?, 'deposit', ?, ?, ?)");
$stmt->execute([$user_id, $data['amount'], $data['currency'], $data['screenshot'] ?? null]);

$id = $pdo->lastInsertId();
$stmt = $pdo->prepare("SELECT * FROM deposits_withdrawals WHERE id = ?");
$stmt->execute([$id]);
$deposit = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($deposit);
