<?php
// db.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "token_trade_admin";

// Use $mysqli for consistency with transactions.php
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($mysqli->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $mysqli->connect_error
    ]));
}
