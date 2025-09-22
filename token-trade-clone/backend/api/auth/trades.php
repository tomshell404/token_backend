<?php
header("Content-Type: application/json");
// header("Access-Control-Allow-Origin: *");
// header("Access-Control-Allow-Methods: GET, POST, PATCH, OPTIONS");
// header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle OPTIONS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$mysqli = new mysqli("localhost", "root", "", "token_trade_admin");

if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}

/** -------------------- POST: Create Trade -------------------- */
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
    exit();
}

/** -------------------- GET: Fetch Trades -------------------- */
if ($method === "GET") {
    $user_id = isset($_GET["user_id"]) ? intval($_GET["user_id"]) : 0;

    $sql = "SELECT * FROM trades WHERE user_id = $user_id ORDER BY start_time DESC";
    $result = $mysqli->query($sql);

    $trades = [];
    while ($row = $result->fetch_assoc()) {
        $trades[] = $row;
    }

    echo json_encode($trades);
    $mysqli->close();
    exit();
}

/** -------------------- PATCH: Update Trade -------------------- */
/** -------------------- PATCH: Update Trade -------------------- */
if ($method === "PATCH") {
    // Get trade ID from the URL, e.g. /trades/172
    $uriParts = explode('/', $_SERVER['REQUEST_URI']);
    $id = intval(end($uriParts));
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid trade ID"]);
        exit();
    }

    // Parse JSON input
    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON input"]);
        exit();
    }

    // Only update fields we actually send
    $fields = [];
    $params = [];
    $types = "";

    if (isset($input['status'])) {
        $fields[] = "status = ?";
        $params[] = $input['status'];
        $types .= "s";
    }
    if (isset($input['profit'])) {
        $fields[] = "profit = ?";
        $params[] = floatval($input['profit']);
        $types .= "d";
    }
    if (isset($input['profit_percentage'])) {
        $fields[] = "profit_percentage = ?";
        $params[] = floatval($input['profit_percentage']);
        $types .= "d";
    }
    if (isset($input['end_time'])) {
        $fields[] = "end_time = ?";
        $params[] = $input['end_time'];
        $types .= "s";
    }

    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(["error" => "No valid fields to update"]);
        exit();
    }

    // Build query dynamically
    $sql = "UPDATE trades SET " . implode(", ", $fields) . " WHERE id = ?";
    $params[] = $id;
    $types .= "i";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Trade updated successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to update trade", "details" => $stmt->error]);
    }

    $stmt->close();
    $mysqli->close();
    exit();
}


?>
