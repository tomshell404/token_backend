<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// This script will automatically create the database and tables
echo "<h1>Token Trade - Database Setup</h1>";
echo "<p>Setting up your MySQL database...</p>";

try {
    // First, connect without database to create it
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<p>✅ Connected to MySQL server</p>";

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS token_trade_db");
    echo "<p>✅ Database 'token_trade_db' created</p>";

    // Now connect to the specific database
    $pdo = new PDO("mysql:host=localhost;dbname=token_trade_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read and execute schema
    $schema = file_get_contents(__DIR__ . '/database/schema.sql');

    // Split by semicolons and execute each statement
    $statements = explode(';', $schema);

    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }

    echo "<p>✅ Database schema created successfully</p>";

    // Check if tables exist
    $tables = ['users', 'user_sessions', 'portfolios', 'transactions', 'user_favorites'];
    foreach ($tables as $table) {
        $result = $pdo->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = 'token_trade_db' AND table_name = '$table'");
        $exists = $result->fetch()['count'] > 0;
        if ($exists) {
            echo "<p>✅ Table '$table' exists</p>";
        } else {
            echo "<p>❌ Table '$table' not found</p>";
        }
    }

    // Check if admin user exists
    $result = $pdo->query("SELECT COUNT(*) as count FROM users WHERE email = 'admin@tokentrade.com'");
    $adminExists = $result->fetch()['count'] > 0;

    if ($adminExists) {
        echo "<p>✅ Admin user exists (admin@tokentrade.com / admin123)</p>";
    } else {
        echo "<p>⚠️ Admin user not found</p>";
    }

    echo "<h2>🎉 Database setup completed successfully!</h2>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ul>";
    echo "<li>Test the connection: <a href='test-connection.php'>test-connection.php</a></li>";
    echo "<li>Test registration API: <a href='test-registration.php'>test-registration.php</a></li>";
    echo "<li>Start your frontend application</li>";
    echo "</ul>";

} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    echo "<h3>Common Solutions:</h3>";
    echo "<ul>";
    echo "<li>Make sure XAMPP MySQL service is running</li>";
    echo "<li>Check if MySQL port 3306 is available</li>";
    echo "<li>Verify MySQL root user has no password (default XAMPP setup)</li>";
    echo "</ul>";
}
?>
