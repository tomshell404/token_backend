<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Registration API</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #f1c40f; color: black; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #f39c12; }
        .result { margin-top: 20px; padding: 15px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .test-data { background: #e2e3e5; padding: 10px; border-radius: 4px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🧪 Test Registration API</h1>

    <div class="test-data">
        <h3>Quick Test Data:</h3>
        <p><strong>Email:</strong> test@example.com</p>
        <p><strong>Password:</strong> test123</p>
        <p><strong>Full Name:</strong> Test User</p>
        <button onclick="fillTestData()">Fill Test Data</button>
    </div>

    <form id="registrationForm">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone (Optional):</label>
            <input type="tel" id="phone" name="phone">
        </div>

        <div class="form-group">
            <label for="country">Country (Optional):</label>
            <select id="country" name="country">
                <option value="">Select Country</option>
                <option value="US">United States</option>
                <option value="CA">Canada</option>
                <option value="UK">United Kingdom</option>
                <option value="DE">Germany</option>
                <option value="FR">France</option>
                <option value="JP">Japan</option>
                <option value="AU">Australia</option>
            </select>
        </div>

        <button type="submit">Test Registration</button>
    </form>

    <div id="result"></div>

    <h2>📋 API Endpoints to Test:</h2>
    <ul>
        <li><a href="api/auth/register.php">POST /api/auth/register.php</a></li>
        <li><a href="api/auth/login.php">POST /api/auth/login.php</a></li>
        <li><a href="api/auth/validate.php">POST /api/auth/validate.php</a></li>
        <li><a href="api/auth/logout.php">POST /api/auth/logout.php</a></li>
    </ul>

    <script>
        function fillTestData() {
            document.getElementById('email').value = 'test@example.com';
            document.getElementById('password').value = 'test123';
            document.getElementById('full_name').value = 'Test User';
            document.getElementById('phone').value = '+1-555-123-4567';
            document.getElementById('country').value = 'US';
        }

        document.getElementById('registrationForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {
                email: formData.get('email'),
                password: formData.get('password'),
                full_name: formData.get('full_name'),
                phone: formData.get('phone'),
                country: formData.get('country')
            };

            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = '<p>Testing registration...</p>';

            try {
                const response = await fetch('api/auth/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    resultDiv.innerHTML = `
                        <div class="result success">
                            <h3>✅ Registration Successful!</h3>
                            <p><strong>Message:</strong> ${result.message}</p>
                            <p><strong>User ID:</strong> ${result.user.id}</p>
                            <p><strong>Email:</strong> ${result.user.email}</p>
                            <p><strong>Name:</strong> ${result.user.full_name}</p>
                            <p><strong>Balance:</strong> ${result.user.balance} USDT</p>
                            <p><strong>Session Token:</strong> ${result.session_token.substring(0, 20)}...</p>
                            <button onclick="testLogin('${data.email}', '${data.password}')">Test Login with These Credentials</button>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div class="result error">
                            <h3>❌ Registration Failed</h3>
                            <p><strong>Error:</strong> ${result.message}</p>
                        </div>
                    `;
                }
            } catch (error) {
                resultDiv.innerHTML = `
                    <div class="result error">
                        <h3>❌ Network Error</h3>
                        <p><strong>Error:</strong> ${error.message}</p>
                        <p>Make sure the PHP backend is running and accessible.</p>
                    </div>
                `;
            }
        });

        async function testLogin(email, password) {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML += '<p>Testing login...</p>';

            try {
                const response = await fetch('api/auth/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ email, password })
                });

                const result = await response.json();

                if (response.ok) {
                    resultDiv.innerHTML += `
                        <div class="result success">
                            <h3>✅ Login Test Successful!</h3>
                            <p><strong>Message:</strong> ${result.message}</p>
                            <p><strong>Session Token:</strong> ${result.session_token.substring(0, 20)}...</p>
                            <button onclick="testValidate('${result.session_token}')">Test Session Validation</button>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML += `
                        <div class="result error">
                            <h3>❌ Login Test Failed</h3>
                            <p><strong>Error:</strong> ${result.message}</p>
                        </div>
                    `;
                }
            } catch (error) {
                resultDiv.innerHTML += `
                    <div class="result error">
                        <h3>❌ Login Network Error</h3>
                        <p><strong>Error:</strong> ${error.message}</p>
                    </div>
                `;
            }
        }

        async function testValidate(sessionToken) {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML += '<p>Testing session validation...</p>';

            try {
                const response = await fetch('api/auth/validate.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ session_token: sessionToken })
                });

                const result = await response.json();

                if (response.ok) {
                    resultDiv.innerHTML += `
                        <div class="result success">
                            <h3>✅ Session Validation Successful!</h3>
                            <p><strong>Message:</strong> ${result.message}</p>
                            <p><strong>User:</strong> ${result.user.full_name} (${result.user.email})</p>
                            <h3>🎉 All Authentication Tests Passed!</h3>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML += `
                        <div class="result error">
                            <h3>❌ Session Validation Failed</h3>
                            <p><strong>Error:</strong> ${result.message}</p>
                        </div>
                    `;
                }
            } catch (error) {
                resultDiv.innerHTML += `
                    <div class="result error">
                        <h3>❌ Validation Network Error</h3>
                        <p><strong>Error:</strong> ${error.message}</p>
                    </div>
                `;
            }
        }
    </script>
</body>
</html>
