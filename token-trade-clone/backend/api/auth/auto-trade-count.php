<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle OPTIONS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$mysqli = new mysqli("localhost", "root", "", "token_trade_admin");

if ($mysqli->connect_errno) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

// Get Bearer token
$headers = getallheaders();
if (!isset($headers['Authorization'])) {
    http_response_code(401);
    echo json_encode(["error" => "Authorization header missing"]);
    exit();
}
$token = str_replace("Bearer ", "", $headers['Authorization']);

// Validate token -> get user_id
$user_id = null;
$res = $mysqli->query("SELECT user_id FROM user_sessions WHERE session_token = '$token'");
if ($res && $res->num_rows > 0) {
    $user_id = intval($res->fetch_assoc()['user_id']);
} else {
    http_response_code(401);
    echo json_encode(["error" => "Invalid token"]);
    exit();
}

// Limit
$limit = 3;
$now = time();
$twentyFourHoursAgo = date("Y-m-d H:i:s", $now - 24 * 3600);

// Count auto trades in last 24h
$stmt = $mysqli->prepare("
    SELECT COUNT(*) as count, MIN(start_time) as first_time
    FROM trades
    WHERE user_id = ? AND is_auto_trade = 1 AND start_time >= ?
");
$stmt->bind_param("is", $user_id, $twentyFourHoursAgo);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

$count = intval($result['count']);
$firstTime = $result['first_time'] ?? null;

// Remaining cooldown
$remainingTime = 0;
if ($count >= $limit && $firstTime) {
    $firstTimestamp = strtotime($firstTime);
    $remainingTime = max(0, 24 * 3600 - ($now - $firstTimestamp));
}

echo json_encode([
    "count" => $count,
    "remainingTime" => $remainingTime
]);
