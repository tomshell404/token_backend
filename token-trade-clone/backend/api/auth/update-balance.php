<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['userId']) || !isset($input['amount'])) {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$userId = intval($input['userId']);
$amount = floatval($input['amount']);

// $host = "localhost";
// $db = "your_database";
// $user = "your_db_user";
// $pass = "your_db_pass";

include_once '../../config/database.php';
include_once '../../models/User.php';


$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "DB connection failed"]);
    exit;
}

$sql = "UPDATE users SET balance = balance + ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("di", $amount, $userId);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Balance updated"]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed"]);
}

$stmt->close();
$conn->close();
?>
