<?php
require 'db.php';

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();

foreach ($users as $user) {
    $trade_amount = 10; // fixed or dynamic
    if ($user['balance'] < $trade_amount) continue;

    // Simple random outcome
    $win = rand(0,1) === 1;
    $profit = $win ? $trade_amount * 1.8 : 0;

    // Insert trade
    $stmt = $pdo->prepare("INSERT INTO trades (user_id, symbol, type, amount, entry_price, status, profit) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $user['id'],
        'BTCUSD',         // example
        $win ? 'long' : 'short',
        $trade_amount,
        50000,            // entry price example
        $win ? 'won' : 'lost',
        $profit
    ]);

    // Update user balance if win
    if ($win) {
        $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id=?");
        $stmt->execute([$profit, $user['id']]);
    }
}

echo json_encode(['success'=>true]);
