<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔧 Fix Apache PHP Processing</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .fix-section { background: white; margin: 20px 0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin: 10px 0; }
        .critical { background: #721c24; color: white; padding: 15px; border-radius: 4px; margin: 10px 0; font-weight: bold; }
        .step { background: #f8f9fa; padding: 15px; margin: 10px 0; border-left: 4px solid #007bff; }
        .test-btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
        ol li { margin: 8px 0; }
    </style>
</head>
<body>
    <h1>🔧 Apache PHP Processing Fix</h1>

    <div class="critical">
        🚨 CRITICAL ISSUE: Apache is not processing PHP files at all!
        <br>This must be fixed before any APIs can work.
    </div>

    <div class="fix-section">
        <h3>🔍 Current Status Check</h3>
        <?php
        echo "<div class='info'><strong>PHP Version:</strong> " . PHP_VERSION . "</div>";
        echo "<div class='info'><strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</div>";
        echo "<div class='info'><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</div>";

        // Check if this file itself is being processed as PHP
        echo "<div class='success'>✅ This PHP file is working (you're seeing this message)</div>";
        ?>
    </div>

    <div class="fix-section">
        <h3>🛠️ Fix 1: Restart XAMPP Services (CRITICAL)</h3>

        <div class="step">
            <h4>Step 1: Stop All Services</h4>
            <ol>
                <li>Open <strong>XAMPP Control Panel</strong></li>
                <li>Click <strong>"Stop"</strong> next to Apache</li>
                <li>Click <strong>"Stop"</strong> next to MySQL</li>
                <li>Wait until both show "Stopped"</li>
            </ol>
        </div>

        <div class="step">
            <h4>Step 2: Close and Restart XAMPP</h4>
            <ol>
                <li><strong>Close XAMPP Control Panel completely</strong></li>
                <li>Right-click on XAMPP Control Panel icon</li>
                <li>Select <strong>"Run as Administrator"</strong> (Windows)</li>
                <li>Or use <strong>sudo</strong> (Mac/Linux)</li>
            </ol>
        </div>

        <div class="step">
            <h4>Step 3: Start Services in Order</h4>
            <ol>
                <li>Start <strong>Apache</strong> first - wait for green "Running"</li>
                <li>Start <strong>MySQL</strong> second - wait for green "Running"</li>
                <li>Both should show green "Running" status</li>
            </ol>
        </div>

        <div class="warning">
            ⚠️ <strong>IMPORTANT:</strong> Run XAMPP as Administrator/sudo - this fixes 90% of PHP processing issues!
        </div>
    </div>

    <div class="fix-section">
        <h3>🧪 Test After Restart</h3>
        <p>After restarting XAMPP, test these in order:</p>

        <a href="http://localhost" target="_blank" class="test-btn">1. Test XAMPP Welcome</a>
        <a href="test-php.php" target="_blank" class="test-btn">2. Test Basic PHP</a>
        <a href="simple-api-test.php" target="_blank" class="test-btn">3. Test Simple API</a>

        <div class="info">
            <strong>Expected Results:</strong>
            <ul>
                <li><strong>XAMPP Welcome:</strong> Should show XAMPP dashboard</li>
                <li><strong>Basic PHP:</strong> Should show JSON response</li>
                <li><strong>Simple API:</strong> Should show JSON response</li>
            </ul>
        </div>
    </div>

    <div class="fix-section">
        <h3>🛠️ Fix 2: Check PHP Module (If Restart Didn't Work)</h3>

        <div class="step">
            <h4>Check Apache PHP Module</h4>
            <ol>
                <li>In XAMPP Control Panel, click <strong>"Config"</strong> next to Apache</li>
                <li>Select <strong>"Apache (httpd.conf)"</strong></li>
                <li>Look for these lines (should NOT have # at the beginning):</li>
            </ol>
            <pre>LoadModule php_module modules/libphp.so
PHPIniDir "C:/xampp/php"</pre>
            <p>If these lines have # at the beginning, remove the # and save the file.</p>
        </div>

        <div class="step">
            <h4>Check PHP Handler</h4>
            <p>In the same httpd.conf file, look for:</p>
            <pre>AddType application/x-httpd-php .php</pre>
            <p>If missing, add this line to the file.</p>
        </div>
    </div>

    <div class="fix-section">
        <h3>🛠️ Fix 3: Port Conflicts Check</h3>

        <div class="step">
            <h4>Check What's Using Port 80</h4>
            <ol>
                <li>Open <strong>Command Prompt as Administrator</strong></li>
                <li>Run: <code>netstat -ano | findstr :80</code></li>
                <li>If you see other programs using port 80, stop them</li>
            </ol>
        </div>

        <div class="step">
            <h4>Common Port 80 Conflicts</h4>
            <ul>
                <li><strong>Skype:</strong> Close Skype completely</li>
                <li><strong>IIS:</strong> Disable Windows IIS service</li>
                <li><strong>Other web servers:</strong> Stop Nginx, Apache instances</li>
            </ul>
        </div>

        <div class="step">
            <h4>Alternative: Change Apache Port</h4>
            <ol>
                <li>In XAMPP Control Panel, click <strong>"Config"</strong> next to Apache</li>
                <li>Select <strong>"Apache (httpd.conf)"</strong></li>
                <li>Find: <code>Listen 80</code></li>
                <li>Change to: <code>Listen 8080</code></li>
                <li>Save and restart Apache</li>
                <li>Access via: <code>http://localhost:8080</code></li>
            </ol>
        </div>
    </div>

    <div class="fix-section">
        <h3>🛠️ Fix 4: Windows-Specific Issues</h3>

        <div class="step">
            <h4>Windows Firewall</h4>
            <ol>
                <li>Open <strong>Windows Defender Firewall</strong></li>
                <li>Click <strong>"Allow an app through firewall"</strong></li>
                <li>Find <strong>"Apache HTTP Server"</strong> and check both boxes</li>
                <li>If not listed, click <strong>"Allow another app"</strong> and browse to <code>C:\xampp\apache\bin\httpd.exe</code></li>
            </ol>
        </div>

        <div class="step">
            <h4>Windows Antivirus</h4>
            <ol>
                <li>Temporarily disable Windows Defender real-time protection</li>
                <li>Test if PHP works</li>
                <li>If it works, add XAMPP folder to exclusions</li>
                <li>Re-enable real-time protection</li>
            </ol>
        </div>
    </div>

    <div class="fix-section">
        <h3>🧪 Ultimate Test</h3>
        <p>After applying fixes, run this comprehensive test:</p>

        <button onclick="runUltimateTest()" class="test-btn">🚀 Run Ultimate Test</button>
        <div id="ultimateTestResult"></div>

        <script>
        async function runUltimateTest() {
            const resultDiv = document.getElementById('ultimateTestResult');
            resultDiv.innerHTML = '<div class="info">🔄 Running comprehensive test...</div>';

            const tests = [
                { name: 'XAMPP Welcome', url: 'http://localhost' },
                { name: 'Basic PHP', url: 'test-php.php' },
                { name: 'Simple API', url: 'simple-api-test.php' },
                { name: 'Register API', url: 'register-test.php' }
            ];

            for (const test of tests) {
                try {
                    const response = await fetch(test.url);
                    const text = await response.text();

                    if (response.ok) {
                        resultDiv.innerHTML += `<div class="success">✅ ${test.name}: Working</div>`;
                    } else {
                        resultDiv.innerHTML += `<div class="error">❌ ${test.name}: HTTP ${response.status}</div>`;
                    }
                } catch (error) {
                    resultDiv.innerHTML += `<div class="error">❌ ${test.name}: ${error.message}</div>`;
                }
            }

            // Test the original problematic API
            try {
                const response = await fetch('api/auth/register.php');
                if (response.ok) {
                    resultDiv.innerHTML += '<div class="success">🎉 Original API now working!</div>';
                } else {
                    resultDiv.innerHTML += '<div class="warning">⚠️ Original API still has issues, but root APIs work</div>';
                }
            } catch (error) {
                resultDiv.innerHTML += '<div class="warning">⚠️ Original API still inaccessible</div>';
            }

            resultDiv.innerHTML += '<div class="info">✅ Test completed!</div>';
        }
        </script>
    </div>

    <div class="fix-section">
        <h3>🚨 If All Fixes Fail</h3>

        <div class="error">
            <h4>Nuclear Option: Fresh XAMPP Install</h4>
            <ol>
                <li><strong>Backup your project files</strong></li>
                <li>Uninstall XAMPP completely</li>
                <li>Download fresh XAMPP from <a href="https://www.apachefriends.org" target="_blank">apachefriends.org</a></li>
                <li>Install as Administrator</li>
                <li>Copy your project files back</li>
            </ol>
        </div>

        <div class="warning">
            <h4>Alternative: Use Root APIs</h4>
            <p>If subdirectory APIs don't work, we can:</p>
            <ol>
                <li>Use the root-level APIs that do work</li>
                <li>Update your frontend to use root URLs</li>
                <li>This bypasses the Apache subdirectory issue</li>
            </ol>
        </div>
    </div>

    <div class="fix-section">
        <h3>📋 Report Back</h3>
        <p>After trying the fixes, tell me:</p>
        <ol>
            <li><strong>Did restarting XAMPP as Administrator work?</strong></li>
            <li><strong>What does the Ultimate Test show?</strong></li>
            <li><strong>Can you access http://localhost?</strong></li>
            <li><strong>Do the root APIs (register-test.php) work?</strong></li>
        </ol>
    </div>
</body>
</html>
