<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔧 Fix Apache PHP Issue</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
        .fix-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .test-btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔧 Apache PHP Access Fix</h1>
    <p>Your diagnostic shows Apache is not serving PHP files correctly. Let's fix this!</p>

    <div class="fix-section">
        <h3>📋 Issue Summary</h3>
        <div class="error">❌ Problem: Apache can't access your API endpoints</div>
        <div class="success">✅ Database: Working correctly</div>
        <div class="success">✅ Files: In correct location</div>
        <div class="error">❌ Apache: Not serving PHP files properly</div>
    </div>

    <div class="fix-section">
        <h3>🧪 Test 1: Basic PHP Processing</h3>
        <p>Let's test if Apache can process PHP files at all:</p>

        <a href="test-php.php" target="_blank" class="test-btn">Test Basic PHP</a>

        <div class="info">
            <strong>What should happen:</strong> Should show JSON response with "PHP is working correctly!"<br>
            <strong>If it doesn't work:</strong> Apache is not processing PHP files at all
        </div>
    </div>

    <div class="fix-section">
        <h3>🧪 Test 2: Direct API File Access</h3>
        <p>Let's test accessing API files directly:</p>

        <a href="api/auth/register.php" target="_blank" class="test-btn">Test Register API Direct</a>
        <a href="api/auth/login.php" target="_blank" class="test-btn">Test Login API Direct</a>

        <div class="info">
            <strong>What should happen:</strong> Should show JSON error like {"message":"Email and password are required."}<br>
            <strong>If you see source code:</strong> Apache not processing PHP<br>
            <strong>If you get 404:</strong> URL routing issue
        </div>
    </div>

    <div class="fix-section">
        <h3>🔧 Fix 1: Create Simple API Test</h3>
        <?php
        // Create a simple API test file that we know works
        $simpleAPI = '<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] == "OPTIONS") {
    http_response_code(200);
    exit();
}

echo json_encode([
    "status" => "success",
    "message" => "Simple API test working!",
    "method" => $_SERVER["REQUEST_METHOD"],
    "timestamp" => date("Y-m-d H:i:s")
]);
?>';

        if (file_put_contents('simple-api-test.php', $simpleAPI)) {
            echo "<div class='success'>✅ Created simple-api-test.php</div>";
        } else {
            echo "<div class='error'>❌ Could not create test file</div>";
        }
        ?>

        <a href="simple-api-test.php" target="_blank" class="test-btn">Test Simple API</a>
    </div>

    <div class="fix-section">
        <h3>🔧 Fix 2: Check XAMPP Apache Configuration</h3>

        <h4>Step 1: Verify XAMPP Services</h4>
        <ol>
            <li>Open XAMPP Control Panel</li>
            <li>Stop Apache service</li>
            <li>Start Apache service again</li>
            <li>Check that it shows <strong>green "Running"</strong></li>
        </ol>

        <h4>Step 2: Check Apache Error Logs</h4>
        <ol>
            <li>In XAMPP Control Panel, click "Logs" next to Apache</li>
            <li>Look for any error messages</li>
            <li>Common errors: Port conflicts, PHP module not loaded</li>
        </ol>

        <h4>Step 3: Test XAMPP Welcome Page</h4>
        <p><a href="http://localhost" target="_blank" class="test-btn">Test XAMPP Welcome</a></p>
        <div class="info">Should show XAMPP welcome page. If not, Apache has serious issues.</div>
    </div>

    <div class="fix-section">
        <h3>🔧 Fix 3: Alternative API Structure</h3>
        <p>Let's create APIs in the root backend folder instead of subfolder:</p>

        <?php
        // Create simplified API files in root directory
        $registerAPI = '<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] == "OPTIONS") {
    http_response_code(200);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed. Use POST."]);
    exit();
}

$input = json_decode(file_get_contents("php://input"), true);

if (empty($input["email"]) || empty($input["password"])) {
    http_response_code(400);
    echo json_encode(["message" => "Email and password are required."]);
    exit();
}

// Basic registration simulation
echo json_encode([
    "status" => "success",
    "message" => "Registration endpoint working!",
    "note" => "This is a simplified test version",
    "timestamp" => date("Y-m-d H:i:s")
]);
?>';

        if (file_put_contents('register-test.php', $registerAPI)) {
            echo "<div class='success'>✅ Created register-test.php in root directory</div>";
        }
        ?>

        <a href="register-test.php" target="_blank" class="test-btn">Test Root Register API</a>
    </div>

    <div class="fix-section">
        <h3>🧪 JavaScript Test with Root API</h3>
        <p>Test the registration with JavaScript using the root-level API:</p>

        <button onclick="testRootAPI()" class="test-btn">Test Root API with JavaScript</button>
        <div id="rootAPIResult"></div>

        <script>
        async function testRootAPI() {
            const resultDiv = document.getElementById('rootAPIResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing root API...</div>';

            try {
                const response = await fetch('register-test.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        email: 'test@example.com',
                        password: 'test123',
                        full_name: 'Test User'
                    })
                });

                const responseText = await response.text();
                resultDiv.innerHTML += '<div class="success">✅ Fetch completed</div>';
                resultDiv.innerHTML += '<div class="info">Status: ' + response.status + '</div>';
                resultDiv.innerHTML += '<div class="info">Response:</div>';
                resultDiv.innerHTML += '<pre>' + responseText + '</pre>';

                // Try to parse as JSON
                try {
                    const jsonData = JSON.parse(responseText);
                    resultDiv.innerHTML += '<div class="success">✅ JSON parsing successful!</div>';
                    resultDiv.innerHTML += '<div class="success">🎉 Your JavaScript + PHP is working!</div>';
                } catch (e) {
                    resultDiv.innerHTML += '<div class="error">❌ JSON parsing failed: ' + e.message + '</div>';
                }

            } catch (error) {
                resultDiv.innerHTML += '<div class="error">❌ Fetch error: ' + error.message + '</div>';
            }
        }
        </script>
    </div>

    <div class="fix-section">
        <h3>🎯 Summary & Next Steps</h3>

        <h4>If the root API tests work:</h4>
        <ol>
            <li>The issue is with the API folder structure</li>
            <li>We can move all APIs to root directory</li>
            <li>Update your frontend to use root URLs</li>
        </ol>

        <h4>If root API tests don't work:</h4>
        <ol>
            <li>Apache is not processing PHP files</li>
            <li>Check XAMPP PHP module is enabled</li>
            <li>Restart XAMPP completely</li>
            <li>Check port conflicts</li>
        </ol>

        <h4>Test Results to Report:</h4>
        <ul>
            <li>✅/❌ Basic PHP test (test-php.php)</li>
            <li>✅/❌ Direct API access (api/auth/register.php)</li>
            <li>✅/❌ Simple API test (simple-api-test.php)</li>
            <li>✅/❌ Root API test (register-test.php)</li>
            <li>✅/❌ JavaScript root API test</li>
        </ul>
    </div>

    <div class="fix-section">
        <h3>🆘 If Nothing Works</h3>
        <div class="error">
            <h4>Critical Apache Issue - Try These:</h4>
            <ol>
                <li><strong>Restart XAMPP:</strong> Stop all services, close control panel, restart as admin</li>
                <li><strong>Check ports:</strong> Make sure port 80 is not used by other programs</li>
                <li><strong>Reinstall XAMPP:</strong> Download fresh copy from apachefriends.org</li>
                <li><strong>Check Windows Firewall:</strong> Allow Apache through firewall</li>
            </ol>
        </div>
    </div>
</body>
</html>
