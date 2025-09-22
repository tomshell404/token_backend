<?php
// db.php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "token_trade_admin";

// Object-oriented MySQLi
$mysqli = new mysqli($servername, $username, $password, $dbname);

// Procedural MySQLi
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Connection error handling
if ($mysqli->connect_error || !$conn) {
    // Send a JSON error response and stop execution
    header('Content-Type: application/json');
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . ($mysqli->connect_error ?: mysqli_connect_error())
    ]);
    exit;
}
