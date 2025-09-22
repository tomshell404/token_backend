<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚀 Frontend Integration Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .test-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .test-btn { background: #007bff; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; margin: 10px 5px; font-size: 16px; }
        .test-btn:hover { background: #0056b3; }
        .big-btn { background: #28a745; padding: 20px 40px; font-size: 18px; font-weight: bold; }
        .big-btn:hover { background: #218838; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; white-space: pre-wrap; }
        .form-section { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .form-group { margin: 15px 0; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .status-indicator { display: inline-block; width: 20px; height: 20px; border-radius: 50%; margin-right: 10px; }
        .status-success { background: #28a745; }
        .status-error { background: #dc3545; }
        .status-pending { background: #ffc107; }
    </style>
</head>
<body>
    <h1>🚀 Frontend Integration Test</h1>
    <p>This test simulates exactly how your React frontend will interact with the authentication APIs.</p>

    <div class="test-section">
        <h3>📋 Pre-Test Checklist</h3>
        <div id="preTestStatus">
            <div class="info">🔄 Checking system status...</div>
        </div>
        <button onclick="runPreTestCheck()" class="test-btn">🔍 Run System Check</button>
    </div>

    <div class="test-section">
        <h3>🧪 Simulate React Registration</h3>
        <p>This test uses the exact same API calls your React app will make:</p>

        <div class="form-section">
            <h4>Test Registration Form</h4>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="testEmail" value="reacttest@example.com" placeholder="Enter test email">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" id="testPassword" value="test123" placeholder="Enter password">
            </div>
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" id="testFullName" value="React Test User" placeholder="Enter full name">
            </div>
            <button onclick="testReactRegistration()" class="test-btn big-btn">🚀 Test React Registration</button>
        </div>

        <div id="registrationResult"></div>
    </div>

    <div class="test-section">
        <h3>🔑 Simulate React Login</h3>
        <p>Test login with the user we just created:</p>

        <button onclick="testReactLogin()" class="test-btn big-btn">🔑 Test React Login</button>
        <div id="loginResult"></div>
    </div>

    <div class="test-section">
        <h3>✅ Simulate Session Persistence</h3>
        <p>Test how your React app will handle session validation on page refresh:</p>

        <button onclick="testSessionPersistence()" class="test-btn big-btn">✅ Test Session Persistence</button>
        <div id="sessionResult"></div>
    </div>

    <div class="test-section">
        <h3>🚪 Simulate React Logout</h3>
        <p>Test the complete logout flow:</p>

        <button onclick="testReactLogout()" class="test-btn big-btn">🚪 Test React Logout</button>
        <div id="logoutResult"></div>
    </div>

    <div class="test-section">
        <h3>🎯 Frontend Development Instructions</h3>
        <div class="info">
            <h4>✅ If All Tests Pass, Your Frontend Setup:</h4>
            <ol>
                <li><strong>Start your frontend:</strong> <code>bun run dev</code></li>
                <li><strong>Open:</strong> <code>http://localhost:3000</code></li>
                <li><strong>Test registration:</strong> Click "Log in" → "Sign up" → Fill form → Submit</li>
                <li><strong>Test login:</strong> Use same credentials to log back in</li>
                <li><strong>Verify persistence:</strong> Refresh page and check if still logged in</li>
            </ol>
        </div>

        <div class="warning">
            <h4>🔧 Your Frontend Configuration:</h4>
            <p><strong>API Base URL:</strong> <code>http://localhost/token-trade-clone/backend</code></p>
            <p><strong>API Endpoints:</strong></p>
            <ul>
                <li>Registration: <code>auth-register.php</code></li>
                <li>Login: <code>auth-login.php</code></li>
                <li>Logout: <code>auth-logout.php</code></li>
                <li>Validate: <code>auth-validate.php</code></li>
            </ul>
        </div>
    </div>

    <script>
        let currentSessionToken = '';
        const API_BASE_URL = window.location.origin + window.location.pathname.replace('/test-frontend-integration.php', '');

        async function runPreTestCheck() {
            const statusDiv = document.getElementById('preTestStatus');
            statusDiv.innerHTML = '<div class="info">🔄 Running system checks...</div>';

            const checks = [
                { name: 'Database Connection', url: 'test-connection.php' },
                { name: 'Registration API', url: 'auth-register.php' },
                { name: 'Login API', url: 'auth-login.php' },
                { name: 'Logout API', url: 'auth-logout.php' },
                { name: 'Validate API', url: 'auth-validate.php' }
            ];

            let allPassed = true;

            for (const check of checks) {
                try {
                    const response = await fetch(check.url);
                    if (response.ok || response.status === 400) { // 400 is expected for APIs without data
                        statusDiv.innerHTML += `<div class="success"><span class="status-indicator status-success"></span>${check.name}: Ready</div>`;
                    } else {
                        statusDiv.innerHTML += `<div class="error"><span class="status-indicator status-error"></span>${check.name}: HTTP ${response.status}</div>`;
                        allPassed = false;
                    }
                } catch (error) {
                    statusDiv.innerHTML += `<div class="error"><span class="status-indicator status-error"></span>${check.name}: ${error.message}</div>`;
                    allPassed = false;
                }
            }

            if (allPassed) {
                statusDiv.innerHTML += '<div class="success">🎉 All systems ready for testing!</div>';
            } else {
                statusDiv.innerHTML += '<div class="error">❌ Some systems have issues. Check XAMPP services.</div>';
            }
        }

        async function testReactRegistration() {
            const resultDiv = document.getElementById('registrationResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing React-style registration...</div>';

            const email = document.getElementById('testEmail').value;
            const password = document.getElementById('testPassword').value;
            const fullName = document.getElementById('testFullName').value;

            try {
                // This is exactly how your React app calls the registration API
                const response = await fetch(`${API_BASE_URL}/auth-register.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password,
                        full_name: fullName
                    })
                });

                resultDiv.innerHTML += `<div class="info">Response Status: ${response.status}</div>`;
                resultDiv.innerHTML += `<div class="info">Content-Type: ${response.headers.get('content-type')}</div>`;

                const responseText = await response.text();
                resultDiv.innerHTML += '<h4>Raw Response:</h4>';
                resultDiv.innerHTML += `<pre>${responseText}</pre>`;

                try {
                    const data = JSON.parse(responseText);

                    if (response.ok) {
                        currentSessionToken = data.session_token;
                        resultDiv.innerHTML += '<div class="success">🎉 Registration Successful!</div>';
                        resultDiv.innerHTML += `<div class="success">✅ User ID: ${data.user.id}</div>`;
                        resultDiv.innerHTML += `<div class="success">✅ Email: ${data.user.email}</div>`;
                        resultDiv.innerHTML += `<div class="success">✅ Balance: ${data.user.balance} USDT</div>`;
                        resultDiv.innerHTML += `<div class="success">✅ Session Token: ${currentSessionToken.substring(0, 20)}...</div>`;
                        resultDiv.innerHTML += '<div class="success">✅ JSON Response: Perfect!</div>';
                        resultDiv.innerHTML += '<div class="success">🚀 Your React app will work exactly like this!</div>';
                    } else {
                        resultDiv.innerHTML += `<div class="error">❌ Registration failed: ${data.message}</div>`;
                    }
                } catch (jsonError) {
                    resultDiv.innerHTML += '<div class="error">❌ JSON Parsing Failed!</div>';
                    resultDiv.innerHTML += `<div class="error">This means you still have the JSON error: ${jsonError.message}</div>`;
                }

            } catch (error) {
                resultDiv.innerHTML += `<div class="error">❌ Network Error: ${error.message}</div>`;
                resultDiv.innerHTML += '<div class="error">This indicates a connection problem with your APIs.</div>';
            }
        }

        async function testReactLogin() {
            const resultDiv = document.getElementById('loginResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing React-style login...</div>';

            const email = document.getElementById('testEmail').value;
            const password = document.getElementById('testPassword').value;

            try {
                const response = await fetch(`${API_BASE_URL}/auth-login.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password
                    })
                });

                const responseText = await response.text();
                const data = JSON.parse(responseText);

                if (response.ok) {
                    currentSessionToken = data.session_token;
                    resultDiv.innerHTML += '<div class="success">🎉 Login Successful!</div>';
                    resultDiv.innerHTML += `<div class="success">✅ Welcome back: ${data.user.full_name}</div>`;
                    resultDiv.innerHTML += `<div class="success">✅ New Session Token: ${currentSessionToken.substring(0, 20)}...</div>`;
                    resultDiv.innerHTML += '<div class="success">🚀 React login will work perfectly!</div>';
                } else {
                    resultDiv.innerHTML += `<div class="error">❌ Login failed: ${data.message}</div>`;
                }

            } catch (error) {
                resultDiv.innerHTML += `<div class="error">❌ Login error: ${error.message}</div>`;
            }
        }

        async function testSessionPersistence() {
            const resultDiv = document.getElementById('sessionResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing session persistence...</div>';

            if (!currentSessionToken) {
                resultDiv.innerHTML += '<div class="error">❌ No session token available. Run registration/login first.</div>';
                return;
            }

            try {
                const response = await fetch(`${API_BASE_URL}/auth-validate.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        session_token: currentSessionToken
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    resultDiv.innerHTML += '<div class="success">🎉 Session Validation Successful!</div>';
                    resultDiv.innerHTML += `<div class="success">✅ User: ${data.user.full_name}</div>`;
                    resultDiv.innerHTML += `<div class="success">✅ Email: ${data.user.email}</div>`;
                    resultDiv.innerHTML += `<div class="success">✅ Balance: ${data.user.balance} USDT</div>`;
                    resultDiv.innerHTML += '<div class="success">🚀 React session persistence will work!</div>';
                } else {
                    resultDiv.innerHTML += `<div class="error">❌ Session validation failed: ${data.message}</div>`;
                }

            } catch (error) {
                resultDiv.innerHTML += `<div class="error">❌ Session validation error: ${error.message}</div>`;
            }
        }

        async function testReactLogout() {
            const resultDiv = document.getElementById('logoutResult');
            resultDiv.innerHTML = '<div class="info">🔄 Testing React-style logout...</div>';

            if (!currentSessionToken) {
                resultDiv.innerHTML += '<div class="error">❌ No session token available. Run registration/login first.</div>';
                return;
            }

            try {
                const response = await fetch(`${API_BASE_URL}/auth-logout.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        session_token: currentSessionToken
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    resultDiv.innerHTML += '<div class="success">🎉 Logout Successful!</div>';
                    resultDiv.innerHTML += `<div class="success">✅ Message: ${data.message}</div>`;
                    resultDiv.innerHTML += '<div class="success">🚀 React logout will work perfectly!</div>';
                    currentSessionToken = ''; // Clear the token
                } else {
                    resultDiv.innerHTML += `<div class="error">❌ Logout failed: ${data.message}</div>`;
                }

            } catch (error) {
                resultDiv.innerHTML += `<div class="error">❌ Logout error: ${error.message}</div>`;
            }
        }

        // Auto-run system check on page load
        window.onload = function() {
            runPreTestCheck();
        };
    </script>
</body>
</html>
