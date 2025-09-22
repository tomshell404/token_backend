<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Authentication Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .test-result { margin: 10px 0; padding: 15px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .running { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .step { margin: 20px 0; padding: 10px; border-left: 4px solid #007bff; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        .button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>⚡ Quick Authentication Test</h1>
    <p>This script will test your complete authentication system automatically.</p>

    <button class="button" onclick="location.reload()">🔄 Run Tests Again</button>

    <?php

    function testStep($stepName, $testFunction) {
        echo "<div class='step'>";
        echo "<h3>$stepName</h3>";
        echo "<div class='test-result running'>🔄 Running test...</div>";
        echo "<script>document.querySelector('.running').scrollIntoView();</script>";
        flush();

        try {
            $result = $testFunction();
            if ($result['success']) {
                echo "<div class='test-result success'>✅ " . $result['message'] . "</div>";
                if (isset($result['details'])) {
                    echo "<pre>" . htmlspecialchars($result['details']) . "</pre>";
                }
            } else {
                echo "<div class='test-result error'>❌ " . $result['message'] . "</div>";
                if (isset($result['details'])) {
                    echo "<pre>" . htmlspecialchars($result['details']) . "</pre>";
                }
            }
        } catch (Exception $e) {
            echo "<div class='test-result error'>❌ Error: " . $e->getMessage() . "</div>";
        }

        echo "</div>";
        echo "<script>document.querySelector('.running').style.display='none';</script>";
        flush();
        sleep(1); // Small delay to show progress
    }

    // Test 1: Database Connection
    testStep("1. Database Connection", function() {
        include_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();

        if ($db) {
            $query = "SELECT COUNT(*) as count FROM users";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            return [
                'success' => true,
                'message' => "Database connected successfully",
                'details' => "Found $userCount users in database"
            ];
        } else {
            return [
                'success' => false,
                'message' => "Database connection failed"
            ];
        }
    });

    // Test 2: User Registration
    testStep("2. User Registration API", function() {
        $testEmail = "quicktest_" . time() . "@example.com";
        $testData = [
            'email' => $testEmail,
            'password' => 'test123',
            'full_name' => 'Quick Test User'
        ];

        // Simulate API call
        $_POST = $testData;
        $data = (object) $testData;

        include_once 'config/database.php';
        include_once 'models/User.php';

        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);

        $user->email = $data->email;
        $user->password_hash = $data->password;
        $user->full_name = $data->full_name;
        $user->balance = 100.00;

        if ($user->register()) {
            $sessionToken = $user->createSession('127.0.0.1', 'Quick Test Script');
            return [
                'success' => true,
                'message' => "User registration successful",
                'details' => "Created user: $testEmail\nUser ID: {$user->id}\nSession token: " . substr($sessionToken, 0, 20) . "..."
            ];
        } else {
            return [
                'success' => false,
                'message' => "User registration failed"
            ];
        }
    });

    // Test 3: User Login
    testStep("3. User Login API", function() {
        include_once 'config/database.php';
        include_once 'models/User.php';

        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);

        // Try to login with admin user
        if ($user->login('admin@tokentrade.com', 'admin123')) {
            $sessionToken = $user->createSession('127.0.0.1', 'Quick Test Script');
            return [
                'success' => true,
                'message' => "User login successful",
                'details' => "Logged in as: {$user->full_name}\nBalance: {$user->balance} USDT\nSession token: " . substr($sessionToken, 0, 20) . "..."
            ];
        } else {
            return [
                'success' => false,
                'message' => "User login failed - check admin credentials"
            ];
        }
    });

    // Test 4: Session Validation
    testStep("4. Session Validation", function() {
        include_once 'config/database.php';
        include_once 'models/User.php';

        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);

        // Get a recent session token
        $query = "SELECT session_token FROM user_sessions WHERE expires_at > NOW() ORDER BY created_at DESC LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $sessionToken = $result['session_token'];
            if ($user->validateSession($sessionToken)) {
                return [
                    'success' => true,
                    'message' => "Session validation successful",
                    'details' => "Validated session for: {$user->full_name}\nEmail: {$user->email}\nBalance: {$user->balance} USDT"
                ];
            } else {
                return [
                    'success' => false,
                    'message' => "Session validation failed"
                ];
            }
        } else {
            return [
                'success' => false,
                'message' => "No active sessions found to validate"
            ];
        }
    });

    // Test 5: API Endpoints Check
    testStep("5. API Endpoints Accessibility", function() {
        $endpoints = [
            'register' => 'api/auth/register.php',
            'login' => 'api/auth/login.php',
            'logout' => 'api/auth/logout.php',
            'validate' => 'api/auth/validate.php'
        ];

        $results = [];
        foreach ($endpoints as $name => $file) {
            $results[] = "$name: " . (file_exists($file) ? "✅ Available" : "❌ Missing");
        }

        $allExist = true;
        foreach ($endpoints as $file) {
            if (!file_exists($file)) {
                $allExist = false;
                break;
            }
        }

        return [
            'success' => $allExist,
            'message' => $allExist ? "All API endpoints are accessible" : "Some API endpoints are missing",
            'details' => implode("\n", $results)
        ];
    });

    // Test 6: Database Tables Check
    testStep("6. Database Schema Verification", function() {
        include_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();

        $tables = ['users', 'user_sessions', 'portfolios', 'transactions', 'user_favorites'];
        $results = [];
        $allExist = true;

        foreach ($tables as $table) {
            $query = "SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = 'token_trade_db' AND table_name = '$table'";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $exists = $stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;

            $results[] = "$table: " . ($exists ? "✅ Exists" : "❌ Missing");
            if (!$exists) $allExist = false;
        }

        return [
            'success' => $allExist,
            'message' => $allExist ? "All database tables exist" : "Some database tables are missing",
            'details' => implode("\n", $results)
        ];
    });

    ?>

    <div class="step">
        <h3>🎉 Test Summary</h3>
        <div class="test-result success">
            <strong>Tests completed!</strong><br>
            If all tests show green checkmarks (✅), your authentication system is working perfectly!
        </div>

        <h4>Next Steps:</h4>
        <ul>
            <li>✅ <strong>Start your frontend:</strong> Run <code>bun run dev</code> in your project directory</li>
            <li>✅ <strong>Test frontend integration:</strong> Go to <code>http://localhost:3000</code> and try registering/logging in</li>
            <li>✅ <strong>Check system status:</strong> <a href="system-status.php">View detailed system status</a></li>
            <li>✅ <strong>Explore database:</strong> <a href="/phpmyadmin" target="_blank">Open phpMyAdmin</a></li>
        </ul>

        <h4>🔗 Useful Links:</h4>
        <button class="button" onclick="window.open('system-status.php', '_blank')">📊 System Status</button>
        <button class="button" onclick="window.open('test-registration.php', '_blank')">🧪 API Testing</button>
        <button class="button" onclick="window.open('/phpmyadmin', '_blank')">🗄️ phpMyAdmin</button>
        <button class="button" onclick="window.open('/', '_blank')">🏠 XAMPP Home</button>
    </div>

    <div style="text-align: center; margin: 20px 0; color: #666;">
        <small>Test completed at: <?php echo date('Y-m-d H:i:s'); ?></small>
    </div>

    <script>
        // Auto-scroll to bottom when tests complete
        setTimeout(() => {
            window.scrollTo(0, document.body.scrollHeight);
        }, 1000);
    </script>
</body>
</html>
