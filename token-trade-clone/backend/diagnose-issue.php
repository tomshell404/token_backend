<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔍 Step-by-Step Issue Diagnosis</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .step { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 5px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 5px solid #dc3545; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 5px solid #ffc107; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; border-left: 5px solid #17a2b8; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; border: 1px solid #dee2e6; white-space: pre-wrap; }
        .test-btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        .test-btn:hover { background: #0056b3; }
        .copy-btn { background: #28a745; color: white; padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer; font-size: 12px; }
    </style>
</head>
<body>
    <h1>🔍 JSON Error Diagnosis Tool</h1>
    <p>Let's find out exactly what's causing your JSON parsing error...</p>

    <?php
    $currentURL = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
    $apiBaseURL = $currentURL . "/api/auth";
    ?>

    <!-- Step 1: Basic Environment Check -->
    <div class="step">
        <h2>Step 1: Environment Check</h2>

        <?php
        echo "<div class='info'><strong>Current URL:</strong> $currentURL</div>";
        echo "<div class='info'><strong>Expected API URL:</strong> $apiBaseURL</div>";
        echo "<div class='info'><strong>PHP Version:</strong> " . PHP_VERSION . "</div>";
        echo "<div class='info'><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</div>";
        echo "<div class='info'><strong>Current Directory:</strong> " . __DIR__ . "</div>";
        ?>

        <h4>File Structure Check:</h4>
        <?php
        $requiredFiles = [
            'api/auth/register.php',
            'api/auth/login.php',
            'config/database.php',
            'models/User.php'
        ];

        foreach ($requiredFiles as $file) {
            if (file_exists($file)) {
                echo "<div class='success'>✅ $file exists</div>";
            } else {
                echo "<div class='error'>❌ $file missing</div>";
            }
        }
        ?>
    </div>

    <!-- Step 2: Direct API Access Test -->
    <div class="step">
        <h2>Step 2: Direct API Access Test</h2>
        <p>Let's see what happens when we access the API directly...</p>

        <?php
        $registerURL = $apiBaseURL . "/register.php";
        echo "<p><strong>Testing URL:</strong> <code>$registerURL</code></p>";

        // Test direct access
        echo "<h4>GET Request Test:</h4>";
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10
            ]
        ]);

        $response = @file_get_contents($registerURL, false, $context);
        $headers = $http_response_header ?? [];

        if ($response === false) {
            echo "<div class='error'>❌ Could not access API endpoint</div>";
            echo "<div class='warning'>This means the URL is wrong or Apache is not serving PHP files</div>";
        } else {
            echo "<div class='success'>✅ API endpoint accessible</div>";
            echo "<h5>Response Headers:</h5>";
            echo "<pre>" . implode("\n", $headers) . "</pre>";

            echo "<h5>Response Body:</h5>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";

            // Check if it's JSON
            $jsonData = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                echo "<div class='success'>✅ Response is valid JSON</div>";
            } else {
                echo "<div class='error'>❌ Response is NOT valid JSON</div>";
                echo "<div class='error'>JSON Error: " . json_last_error_msg() . "</div>";
            }
        }
        ?>

        <h4>Manual Test Links:</h4>
        <a href="<?php echo $registerURL; ?>" target="_blank" class="test-btn">Test Register API in New Tab</a>
        <a href="<?php echo $apiBaseURL; ?>/login.php" target="_blank" class="test-btn">Test Login API in New Tab</a>
    </div>

    <!-- Step 3: POST Request Simulation -->
    <div class="step">
        <h2>Step 3: POST Request Simulation</h2>
        <p>Let's simulate the exact POST request that's failing...</p>

        <?php
        echo "<h4>Simulating POST to register.php:</h4>";

        $postData = json_encode([
            'email' => 'test@example.com',
            'password' => 'test123',
            'full_name' => 'Test User'
        ]);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => [
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($postData)
                ],
                'content' => $postData,
                'timeout' => 10
            ]
        ]);

        $postResponse = @file_get_contents($registerURL, false, $context);
        $postHeaders = $http_response_header ?? [];

        if ($postResponse === false) {
            echo "<div class='error'>❌ POST request failed</div>";
            echo "<div class='warning'>Check if Apache is processing POST requests correctly</div>";
        } else {
            echo "<div class='success'>✅ POST request successful</div>";
            echo "<h5>POST Response Headers:</h5>";
            echo "<pre>" . implode("\n", $postHeaders) . "</pre>";

            echo "<h5>POST Response Body:</h5>";
            echo "<pre>" . htmlspecialchars($postResponse) . "</pre>";

            // Check if it's JSON
            $postJsonData = json_decode($postResponse, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                echo "<div class='success'>✅ POST Response is valid JSON</div>";
                echo "<pre>" . json_encode($postJsonData, JSON_PRETTY_PRINT) . "</pre>";
            } else {
                echo "<div class='error'>❌ POST Response is NOT valid JSON</div>";
                echo "<div class='error'>JSON Error: " . json_last_error_msg() . "</div>";
            }
        }
        ?>
    </div>

    <!-- Step 4: JavaScript Fetch Test -->
    <div class="step">
        <h2>Step 4: JavaScript Fetch Test</h2>
        <p>Let's test the exact same request that your frontend is making...</p>

        <button onclick="testFetch()" class="test-btn">Run JavaScript Fetch Test</button>
        <div id="fetchResult"></div>

        <script>
        async function testFetch() {
            const resultDiv = document.getElementById('fetchResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing JavaScript fetch...</div>';

            try {
                const response = await fetch('<?php echo $registerURL; ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        email: 'jstest@example.com',
                        password: 'test123',
                        full_name: 'JS Test User'
                    })
                });

                resultDiv.innerHTML += '<div class="success">✅ Fetch request completed</div>';
                resultDiv.innerHTML += '<div class="info">Status: ' + response.status + '</div>';
                resultDiv.innerHTML += '<div class="info">Content-Type: ' + response.headers.get('content-type') + '</div>';

                // Get the raw response text first
                const rawText = await response.text();
                resultDiv.innerHTML += '<h5>Raw Response:</h5>';
                resultDiv.innerHTML += '<pre>' + rawText.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</pre>';

                // Try to parse as JSON
                try {
                    const jsonData = JSON.parse(rawText);
                    resultDiv.innerHTML += '<div class="success">✅ Successfully parsed as JSON</div>';
                    resultDiv.innerHTML += '<pre>' + JSON.stringify(jsonData, null, 2) + '</pre>';
                } catch (jsonError) {
                    resultDiv.innerHTML += '<div class="error">❌ Failed to parse as JSON: ' + jsonError.message + '</div>';
                }

            } catch (error) {
                resultDiv.innerHTML += '<div class="error">❌ Fetch failed: ' + error.message + '</div>';
            }
        }
        </script>
    </div>

    <!-- Step 5: Database Connection Test -->
    <div class="step">
        <h2>Step 5: Database Connection Test</h2>

        <?php
        echo "<h4>Testing Database Connection:</h4>";

        try {
            if (file_exists('config/database.php')) {
                include_once 'config/database.php';
                $database = new Database();
                $db = $database->getConnection();

                if ($db) {
                    echo "<div class='success'>✅ Database connection successful</div>";

                    // Test if users table exists
                    $query = "SHOW TABLES LIKE 'users'";
                    $stmt = $db->prepare($query);
                    $stmt->execute();

                    if ($stmt->rowCount() > 0) {
                        echo "<div class='success'>✅ Users table exists</div>";

                        // Count users
                        $countQuery = "SELECT COUNT(*) as count FROM users";
                        $countStmt = $db->prepare($countQuery);
                        $countStmt->execute();
                        $userCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];
                        echo "<div class='info'>Found $userCount users in database</div>";
                    } else {
                        echo "<div class='error'>❌ Users table does not exist</div>";
                        echo "<div class='warning'>⚠️ Run the database setup script first</div>";
                    }
                } else {
                    echo "<div class='error'>❌ Database connection failed</div>";
                }
            } else {
                echo "<div class='error'>❌ Database config file not found</div>";
            }
        } catch (Exception $e) {
            echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
        }
        ?>
    </div>

    <!-- Step 6: Solution Recommendations -->
    <div class="step">
        <h2>Step 6: What We Found & How to Fix It</h2>

        <div class="info">
            <h4>🎯 Based on the tests above, here's what to do:</h4>

            <h5>If APIs return HTML instead of JSON:</h5>
            <ul>
                <li>Check that XAMPP Apache and MySQL are both running</li>
                <li>Run the database setup: <a href="setup-database.php" target="_blank">setup-database.php</a></li>
                <li>Check PHP error logs for syntax errors</li>
            </ul>

            <h5>If APIs are not accessible (404):</h5>
            <ul>
                <li>Verify files are in correct location: <code><?php echo __DIR__; ?>/api/auth/</code></li>
                <li>Check XAMPP Apache service is running</li>
                <li>Verify .htaccess file exists and is readable</li>
            </ul>

            <h5>If database connection fails:</h5>
            <ul>
                <li>Start MySQL service in XAMPP Control Panel</li>
                <li>Run database setup script</li>
                <li>Check database credentials in config/database.php</li>
            </ul>
        </div>

        <h4>Quick Action Links:</h4>
        <a href="setup-database.php" target="_blank" class="test-btn">🛠️ Setup Database</a>
        <a href="system-status.php" target="_blank" class="test-btn">📊 System Status</a>
        <a href="test-connection.php" target="_blank" class="test-btn">🔍 Test Connection</a>
    </div>

    <div class="step">
        <h2>🚨 Copy This Information</h2>
        <p>Copy the results above and share them so we can provide specific fixes:</p>

        <button onclick="copyDiagnostics()" class="copy-btn">📋 Copy All Results</button>

        <script>
        function copyDiagnostics() {
            const steps = document.querySelectorAll('.step');
            let text = 'XAMPP JSON Error Diagnostics:\n\n';

            steps.forEach((step, index) => {
                const title = step.querySelector('h2').textContent;
                text += `${title}\n`;
                text += '='.repeat(title.length) + '\n';

                const messages = step.querySelectorAll('.success, .error, .warning, .info');
                messages.forEach(msg => {
                    text += msg.textContent + '\n';
                });

                const pres = step.querySelectorAll('pre');
                pres.forEach(pre => {
                    text += '\nResponse:\n' + pre.textContent + '\n';
                });

                text += '\n';
            });

            navigator.clipboard.writeText(text).then(() => {
                alert('Diagnostics copied to clipboard!');
            });
        }
        </script>
    </div>
</body>
</html>
