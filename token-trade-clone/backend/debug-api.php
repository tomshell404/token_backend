<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Debug Tool</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .debug-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; border: 1px solid #dee2e6; }
        .test-btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        .test-btn:hover { background: #0056b3; }
        .status-indicator { display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 8px; }
        .status-ok { background: #28a745; }
        .status-error { background: #dc3545; }
    </style>
</head>
<body>
    <h1>🔍 API Debug Tool</h1>
    <p>This tool will help diagnose what's wrong with your API endpoints.</p>

    <?php
    function testEndpoint($name, $endpoint, $method = 'GET', $data = null) {
        echo "<div class='debug-section'>";
        echo "<h3>Testing: $name</h3>";

        // Check if file exists
        if (!file_exists($endpoint)) {
            echo "<div class='error'>❌ File not found: $endpoint</div>";
            echo "</div>";
            return;
        }

        echo "<div class='success'>✅ File exists: $endpoint</div>";

        // Check if file is readable
        if (!is_readable($endpoint)) {
            echo "<div class='error'>❌ File not readable</div>";
            echo "</div>";
            return;
        }

        // Try to access the endpoint via HTTP
        $url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . "/" . $endpoint;
        echo "<p><strong>Testing URL:</strong> <code>$url</code></p>";

        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_HEADER, true);

        if ($method === 'POST' && $data) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen(json_encode($data))
            ]);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            echo "<div class='error'>❌ cURL Error: $error</div>";
        } else {
            echo "<div class='success'>✅ HTTP Response Code: $httpCode</div>";

            // Split headers and body
            $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $headers = substr($response, 0, $headerSize);
            $body = substr($response, $headerSize);

            echo "<h4>Response Headers:</h4>";
            echo "<pre>" . htmlspecialchars($headers) . "</pre>";

            echo "<h4>Response Body:</h4>";
            echo "<pre>" . htmlspecialchars($body) . "</pre>";

            // Try to decode as JSON
            $jsonData = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                echo "<div class='success'>✅ Valid JSON Response</div>";
                echo "<h4>Parsed JSON:</h4>";
                echo "<pre>" . json_encode($jsonData, JSON_PRETTY_PRINT) . "</pre>";
            } else {
                echo "<div class='error'>❌ Invalid JSON Response</div>";
                echo "<div class='warning'>⚠️ JSON Error: " . json_last_error_msg() . "</div>";

                // Check if it's HTML error
                if (stripos($body, '<html>') !== false || stripos($body, '<!DOCTYPE') !== false) {
                    echo "<div class='warning'>⚠️ Response appears to be HTML (likely PHP error page)</div>";
                }
            }
        }

        echo "</div>";
    }

    function checkPHPErrors() {
        echo "<div class='debug-section'>";
        echo "<h3>PHP Configuration Check</h3>";

        echo "<div class='status-indicator " . (ini_get('display_errors') ? 'status-error' : 'status-ok') . "'></div>";
        echo "Display Errors: " . (ini_get('display_errors') ? 'ON (should be OFF for JSON APIs)' : 'OFF (good)') . "<br>";

        echo "<div class='status-indicator status-ok'></div>";
        echo "PHP Version: " . PHP_VERSION . "<br>";

        $extensions = ['pdo', 'pdo_mysql', 'json', 'curl'];
        foreach ($extensions as $ext) {
            $loaded = extension_loaded($ext);
            echo "<div class='status-indicator " . ($loaded ? 'status-ok' : 'status-error') . "'></div>";
            echo "$ext Extension: " . ($loaded ? 'Loaded' : 'Missing') . "<br>";
        }

        echo "</div>";
    }

    function checkDatabaseConnection() {
        echo "<div class='debug-section'>";
        echo "<h3>Database Connection Test</h3>";

        try {
            if (file_exists('config/database.php')) {
                include_once 'config/database.php';
                $database = new Database();
                $db = $database->getConnection();

                if ($db) {
                    echo "<div class='success'>✅ Database connection successful</div>";

                    // Test query
                    $query = "SELECT COUNT(*) as count FROM users";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    echo "<div class='success'>✅ Found $count users in database</div>";
                } else {
                    echo "<div class='error'>❌ Database connection failed</div>";
                }
            } else {
                echo "<div class='error'>❌ Database config file not found</div>";
            }
        } catch (Exception $e) {
            echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
        }

        echo "</div>";
    }
    ?>

    <?php checkPHPErrors(); ?>
    <?php checkDatabaseConnection(); ?>

    <?php
    // Test all API endpoints
    testEndpoint("Registration API (GET)", "api/auth/register.php");

    // Test POST to registration
    $testData = [
        'email' => 'debug_test@example.com',
        'password' => 'test123',
        'full_name' => 'Debug Test User'
    ];
    testEndpoint("Registration API (POST)", "api/auth/register.php", "POST", $testData);

    testEndpoint("Login API", "api/auth/login.php");
    testEndpoint("Logout API", "api/auth/logout.php");
    testEndpoint("Validate API", "api/auth/validate.php");
    ?>

    <div class="debug-section">
        <h3>🔧 Quick Fixes</h3>

        <h4>If you see HTML responses instead of JSON:</h4>
        <ol>
            <li><strong>Turn off PHP error display:</strong> Add <code>ini_set('display_errors', 0);</code> to the top of your PHP files</li>
            <li><strong>Check PHP syntax:</strong> Look for syntax errors in your PHP files</li>
            <li><strong>Check file paths:</strong> Ensure all include/require paths are correct</li>
            <li><strong>Check permissions:</strong> Ensure PHP can read all files</li>
        </ol>

        <h4>If you see database connection errors:</h4>
        <ol>
            <li><strong>Check MySQL service:</strong> Ensure MySQL is running in XAMPP</li>
            <li><strong>Check database name:</strong> Ensure 'token_trade_db' exists</li>
            <li><strong>Check credentials:</strong> Verify username/password in config/database.php</li>
            <li><strong>Run setup script:</strong> <a href="setup-database.php">setup-database.php</a></li>
        </ol>

        <h4>If APIs return 404:</h4>
        <ol>
            <li><strong>Check file paths:</strong> Ensure backend folder is in correct XAMPP location</li>
            <li><strong>Check .htaccess:</strong> Ensure .htaccess file exists and is readable</li>
            <li><strong>Check Apache config:</strong> Ensure mod_rewrite is enabled</li>
        </ol>
    </div>

    <div class="debug-section">
        <h3>🔗 Next Steps</h3>
        <button class="test-btn" onclick="window.open('system-status.php', '_blank')">📊 System Status</button>
        <button class="test-btn" onclick="window.open('test-connection.php', '_blank')">🔍 Test Connection</button>
        <button class="test-btn" onclick="window.open('setup-database.php', '_blank')">🛠️ Setup Database</button>
        <button class="test-btn" onclick="location.reload()">🔄 Refresh Debug</button>
    </div>
</body>
</html>
