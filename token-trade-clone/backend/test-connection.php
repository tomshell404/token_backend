<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    if($db != null) {
        // Test if users table exists
        $query = "SELECT COUNT(*) as user_count FROM users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "success",
            "message" => "Database connection successful!",
            "users_count" => $result['user_count'],
            "database" => "token_trade_db",
            "timestamp" => date('Y-m-d H:i:s')
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Database connection failed!",
            "timestamp" => date('Y-m-d H:i:s')
        ]);
    }
} catch(Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Error: " . $e->getMessage(),
        "timestamp" => date('Y-m-d H:i:s')
    ]);
}
?>
