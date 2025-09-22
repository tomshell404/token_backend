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

/** -------------------- GET: Fetch Transactions -------------------- */
if ($method === "GET") {
    $user_id = isset($_GET["user_id"]) ? intval($_GET["user_id"]) : 0;
    $type = isset($_GET["type"]) ? $mysqli->real_escape_string($_GET["type"]) : null;

    $sql = "SELECT * FROM transactions WHERE user_id = $user_id";

    if ($type) {
        $sql .= " AND type = '$type'";
    }

    $sql .= " ORDER BY created_at DESC";

    $result = $mysqli->query($sql);
    $transactions = [];

    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }

    echo json_encode($transactions);
    $mysqli->close();
    exit();
}

/** -------------------- POST: Create Transaction -------------------- */
if ($method === "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $user_id = intval($input["user_id"]);
    $type = $mysqli->real_escape_string($input["type"]);
    $amount = floatval($input["amount"]);
    $currency = $mysqli->real_escape_string($input["currency"]);
    $status = $mysqli->real_escape_string($input["status"]);
    $tx_hash = isset($input["tx_hash"]) ? $mysqli->real_escape_string($input["tx_hash"]) : null;
    $address = isset($input["address"]) ? $mysqli->real_escape_string($input["address"]) : null;
    $description = isset($input["description"]) ? $mysqli->real_escape_string($input["description"]) : null;
    $admin_notes = isset($input["admin_notes"]) ? $mysqli->real_escape_string($input["admin_notes"]) : null;
    $created_at = date("Y-m-d H:i:s");

    $stmt = $mysqli->prepare("
        INSERT INTO transactions
        (user_id, type, amount, currency, status, tx_hash, address, description, admin_notes, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "isdsssssss",
        $user_id,
        $type,
        $amount,
        $currency,
        $status,
        $tx_hash,
        $address,
        $description,
        $admin_notes,
        $created_at
    );

    if ($stmt->execute()) {
        echo json_encode(["id" => $stmt->insert_id, "message" => "Transaction created"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to create transaction", "details" => $stmt->error]);
    }

    $stmt->close();
    $mysqli->close();
    exit();
}

/** -------------------- PATCH: Update Transaction -------------------- */
if ($method === "PATCH") {
    // Get transaction ID from the URL, e.g. /transactions.php/5
    $uriParts = explode('/', $_SERVER['REQUEST_URI']);
    $id = intval(end($uriParts));
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid transaction ID"]);
        exit();
    }

    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON input"]);
        exit();
    }

    $fields = [];
    $params = [];
    $types = "";

    if (isset($input['status'])) {
        $fields[] = "status = ?";
        $params[] = $input['status'];
        $types .= "s";
    }
    if (isset($input['amount'])) {
        $fields[] = "amount = ?";
        $params[] = floatval($input['amount']);
        $types .= "d";
    }
    if (isset($input['description'])) {
        $fields[] = "description = ?";
        $params[] = $input['description'];
        $types .= "s";
    }

    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(["error" => "No valid fields to update"]);
        exit();
    }

    $sql = "UPDATE transactions SET " . implode(", ", $fields) . " WHERE id = ?";
    $params[] = $id;
    $types .= "i";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Transaction updated successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to update transaction", "details" => $stmt->error]);
    }

    $stmt->close();
    $mysqli->close();
    exit();
}
?>
