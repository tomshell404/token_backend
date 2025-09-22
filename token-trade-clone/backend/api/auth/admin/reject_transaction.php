<?php
include 'db.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : null;
$reason = $_POST['reason'] ?? 'No reason provided';

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing transaction ID']);
    exit;
}

$stmt = $conn->prepare("UPDATE transactions SET status='failed', admin_notes=? WHERE id=?");

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed', 'details' => $conn->error]);
    exit;
}

$stmt->bind_param("si", $reason, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Execute failed', 'details' => $stmt->error]);
}
