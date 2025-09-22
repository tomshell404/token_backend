<?php
header("Content-Type: application/json; charset=UTF-8");

echo json_encode([
    "status" => "success",
    "message" => "PHP is working correctly!",
    "php_version" => PHP_VERSION,
    "server_info" => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    "timestamp" => date('Y-m-d H:i:s')
]);
?>
