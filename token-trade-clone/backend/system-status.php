<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Token Trade - System Status</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        h1 { color: #333; text-align: center; }
        .status-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .status-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .status-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee; }
        .status-item:last-child { border-bottom: none; }
        .status-ok { color: #28a745; font-weight: bold; }
        .status-error { color: #dc3545; font-weight: bold; }
        .status-warning { color: #ffc107; font-weight: bold; }
        .overall-status { text-align: center; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .overall-ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .overall-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .quick-links { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .quick-links a { display: inline-block; margin: 5px 10px; padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .quick-links a:hover { background: #0056b3; }
        .refresh-btn { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 10px 0; }
        .refresh-btn:hover { background: #218838; }
    </style>
</head>
<body>
    <h1>🔧 Token Trade System Status</h1>

    <div style="text-align: center;">
        <button class="refresh-btn" onclick="location.reload()">🔄 Refresh Status</button>
    </div>

    <?php
    $overallStatus = true;
    $issues = [];

    // Check PHP Extensions
    function checkPHPExtensions() {
        $required = ['pdo', 'pdo_mysql', 'json', 'openssl'];
        $results = [];
        foreach ($required as $ext) {
            $results[$ext] = extension_loaded($ext);
        }
        return $results;
    }

    // Check database connection
    function checkDatabase() {
        try {
            include_once 'config/database.php';
            $database = new Database();
            $db = $database->getConnection();

            if ($db) {
                // Check if all tables exist
                $tables = ['users', 'user_sessions', 'portfolios', 'transactions', 'user_favorites'];
                $existingTables = [];

                foreach ($tables as $table) {
                    $query = "SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = 'token_trade_db' AND table_name = '$table'";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    $existingTables[$table] = $result['count'] > 0;
                }

                // Count users
                $userQuery = "SELECT COUNT(*) as count FROM users";
                $stmt = $db->prepare($userQuery);
                $stmt->execute();
                $userCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

                return [
                    'connection' => true,
                    'tables' => $existingTables,
                    'user_count' => $userCount
                ];
            }
            return ['connection' => false];
        } catch (Exception $e) {
            return ['connection' => false, 'error' => $e->getMessage()];
        }
    }

    // Check file permissions
    function checkFilePermissions() {
        $files = [
            'config/database.php',
            'api/auth/register.php',
            'api/auth/login.php',
            'setup-database.php'
        ];

        $results = [];
        foreach ($files as $file) {
            $results[$file] = [
                'exists' => file_exists($file),
                'readable' => is_readable($file)
            ];
        }
        return $results;
    }

    // Check API endpoints
    function checkAPIEndpoints() {
        $endpoints = [
            'register' => 'api/auth/register.php',
            'login' => 'api/auth/login.php',
            'logout' => 'api/auth/logout.php',
            'validate' => 'api/auth/validate.php'
        ];

        $results = [];
        foreach ($endpoints as $name => $file) {
            $results[$name] = file_exists($file);
        }
        return $results;
    }

    $phpExtensions = checkPHPExtensions();
    $dbStatus = checkDatabase();
    $filePermissions = checkFilePermissions();
    $apiEndpoints = checkAPIEndpoints();
    ?>

    <div class="status-grid">
        <!-- PHP Environment -->
        <div class="status-card">
            <h3>🐘 PHP Environment</h3>
            <div class="status-item">
                <span>PHP Version</span>
                <span class="status-ok"><?php echo PHP_VERSION; ?></span>
            </div>
            <?php foreach ($phpExtensions as $ext => $loaded): ?>
            <div class="status-item">
                <span><?php echo strtoupper($ext); ?> Extension</span>
                <span class="<?php echo $loaded ? 'status-ok' : 'status-error'; ?>">
                    <?php echo $loaded ? '✅ Loaded' : '❌ Missing'; ?>
                </span>
            </div>
            <?php
                if (!$loaded) {
                    $overallStatus = false;
                    $issues[] = "$ext extension not loaded";
                }
            ?>
            <?php endforeach; ?>
        </div>

        <!-- Database Status -->
        <div class="status-card">
            <h3>🗄️ Database</h3>
            <div class="status-item">
                <span>MySQL Connection</span>
                <span class="<?php echo $dbStatus['connection'] ? 'status-ok' : 'status-error'; ?>">
                    <?php echo $dbStatus['connection'] ? '✅ Connected' : '❌ Failed'; ?>
                </span>
            </div>

            <?php if ($dbStatus['connection']): ?>
                <div class="status-item">
                    <span>Database Name</span>
                    <span class="status-ok">token_trade_db</span>
                </div>
                <div class="status-item">
                    <span>Total Users</span>
                    <span class="status-ok"><?php echo $dbStatus['user_count']; ?></span>
                </div>

                <?php foreach ($dbStatus['tables'] as $table => $exists): ?>
                <div class="status-item">
                    <span>Table: <?php echo $table; ?></span>
                    <span class="<?php echo $exists ? 'status-ok' : 'status-error'; ?>">
                        <?php echo $exists ? '✅ Exists' : '❌ Missing'; ?>
                    </span>
                </div>
                <?php
                    if (!$exists) {
                        $overallStatus = false;
                        $issues[] = "Table $table missing";
                    }
                ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="status-item">
                    <span>Error</span>
                    <span class="status-error"><?php echo $dbStatus['error'] ?? 'Unknown error'; ?></span>
                </div>
                <?php
                    $overallStatus = false;
                    $issues[] = "Database connection failed";
                ?>
            <?php endif; ?>
        </div>

        <!-- File Permissions -->
        <div class="status-card">
            <h3>📁 File System</h3>
            <?php foreach ($filePermissions as $file => $status): ?>
            <div class="status-item">
                <span><?php echo basename($file); ?></span>
                <span class="<?php echo ($status['exists'] && $status['readable']) ? 'status-ok' : 'status-error'; ?>">
                    <?php
                        if (!$status['exists']) {
                            echo '❌ Missing';
                            $overallStatus = false;
                            $issues[] = "File $file missing";
                        } elseif (!$status['readable']) {
                            echo '❌ Not Readable';
                            $overallStatus = false;
                            $issues[] = "File $file not readable";
                        } else {
                            echo '✅ OK';
                        }
                    ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- API Endpoints -->
        <div class="status-card">
            <h3>🔌 API Endpoints</h3>
            <?php foreach ($apiEndpoints as $name => $exists): ?>
            <div class="status-item">
                <span><?php echo ucfirst($name); ?> API</span>
                <span class="<?php echo $exists ? 'status-ok' : 'status-error'; ?>">
                    <?php echo $exists ? '✅ Available' : '❌ Missing'; ?>
                </span>
            </div>
            <?php
                if (!$exists) {
                    $overallStatus = false;
                    $issues[] = "$name API endpoint missing";
                }
            ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Overall Status -->
    <div class="overall-status <?php echo $overallStatus ? 'overall-ok' : 'overall-error'; ?>">
        <?php if ($overallStatus): ?>
            <h2>🎉 System Status: ALL GOOD!</h2>
            <p>Your Token Trade authentication system is ready to use!</p>
        <?php else: ?>
            <h2>⚠️ System Status: ISSUES FOUND</h2>
            <p>Please resolve the following issues:</p>
            <ul style="text-align: left; display: inline-block;">
                <?php foreach ($issues as $issue): ?>
                    <li><?php echo $issue; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
        <h3>🔗 Quick Links</h3>
        <a href="setup-database.php">🛠️ Setup Database</a>
        <a href="test-connection.php">🔍 Test Connection</a>
        <a href="test-registration.php">🧪 Test APIs</a>
        <a href="/phpmyadmin" target="_blank">🗄️ phpMyAdmin</a>
        <a href="/" target="_blank">🏠 XAMPP Home</a>
    </div>

    <!-- Instructions -->
    <?php if (!$overallStatus): ?>
    <div class="status-card">
        <h3>🆘 Troubleshooting</h3>
        <ul>
            <li><strong>Database connection failed:</strong> Check if MySQL is running in XAMPP Control Panel</li>
            <li><strong>Missing tables:</strong> Run the <a href="setup-database.php">database setup script</a></li>
            <li><strong>Missing files:</strong> Ensure all backend files are copied to the correct directory</li>
            <li><strong>PHP extensions:</strong> Enable required extensions in php.ini</li>
        </ul>

        <h4>💡 Quick Fixes:</h4>
        <ol>
            <li>Restart Apache and MySQL in XAMPP Control Panel</li>
            <li>Run <a href="setup-database.php">setup-database.php</a> to create tables</li>
            <li>Check file permissions and folder structure</li>
            <li>Verify you copied files to the correct htdocs location</li>
        </ol>
    </div>
    <?php endif; ?>

    <div style="text-align: center; margin: 20px 0; color: #666;">
        <small>Last checked: <?php echo date('Y-m-d H:i:s'); ?></small>
    </div>
</body>
</html>
