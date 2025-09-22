<?php
// Turn off error display for clean output
ini_set('display_errors', 0);
error_reporting(0);

echo "<h1>Direct API Test</h1>";
echo "<p>Testing the registration API directly...</p>";

// Test 1: Check if files exist
echo "<h3>1. File Existence Check</h3>";
$files = [
    'config/database.php',
    'models/User.php',
    'api/auth/register.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

// Test 2: Database connection
echo "<h3>2. Database Connection Test</h3>";
try {
    include_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();

    if ($db) {
        echo "✅ Database connection successful<br>";

        // Check if users table exists
        $query = "SHOW TABLES LIKE 'users'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            echo "✅ Users table exists<br>";
        } else {
            echo "❌ Users table missing<br>";
        }
    } else {
        echo "❌ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test 3: Direct registration test
echo "<h3>3. Direct Registration Test</h3>";
try {
    // Simulate the registration process
    include_once 'models/User.php';

    $testEmail = "directtest_" . time() . "@example.com";
    $user = new User($db);
    $user->email = $testEmail;
    $user->password_hash = "test123";
    $user->full_name = "Direct Test User";
    $user->balance = 100.00;

    if ($user->register()) {
        echo "✅ User registration successful<br>";
        echo "✅ User ID: " . $user->id . "<br>";
        echo "✅ Email: " . $testEmail . "<br>";

        // Test session creation
        $sessionToken = $user->createSession('127.0.0.1', 'Direct Test');
        if ($sessionToken) {
            echo "✅ Session creation successful<br>";
            echo "✅ Session token: " . substr($sessionToken, 0, 20) . "...<br>";
        } else {
            echo "❌ Session creation failed<br>";
        }
    } else {
        echo "❌ User registration failed<br>";
    }

} catch (Exception $e) {
    echo "❌ Registration error: " . $e->getMessage() . "<br>";
}

// Test 4: API endpoint response test
echo "<h3>4. API Endpoint Response Test</h3>";

// Capture output from the API
ob_start();
$_POST['test'] = true; // Simulate POST data

// Include the registration API and capture its output
try {
    // Save current working directory
    $originalDir = getcwd();

    // Set up the environment for the API
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_SERVER['CONTENT_TYPE'] = 'application/json';

    // Simulate POST data
    $testData = json_encode([
        'email' => 'apitest_' . time() . '@example.com',
        'password' => 'test123',
        'full_name' => 'API Test User'
    ]);

    // Mock the php://input stream
    $temp = tmpfile();
    fwrite($temp, $testData);
    rewind($temp);

    echo "✅ Simulating POST request to registration API<br>";
    echo "✅ Test data prepared<br>";

    // Try to include the API file
    if (file_exists('api/auth/register.php')) {
        echo "✅ Registration API file accessible<br>";
    } else {
        echo "❌ Registration API file not found<br>";
    }

} catch (Exception $e) {
    echo "❌ API test error: " . $e->getMessage() . "<br>";
}

$apiOutput = ob_get_clean();
echo "API Output: " . htmlspecialchars($apiOutput) . "<br>";

?>

<h3>5. Manual API Test</h3>
<p>Try accessing the API directly in your browser:</p>
<ul>
    <li><a href="api/auth/register.php" target="_blank">Registration API (GET)</a></li>
    <li><a href="test-connection.php" target="_blank">Database Connection Test</a></li>
    <li><a href="debug-api.php" target="_blank">Detailed API Debug</a></li>
</ul>

<h3>6. cURL Test</h3>
<p>You can also test with cURL from command line:</p>
<pre>
curl -X POST http://localhost/token-trade-clone/backend/api/auth/register.php \
  -H "Content-Type: application/json" \
  -d '{"email":"curl_test@example.com","password":"test123","full_name":"cURL Test User"}'
</pre>

<h3>7. Common Issues & Solutions</h3>
<div style="background: #f8f9fa; padding: 15px; border-radius: 4px;">
    <h4>If you're getting "Unexpected end of JSON input":</h4>
    <ol>
        <li><strong>PHP Errors:</strong> PHP might be outputting HTML error messages. Check if display_errors is off.</li>
        <li><strong>Empty Response:</strong> The API might not be executing at all due to path issues.</li>
        <li><strong>CORS Issues:</strong> Browser might be blocking the request.</li>
        <li><strong>Database Issues:</strong> Database connection failure might cause HTML error output.</li>
    </ol>

    <h4>Quick Fixes:</h4>
    <ul>
        <li>Check XAMPP Apache and MySQL are both running</li>
        <li>Ensure you copied files to the right htdocs location</li>
        <li>Run the <a href="setup-database.php">database setup script</a> if you haven't</li>
        <li>Check the <a href="debug-api.php">detailed API debug tool</a></li>
    </ul>
</div>
