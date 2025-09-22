<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

echo "<h1>🔍 API Response Debug</h1>";

echo "<h3>Testing Each API File Individually:</h3>";

$apiFiles = [
    'auth-register.php' => 'Registration API',
    'auth-login.php' => 'Login API',
    'auth-logout.php' => 'Logout API',
    'auth-validate.php' => 'Session Validation API'
];

foreach ($apiFiles as $file => $name) {
    echo "<h4>Testing: $name ($file)</h4>";

    if (!file_exists($file)) {
        echo "<p style='color: red;'>❌ File does not exist!</p>";
        continue;
    }

    echo "<p style='color: green;'>✅ File exists</p>";

    // Test GET request
    echo "<p><strong>GET Request Test:</strong></p>";
    $getUrl = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . "/" . $file;
    echo "<p>URL: $getUrl</p>";

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 10,
            'header' => "Accept: application/json\r\n"
        ]
    ]);

    $getResponse = @file_get_contents($getUrl, false, $context);
    $getHeaders = $http_response_header ?? [];

    if ($getResponse === false) {
        echo "<p style='color: red;'>❌ GET request failed</p>";
    } else {
        echo "<p style='color: green;'>✅ GET request successful</p>";
        echo "<p><strong>Headers:</strong></p>";
        echo "<pre>" . implode("\n", $getHeaders) . "</pre>";
        echo "<p><strong>Response Body:</strong></p>";
        echo "<pre>" . htmlspecialchars($getResponse) . "</pre>";
    }

    // Test POST request
    echo "<p><strong>POST Request Test:</strong></p>";
    $postData = json_encode(['test' => 'data']);
    $postContext = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\nContent-Length: " . strlen($postData) . "\r\n",
            'content' => $postData,
            'timeout' => 10
        ]
    ]);

    $postResponse = @file_get_contents($getUrl, false, $postContext);
    $postHeaders = $http_response_header ?? [];

    if ($postResponse === false) {
        echo "<p style='color: red;'>❌ POST request failed</p>";
    } else {
        echo "<p style='color: green;'>✅ POST request successful</p>";
        echo "<p><strong>POST Headers:</strong></p>";
        echo "<pre>" . implode("\n", $postHeaders) . "</pre>";
        echo "<p><strong>POST Response Body:</strong></p>";
        echo "<pre>" . htmlspecialchars($postResponse) . "</pre>";
    }

    echo "<hr>";
}

echo "<h3>Database Test:</h3>";
try {
    if (file_exists('config/database.php')) {
        include_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();

        if ($db) {
            echo "<p style='color: green;'>✅ Database connection working</p>";
        } else {
            echo "<p style='color: red;'>❌ Database connection failed</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Database config file missing</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<h3>PHP Error Check:</h3>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>Error Reporting: " . (error_reporting() ? 'ON' : 'OFF') . "</p>";
echo "<p>Display Errors: " . (ini_get('display_errors') ? 'ON' : 'OFF') . "</p>";

$requiredExtensions = ['pdo', 'pdo_mysql', 'json'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p style='color: green;'>✅ $ext extension loaded</p>";
    } else {
        echo "<p style='color: red;'>❌ $ext extension missing</p>";
    }
}
?>
