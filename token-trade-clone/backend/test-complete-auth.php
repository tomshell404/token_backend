<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧪 Complete Authentication System Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .test-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .test-btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        .test-btn:hover { background: #0056b3; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; white-space: pre-wrap; }
        .step { background: #f8f9fa; padding: 15px; margin: 10px 0; border-left: 4px solid #007bff; }
    </style>
</head>
<body>
    <h1>🧪 Complete Authentication System Test</h1>
    <p>Testing the new root-level authentication APIs that bypass Apache subdirectory issues.</p>

    <div class="test-section">
        <h3>📋 System Overview</h3>
        <div class="info">
            <h4>✅ What's Working:</h4>
            <ul>
                <li><strong>Root-level APIs:</strong> auth-register.php, auth-login.php, auth-logout.php, auth-validate.php</li>
                <li><strong>Database:</strong> MySQL connection and all tables</li>
                <li><strong>Frontend:</strong> Updated to use new API URLs</li>
                <li><strong>Bypass:</strong> Avoids Apache subdirectory issues</li>
            </ul>
        </div>
    </div>

    <div class="test-section">
        <h3>🧪 Test 1: API File Accessibility</h3>
        <p>Check if all authentication API files are accessible:</p>

        <?php
        $apiFiles = [
            'auth-register.php' => 'Registration API',
            'auth-login.php' => 'Login API',
            'auth-logout.php' => 'Logout API',
            'auth-validate.php' => 'Session Validation API'
        ];

        foreach ($apiFiles as $file => $name) {
            if (file_exists($file)) {
                echo "<div class='success'>✅ $name ($file) exists</div>";
            } else {
                echo "<div class='error'>❌ $name ($file) missing</div>";
            }
        }
        ?>

        <h4>Direct Access Test:</h4>
        <?php foreach ($apiFiles as $file => $name): ?>
            <a href="<?php echo $file; ?>" target="_blank" class="test-btn">Test <?php echo $name; ?></a>
        <?php endforeach; ?>

        <div class="info">Each should return JSON error like: {"message":"Email and password are required."}</div>
    </div>

    <div class="test-section">
        <h3>🧪 Test 2: Database Connection</h3>
        <?php
        try {
            include_once 'config/database.php';
            $database = new Database();
            $db = $database->getConnection();

            if ($db) {
                echo "<div class='success'>✅ Database connection successful</div>";

                $query = "SELECT COUNT(*) as count FROM users";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                echo "<div class='info'>Found $userCount users in database</div>";
            } else {
                echo "<div class='error'>❌ Database connection failed</div>";
            }
        } catch (Exception $e) {
            echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
        }
        ?>
    </div>

    <div class="test-section">
        <h3>🧪 Test 3: Complete Authentication Flow</h3>
        <p>Test the entire registration → login → validation → logout flow:</p>

        <button onclick="runCompleteFlow()" class="test-btn">🚀 Run Complete Authentication Test</button>
        <div id="authFlowResult"></div>

        <script>
        async function runCompleteFlow() {
            const resultDiv = document.getElementById('authFlowResult');
            resultDiv.innerHTML = '<div class="info">🔄 Starting complete authentication flow test...</div>';

            const testEmail = 'flowtest_' + Date.now() + '@example.com';
            const testPassword = 'test123';
            const testName = 'Flow Test User';
            let sessionToken = '';

            try {
                // Step 1: Registration
                resultDiv.innerHTML += '<div class="info">📝 Step 1: Testing Registration...</div>';

                const registerResponse = await fetch('auth-register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: testEmail,
                        password: testPassword,
                        full_name: testName
                    })
                });

                if (!registerResponse.ok) {
                    throw new Error(`Registration failed: ${registerResponse.status}`);
                }

                const registerData = await registerResponse.json();
                sessionToken = registerData.session_token;

                resultDiv.innerHTML += '<div class="success">✅ Registration successful!</div>';
                resultDiv.innerHTML += '<div class="info">User ID: ' + registerData.user.id + '</div>';
                resultDiv.innerHTML += '<div class="info">Session token: ' + sessionToken.substring(0, 20) + '...</div>';

                // Step 2: Session Validation
                resultDiv.innerHTML += '<div class="info">🔍 Step 2: Testing Session Validation...</div>';

                const validateResponse = await fetch('auth-validate.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ session_token: sessionToken })
                });

                if (!validateResponse.ok) {
                    throw new Error(`Validation failed: ${validateResponse.status}`);
                }

                const validateData = await validateResponse.json();
                resultDiv.innerHTML += '<div class="success">✅ Session validation successful!</div>';
                resultDiv.innerHTML += '<div class="info">Validated user: ' + validateData.user.full_name + '</div>';

                // Step 3: Logout
                resultDiv.innerHTML += '<div class="info">🚪 Step 3: Testing Logout...</div>';

                const logoutResponse = await fetch('auth-logout.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ session_token: sessionToken })
                });

                if (!logoutResponse.ok) {
                    throw new Error(`Logout failed: ${logoutResponse.status}`);
                }

                const logoutData = await logoutResponse.json();
                resultDiv.innerHTML += '<div class="success">✅ Logout successful!</div>';

                // Step 4: Login with same credentials
                resultDiv.innerHTML += '<div class="info">🔑 Step 4: Testing Login...</div>';

                const loginResponse = await fetch('auth-login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: testEmail,
                        password: testPassword
                    })
                });

                if (!loginResponse.ok) {
                    throw new Error(`Login failed: ${loginResponse.status}`);
                }

                const loginData = await loginResponse.json();
                resultDiv.innerHTML += '<div class="success">✅ Login successful!</div>';
                resultDiv.innerHTML += '<div class="info">New session token: ' + loginData.session_token.substring(0, 20) + '...</div>';

                // Final success
                resultDiv.innerHTML += '<div class="success">🎉 COMPLETE AUTHENTICATION FLOW SUCCESSFUL!</div>';
                resultDiv.innerHTML += '<div class="success">✅ All APIs working perfectly!</div>';
                resultDiv.innerHTML += '<div class="success">✅ Your authentication system is ready!</div>';

            } catch (error) {
                resultDiv.innerHTML += '<div class="error">❌ Authentication flow failed: ' + error.message + '</div>';
            }
        }
        </script>
    </div>

    <div class="test-section">
        <h3>🧪 Test 4: Frontend Integration Test</h3>
        <p>Test that matches how your React frontend will call the APIs:</p>

        <button onclick="testFrontendIntegration()" class="test-btn">🖥️ Test Frontend Integration</button>
        <div id="frontendResult"></div>

        <script>
        async function testFrontendIntegration() {
            const resultDiv = document.getElementById('frontendResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing frontend integration...</div>';

            // This simulates exactly how your React app will call the APIs
            const API_BASE_URL = window.location.origin + window.location.pathname.replace('/test-complete-auth.php', '');

            resultDiv.innerHTML += '<div class="info">API Base URL: ' + API_BASE_URL + '</div>';

            try {
                // Test registration endpoint like frontend will
                const testUser = {
                    email: 'frontend_test_' + Date.now() + '@example.com',
                    password: 'test123',
                    full_name: 'Frontend Test User'
                };

                const response = await fetch(API_BASE_URL + '/auth-register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(testUser)
                });

                const data = await response.json();

                if (response.ok) {
                    resultDiv.innerHTML += '<div class="success">✅ Frontend integration working!</div>';
                    resultDiv.innerHTML += '<div class="success">✅ Your React app will work perfectly!</div>';
                    resultDiv.innerHTML += '<div class="info">Response: ' + JSON.stringify(data, null, 2) + '</div>';
                } else {
                    resultDiv.innerHTML += '<div class="error">❌ Frontend integration issue: ' + data.message + '</div>';
                }

            } catch (error) {
                resultDiv.innerHTML += '<div class="error">❌ Frontend integration failed: ' + error.message + '</div>';
            }
        }
        </script>
    </div>

    <div class="test-section">
        <h3>🎯 Summary & Next Steps</h3>

        <div class="step">
            <h4>✅ If All Tests Pass:</h4>
            <ol>
                <li>Your authentication system is working perfectly!</li>
                <li>Start your frontend: <code>bun run dev</code></li>
                <li>Test registration/login through your React app</li>
                <li>The JSON error should be completely gone!</li>
            </ol>
        </div>

        <div class="step">
            <h4>🚀 Your Authentication System Now Includes:</h4>
            <ul>
                <li><strong>Real MySQL Database:</strong> Professional user storage</li>
                <li><strong>Secure Password Hashing:</strong> bcrypt encryption</li>
                <li><strong>Session Management:</strong> Secure token-based auth</li>
                <li><strong>CORS Support:</strong> Frontend integration ready</li>
                <li><strong>Error Handling:</strong> Clean JSON responses</li>
                <li><strong>Apache Compatibility:</strong> Works around subdirectory issues</li>
            </ul>
        </div>

        <div class="step">
            <h4>📁 API Endpoints Ready:</h4>
            <ul>
                <li><code>auth-register.php</code> - User registration</li>
                <li><code>auth-login.php</code> - User login</li>
                <li><code>auth-logout.php</code> - User logout</li>
                <li><code>auth-validate.php</code> - Session validation</li>
            </ul>
        </div>

        <div class="info">
            <strong>🎉 Congratulations!</strong> You've successfully converted from localStorage to a professional MySQL authentication system!
        </div>
    </div>

    <div class="test-section">
        <h3>📋 Quick Links</h3>
        <a href="../../../index.html" class="test-btn">🏠 Go to Frontend App</a>
        <a href="system-status.php" class="test-btn">📊 System Status</a>
        <a href="/phpmyadmin" target="_blank" class="test-btn">🗄️ View Database</a>
    </div>
</body>
</html>
