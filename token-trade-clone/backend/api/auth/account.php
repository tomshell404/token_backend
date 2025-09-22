<?php
header("Content-Type: application/json");
require_once "../../config/db.php";
include_once '../../models/User.php';

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Get user_id from GET or POST request
$user_id = null;

// Check GET first
if (isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
}
// Check POST if not in GET
elseif (isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
}

// If user_id is missing, return error
if (!$user_id) {
    echo json_encode(['error' => 'Missing user_id']);
    http_response_code(400);
    exit;
}

// Fetch user account from database
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$account = $stmt->fetch(PDO::FETCH_ASSOC);

// Return account data or empty array if not found
echo json_encode($account ?: []);
?>
