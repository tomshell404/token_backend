<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔧 Direct API Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .test-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .test-btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; white-space: pre-wrap; }
    </style>
</head>
<body>
    <h1>🔧 Direct API Test</h1>
    <p>Testing APIs directly to see what's causing the 500 errors.</p>

    <div class="test-section">
        <h3>🔍 Debug Information</h3>
        <a href="debug-api-response.php" target="_blank" class="test-btn">View Detailed Debug</a>

        <h4>Quick Status Check:</h4>
        <div id="quickStatus">Loading...</div>
        <script>
        fetch('quick-status.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('quickStatus').innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
            })
            .catch(error => {
                document.getElementById('quickStatus').innerHTML = '<div class="error">Error loading status: ' + error.message + '</div>';
            });
        </script>
    </div>

    <div class="test-section">
        <h3>🧪 Test Registration API Step by Step</h3>

        <h4>Step 1: Test GET Request (Should return API info)</h4>
        <button onclick="testGetRequest()" class="test-btn">Test GET Request</button>
        <div id="getResult"></div>

        <h4>Step 2: Test POST Request (Actual registration)</h4>
        <button onclick="testPostRequest()" class="test-btn">Test POST Registration</button>
        <div id="postResult"></div>

        <script>
        async function testGetRequest() {
            const resultDiv = document.getElementById('getResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing GET request...</div>';

            try {
                const response = await fetch('auth-register.php', {
                    method: 'GET'
                });

                const responseText = await response.text();

                resultDiv.innerHTML = `
                    <div class="info">Status: ${response.status}</div>
                    <div class="info">Content-Type: ${response.headers.get('content-type')}</div>
                    <h5>Response:</h5>
                    <pre>${responseText}</pre>
                `;

                if (response.ok) {
                    try {
                        const data = JSON.parse(responseText);
                        resultDiv.innerHTML += '<div class="success">✅ GET request working - API is accessible!</div>';
                    } catch (e) {
                        resultDiv.innerHTML += '<div class="error">❌ GET returned non-JSON response</div>';
                    }
                } else {
                    resultDiv.innerHTML += '<div class="error">❌ GET request failed</div>';
                }

            } catch (error) {
                resultDiv.innerHTML += `<div class="error">❌ GET request error: ${error.message}</div>`;
            }
        }

        async function testPostRequest() {
            const resultDiv = document.getElementById('postResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing POST request...</div>';

            const testData = {
                email: 'directtest_' + Date.now() + '@example.com',
                password: 'test123',
                full_name: 'Direct Test User'
            };

            try {
                const response = await fetch('auth-register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(testData)
                });

                const responseText = await response.text();

                resultDiv.innerHTML = `
                    <div class="info">Status: ${response.status}</div>
                    <div class="info">Content-Type: ${response.headers.get('content-type')}</div>
                    <div class="info">Request Data: ${JSON.stringify(testData)}</div>
                    <h5>Response:</h5>
                    <pre>${responseText}</pre>
                `;

                if (response.ok) {
                    try {
                        const data = JSON.parse(responseText);
                        resultDiv.innerHTML += '<div class="success">🎉 POST request successful - Registration API working!</div>';
                        resultDiv.innerHTML += `<div class="success">✅ User created: ${data.user?.email}</div>`;
                        resultDiv.innerHTML += `<div class="success">✅ Session token: ${data.session_token?.substring(0, 20)}...</div>`;
                    } catch (e) {
                        resultDiv.innerHTML += '<div class="error">❌ POST returned non-JSON response</div>';
                    }
                } else {
                    try {
                        const errorData = JSON.parse(responseText);
                        resultDiv.innerHTML += `<div class="error">❌ Registration failed: ${errorData.message}</div>`;
                    } catch (e) {
                        resultDiv.innerHTML += '<div class="error">❌ POST request failed with non-JSON response</div>';
                    }
                }

            } catch (error) {
                resultDiv.innerHTML += `<div class="error">❌ POST request error: ${error.message}</div>`;
            }
        }
        </script>
    </div>

    <div class="test-section">
        <h3>📊 System Requirements Check</h3>
        <?php
        echo "<h4>File Existence:</h4>";
        $files = ['config/database.php', 'models/User.php', 'auth-register.php', 'auth-login.php'];
        foreach ($files as $file) {
            if (file_exists($file)) {
                echo "<div class='success'>✅ $file exists</div>";
            } else {
                echo "<div class='error'>❌ $file missing</div>";
            }
        }

        echo "<h4>PHP Configuration:</h4>";
        echo "<div class='info'>PHP Version: " . PHP_VERSION . "</div>";
        echo "<div class='info'>Error Reporting: " . (error_reporting() ? 'ON' : 'OFF') . "</div>";
        echo "<div class='info'>Display Errors: " . (ini_get('display_errors') ? 'ON' : 'OFF') . "</div>";

        echo "<h4>Database Test:</h4>";
        try {
            if (file_exists('config/database.php')) {
                include_once 'config/database.php';
                $database = new Database();
                $db = $database->getConnection();

                if ($db) {
                    echo "<div class='success'>✅ Database connection working</div>";

                    $query = "SELECT COUNT(*) as count FROM users";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    echo "<div class='info'>Users in database: $userCount</div>";
                } else {
                    echo "<div class='error'>❌ Database connection failed</div>";
                }
            } else {
                echo "<div class='error'>❌ Database config missing</div>";
            }
        } catch (Exception $e) {
            echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
        }
        ?>
    </div>

    <div class="test-section">
        <h3>🎯 Next Steps</h3>
        <div class="info">
            <h4>If GET Test Works:</h4>
            <p>✅ Your APIs are accessible and responding correctly</p>

            <h4>If POST Test Works:</h4>
            <p>🎉 Your authentication system is fully working!</p>
            <p>✅ Go back to the frontend integration test and try again</p>
            <p>✅ Your React app should work perfectly now</p>

            <h4>If Tests Fail:</h4>
            <p>❌ Check the detailed debug information</p>
            <p>❌ Verify XAMPP Apache and MySQL are running</p>
            <p>❌ Check file permissions</p>
        </div>
    </div>
</body>
</html>
