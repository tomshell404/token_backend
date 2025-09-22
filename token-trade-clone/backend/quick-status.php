<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

try {
    $status = [
        'timestamp' => date('Y-m-d H:i:s'),
        'php_working' => true,
        'database' => false,
        'apis' => [],
        'overall' => 'checking'
    ];

    // Test database
    if (file_exists('config/database.php')) {
        include_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();

        if ($db) {
            $query = "SELECT COUNT(*) as count FROM users";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            $status['database'] = true;
            $status['user_count'] = $userCount;
        }
    }

    // Test API files
    $apiFiles = ['auth-register.php', 'auth-login.php', 'auth-logout.php', 'auth-validate.php'];
    foreach ($apiFiles as $file) {
        $status['apis'][$file] = file_exists($file);
    }

    // Overall status
    $allApisExist = array_reduce($status['apis'], function($carry, $exists) {
        return $carry && $exists;
    }, true);

    if ($status['database'] && $allApisExist) {
        $status['overall'] = 'ready';
    } else {
        $status['overall'] = 'issues';
    }

    echo json_encode($status, JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        'timestamp' => date('Y-m-d H:i:s'),
        'php_working' => true,
        'database' => false,
        'error' => $e->getMessage(),
        'overall' => 'error'
    ]);
}
?>
