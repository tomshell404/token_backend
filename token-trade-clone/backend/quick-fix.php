<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔧 Quick Fix for JSON Issues</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .fix-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .fix-btn { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        .fix-btn:hover { background: #218838; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔧 Quick Fix Tool</h1>
    <p>This tool will attempt to fix common issues causing JSON parsing errors.</p>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'fix_api_headers':
                echo "<div class='fix-section'>";
                echo "<h3>🔧 Fixing API Headers</h3>";

                $apiFiles = [
                    'api/auth/register.php',
                    'api/auth/login.php',
                    'api/auth/logout.php',
                    'api/auth/validate.php'
                ];

                foreach ($apiFiles as $file) {
                    if (file_exists($file)) {
                        $content = file_get_contents($file);

                        // Check if it already has proper headers
                        if (strpos($content, 'ini_set(\'display_errors\', 0)') === false) {
                            // Add proper headers at the beginning
                            $newContent = "<?php\n// Turn off error display for clean JSON responses\nini_set('display_errors', 0);\nerror_reporting(0);\n\n" .
                                         substr($content, 5); // Remove the opening <?php

                            if (file_put_contents($file, $newContent)) {
                                echo "<div class='success'>✅ Fixed headers in $file</div>";
                            } else {
                                echo "<div class='error'>❌ Could not write to $file</div>";
                            }
                        } else {
                            echo "<div class='success'>✅ $file already has proper headers</div>";
                        }
                    } else {
                        echo "<div class='error'>❌ $file not found</div>";
                    }
                }
                echo "</div>";
                break;

            case 'create_htaccess':
                echo "<div class='fix-section'>";
                echo "<h3>🔧 Creating .htaccess File</h3>";

                $htaccess = "RewriteEngine On\n\n" .
                           "# Enable CORS for all requests\n" .
                           "Header always set Access-Control-Allow-Origin \"*\"\n" .
                           "Header always set Access-Control-Allow-Methods \"GET, POST, PUT, DELETE, OPTIONS\"\n" .
                           "Header always set Access-Control-Allow-Headers \"Content-Type, Authorization, X-Requested-With\"\n\n" .
                           "# Handle preflight requests\n" .
                           "RewriteCond %{REQUEST_METHOD} OPTIONS\n" .
                           "RewriteRule ^(.*)$ $1 [R=200,L]\n";

                if (file_put_contents('.htaccess', $htaccess)) {
                    echo "<div class='success'>✅ Created .htaccess file with CORS headers</div>";
                } else {
                    echo "<div class='error'>❌ Could not create .htaccess file</div>";
                }
                echo "</div>";
                break;

            case 'test_database':
                echo "<div class='fix-section'>";
                echo "<h3>🔧 Testing Database Connection</h3>";

                try {
                    if (file_exists('config/database.php')) {
                        include_once 'config/database.php';
                        $database = new Database();
                        $db = $database->getConnection();

                        if ($db) {
                            echo "<div class='success'>✅ Database connection successful</div>";

                            // Check if all required tables exist
                            $tables = ['users', 'user_sessions', 'portfolios', 'transactions', 'user_favorites'];
                            $missingTables = [];

                            foreach ($tables as $table) {
                                $query = "SHOW TABLES LIKE '$table'";
                                $stmt = $db->prepare($query);
                                $stmt->execute();

                                if ($stmt->rowCount() === 0) {
                                    $missingTables[] = $table;
                                }
                            }

                            if (empty($missingTables)) {
                                echo "<div class='success'>✅ All required tables exist</div>";
                            } else {
                                echo "<div class='error'>❌ Missing tables: " . implode(', ', $missingTables) . "</div>";
                                echo "<div class='warning'>⚠️ Please run the database setup script</div>";
                            }
                        } else {
                            echo "<div class='error'>❌ Database connection failed</div>";
                            echo "<div class='warning'>⚠️ Check if MySQL is running in XAMPP</div>";
                        }
                    } else {
                        echo "<div class='error'>❌ Database config file not found</div>";
                    }
                } catch (Exception $e) {
                    echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
                }
                echo "</div>";
                break;
        }
    }
    ?>

    <div class="fix-section">
        <h3>🎯 Common Fixes</h3>
        <p>Click these buttons to apply common fixes for JSON API issues:</p>

        <form method="post" style="display: inline;">
            <input type="hidden" name="action" value="fix_api_headers">
            <button type="submit" class="fix-btn">🔧 Fix API Headers (Suppress PHP Errors)</button>
        </form>

        <form method="post" style="display: inline;">
            <input type="hidden" name="action" value="create_htaccess">
            <button type="submit" class="fix-btn">🔧 Create .htaccess File (CORS)</button>
        </form>

        <form method="post" style="display: inline;">
            <input type="hidden" name="action" value="test_database">
            <button type="submit" class="fix-btn">🔧 Test Database Connection</button>
        </form>
    </div>

    <div class="fix-section">
        <h3>📋 Manual Fixes</h3>

        <h4>1. Check XAMPP Services</h4>
        <ul>
            <li>Open XAMPP Control Panel</li>
            <li>Ensure Apache shows <strong>"Running"</strong> (green)</li>
            <li>Ensure MySQL shows <strong>"Running"</strong> (green)</li>
            <li>If not running, click "Start" for each service</li>
        </ul>

        <h4>2. Verify File Location</h4>
        <ul>
            <li><strong>Windows:</strong> Files should be in <code>C:\xampp\htdocs\token-trade-clone\backend\</code></li>
            <li><strong>Mac:</strong> Files should be in <code>/Applications/XAMPP/htdocs/token-trade-clone/backend/</code></li>
            <li><strong>Linux:</strong> Files should be in <code>/opt/lampp/htdocs/token-trade-clone/backend/</code></li>
        </ul>

        <h4>3. Run Database Setup</h4>
        <ul>
            <li>Go to: <a href="setup-database.php" target="_blank">setup-database.php</a></li>
            <li>Should show all green checkmarks</li>
            <li>If errors, follow the instructions shown</li>
        </ul>

        <h4>4. Test API Manually</h4>
        <ul>
            <li>Open new tab: <a href="api/auth/register.php" target="_blank">api/auth/register.php</a></li>
            <li>Should show JSON like: <code>{"message":"Email and password are required."}</code></li>
            <li>If you see HTML or errors, there's a PHP issue</li>
        </ul>
    </div>

    <div class="fix-section">
        <h3>🔍 Advanced Diagnostics</h3>
        <p>If the quick fixes don't work, use these tools:</p>

        <a href="diagnose-issue.php" class="fix-btn">🔍 Full Diagnostic Tool</a>
        <a href="system-status.php" class="fix-btn">📊 System Status</a>
        <a href="debug-api.php" class="fix-btn">🐛 API Debug Tool</a>
    </div>

    <div class="fix-section">
        <h3>💡 What Each Error Means</h3>

        <h4>"Unexpected end of JSON input"</h4>
        <ul>
            <li><strong>Cause:</strong> API returning HTML instead of JSON</li>
            <li><strong>Fix:</strong> Usually PHP errors or database issues</li>
        </ul>

        <h4>"Failed to fetch"</h4>
        <ul>
            <li><strong>Cause:</strong> Cannot reach the API endpoint</li>
            <li><strong>Fix:</strong> Check Apache is running and files are in correct location</li>
        </ul>

        <h4>"CORS error"</h4>
        <ul>
            <li><strong>Cause:</strong> Browser blocking cross-origin requests</li>
            <li><strong>Fix:</strong> Create .htaccess file with CORS headers</li>
        </ul>
    </div>

    <div class="fix-section">
        <h3>🆘 If Nothing Works</h3>
        <p>Try these steps in order:</p>
        <ol>
            <li>Restart XAMPP completely (stop all services, close control panel, restart)</li>
            <li>Check XAMPP error logs for specific error messages</li>
            <li>Try accessing <code>http://localhost</code> - should show XAMPP welcome page</li>
            <li>Try accessing <code>http://localhost/token-trade-clone/backend/</code> - should show files</li>
            <li>Run the full diagnostic tool and share the results</li>
        </ol>
    </div>
</body>
</html>
