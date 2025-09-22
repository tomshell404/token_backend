<?php
header("Content-Type: application/json");

require_once "../../config/db.php";
include_once '../../models/User.php';

// header("Access-Control-Allow-Origin: *");
// header("Content-Type: application/json; charset=UTF-8");
// // header("Access-Control-Allow-Methods: POST, OPTIONS");
// header("Access-Control-Allow-Origin: *");

// header("Access-Control-Max-Age: 3600");
// header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");



// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$user_id = 1;

$stmt = $pdo->prepare("INSERT INTO trades (user_id, symbol, type, amount, entry_price, current_price, duration, is_auto_trade) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $user_id,
    $data['symbol'],
    $data['type'],
    $data['amount'],
    $data['currentPrice'],
    $data['currentPrice'],
    $data['duration'],
    $data['isAutoTrade'] ? 1 : 0
]);

$trade_id = $pdo->lastInsertId();
$stmt = $pdo->prepare("SELECT * FROM trades WHERE id = ?");
$stmt->execute([$trade_id]);
$trade = $stmt->fetch(PDO::FETCH_ASSOC);

// echo json_encode($trade);
echo json_encode(array("message" => "Login successful but session creation failed."));
