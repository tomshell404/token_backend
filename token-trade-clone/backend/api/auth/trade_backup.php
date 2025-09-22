<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$method = $_SERVER['REQUEST_METHOD'];

$mysqli = new mysqli("localhost", "root", "", "token_trade_admin");

if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}

if ($method === "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $user_id = intval($input["user_id"]);
    $symbol = $mysqli->real_escape_string($input["symbol"]);
    $type = $mysqli->real_escape_string($input["type"]);
    $amount = floatval($input["amount"]);
    $entry_price = floatval($input["entry_price"]);
    $current_price = floatval($input["current_price"]);
    $duration = intval($input["duration"]);
    $status = $mysqli->real_escape_string($input["status"]);
    $start_time = $mysqli->real_escape_string($input["start_time"]);
    $is_auto_trade = isset($input["is_auto_trade"]) && $input["is_auto_trade"] ? 1 : 0;

    // default values for new trades
    $end_time = null;
    $profit = 0;
    $profit_percentage = 0;

    $stmt = $mysqli->prepare("
        INSERT INTO trades 
        (user_id, symbol, type, amount, entry_price, current_price, duration, status, start_time, end_time, profit, profit_percentage, is_auto_trade)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "issidddsssddi", 
        $user_id, 
        $symbol, 
        $type, 
        $amount, 
        $entry_price, 
        $current_price, 
        $duration, 
        $status, 
        $start_time, 
        $end_time, 
        $profit, 
        $profit_percentage, 
        $is_auto_trade
    );

    if ($stmt->execute()) {
        echo json_encode(["id" => $stmt->insert_id, "message" => "Trade created"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to create trade", "details" => $stmt->error]);
    }

    $stmt->close();
    $mysqli->close();
}
