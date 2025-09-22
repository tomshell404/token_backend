<?php
// update_trade.php
require 'db.php';

$trade_id = $_POST['trade_id'];
$outcome = $_POST['outcome']; // 'won' or 'lost'
$profit = $_POST['profit'];   // decimal

// Fetch trade
$stmt = $pdo->prepare("SELECT * FROM trades WHERE id=?");
$stmt->execute([$trade_id]);
$trade = $stmt->fetch();

if (!$trade) exit(json_encode(['error'=>'Trade not found']));

$user_id = $trade['user_id'];

// Update trade and user balance
if ($outcome === 'won') {
    $stmt = $pdo->prepare("UPDATE trades SET status='won', profit=? WHERE id=?");
    $stmt->execute([$profit, $trade_id]);

    $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id=?");
    $stmt->execute([$profit, $user_id]);
} else if ($outcome === 'lost') {
    $stmt = $pdo->prepare("UPDATE trades SET status='lost', profit=0 WHERE id=?");
    $stmt->execute([$trade_id]);
}

echo json_encode(['success'=>true]);
