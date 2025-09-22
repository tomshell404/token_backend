<?php
include 'db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM transactions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($transaction = $result->fetch_assoc()) {
    echo json_encode($transaction);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Transaction not found']);
}
$stmt->close();
?>
