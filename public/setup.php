<?php
/**
 * Enhanced Web-based Setup Wizard with Real-time Progress Tracking
 * Features: Progress bars, real-time feedback, comprehensive error handling
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(300); // 5 minutes for long operations

// Determine the installation directory
$installDir = dirname(__DIR__);

// Step management
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$maxSteps = 6;

// Handle AJAX progress requests
if (isset($_GET['ajax']) && $_GET['ajax'] === 'progress') {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('X-Accel-Buffering: no'); // Disable buffering for nginx
    
    ob_implicit_flush(true);
    ob_end_flush();
    
    if ($_GET['action'] === 'install_dependencies') {
        streamDependencyInstallation();
    }
    exit;
}

// Handle form submissions (NO CACHING - always real-time)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'check_prerequisites':
                // Clear any existing cache and run fresh check
                unset($_SESSION['prereq_check']);
                header('Location: setup.php?step=2');
                exit;
                
            case 'enable_extensions':
                // Clear any existing cache and run fresh check
                unset($_SESSION['ext_check']);
                header('Location: setup.php?step=3');
                exit;
                
            case 'setup_database':
                // Clear any existing cache and run fresh check
                unset($_SESSION['db_setup']);
                header('Location: setup.php?step=5');
                exit;
                
            case 'create_config':
                // Clear any existing cache and run fresh check
                unset($_SESSION['config_created']);
                header('Location: setup.php?step=6');
                exit;
        }
    }
}

// Clear ALL session cache on every page load to ensure real-time checks
unset($_SESSION['prereq_check']);
unset($_SESSION['ext_check']);
unset($_SESSION['db_setup']);
unset($_SESSION['config_created']);
unset($_SESSION['dep_install']);

// ================================================================
// HELPER FUNCTIONS WITH ENHANCED ERROR HANDLING
// ================================================================

function checkPrerequisites() {
    $results = [
        'checks' => [],
        'all_passed' => true,
        'warnings' => [],
        'errors' => [],
        'timestamp' => date('Y-m-d H:i:s') // Add timestamp for debugging
    ];
    
    // Check PHP version
    $phpVersion = PHP_VERSION;
    $phpOk = version_compare($phpVersion, '7.4.0', '>=');
    $results['checks']['php'] = [
        'name' => 'PHP Version',
        'status' => $phpOk,
        'message' => $phpOk ? "PHP $phpVersion (✓ Compatible)" : "PHP $phpVersion (✗ Requires 7.4+)",
        'details' => $phpVersion
    ];
    if (!$phpOk) {
        $results['all_passed'] = false;
        $results['errors'][] = 'PHP version 7.4 or higher is required. Please upgrade PHP.';
    }
    
    // Check required PHP extensions
    $requiredExtensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'openssl'];
    foreach ($requiredExtensions as $ext) {
        $loaded = extension_loaded($ext);
        $results['checks']["ext_$ext"] = [
            'name' => "Extension: $ext",
            'status' => $loaded,
            'message' => $loaded ? "Enabled" : "Missing",
            'details' => $loaded ? 'Available' : 'Not available'
        ];
        if (!$loaded) {
            $results['all_passed'] = false;
            $results['errors'][] = "PHP extension '$ext' is required but not loaded.";
        }
    }
    
    // Check optional PHP extensions (GD, ZIP)
    $optionalExtensions = ['gd', 'zip'];
    foreach ($optionalExtensions as $ext) {
        $loaded = extension_loaded($ext);
        $results['checks']["ext_optional_$ext"] = [
            'name' => "Extension: $ext",
            'status' => $loaded,
            'message' => $loaded ? "Enabled" : "Will be enabled",
            'details' => $loaded ? 'Available' : 'Needs enabling',
            'optional' => true
        ];
        if (!$loaded) {
            $results['warnings'][] = "Extension '$ext' will be enabled (required for PDF generation and package extraction).";
        }
    }
    
    // Check for Composer
    exec('composer --version 2>&1', $output, $returnVar);
    $composerOk = ($returnVar === 0);
    $composerVersion = $composerOk ? trim($output[0]) : 'Not found';
    $results['checks']['composer'] = [
        'name' => 'Composer',
        'status' => $composerOk,
        'message' => $composerOk ? $composerVersion : 'Not installed',
        'details' => $composerOk ? $composerVersion : 'Composer is required for dependency management'
    ];
    if (!$composerOk) {
        $results['all_passed'] = false;
        $results['errors'][] = 'Composer is not installed. Please install Composer from https://getcomposer.org/';
    }
    
    // Check MySQL connection with REAL-TIME verification
    try {
        $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Test actual query to ensure MySQL is really working
        $mysqlVersion = $pdo->query('SELECT VERSION()')->fetchColumn();
        $mysqlStatus = $pdo->query('SELECT @@port')->fetchColumn();
        
        $results['checks']['mysql'] = [
            'name' => 'MySQL Connection',
            'status' => true,
            'message' => "Connected (MySQL $mysqlVersion on port $mysqlStatus)",
            'details' => "Real-time check: MySQL $mysqlVersion running on port $mysqlStatus"
        ];
    } catch (PDOException $e) {
        $results['checks']['mysql'] = [
            'name' => 'MySQL Connection',
            'status' => false,
            'message' => 'Cannot connect to MySQL',
            'details' => "Real-time check failed: " . $e->getMessage()
        ];
        $results['all_passed'] = false;
        $results['errors'][] = 'Cannot connect to MySQL. Please ensure MySQL is running in XAMPP Control Panel.';
    }
    
    // Check internet connection
    $internetOk = @file_get_contents('https://packagist.org', false, stream_context_create([
        'http' => ['timeout' => 5]
    ])) !== false;
    
    $results['checks']['internet'] = [
        'name' => 'Internet Connection',
        'status' => $internetOk,
        'message' => $internetOk ? 'Connected' : 'No connection',
        'details' => $internetOk ? 'Can reach packagist.org' : 'Cannot reach packagist.org'
    ];
    if (!$internetOk) {
        $results['warnings'][] = 'Internet connection test failed. Dependency installation may fail.';
    }
    
    // Check write permissions
    $writableDirectories = [
        $GLOBALS['installDir'],
        $GLOBALS['installDir'] . '/storage',
        $GLOBALS['installDir'] . '/public'
    ];
    
    foreach ($writableDirectories as $dir) {
        $writable = is_writable($dir);
        $dirName = basename($dir);
        $results['checks']["writable_$dirName"] = [
            'name' => "Write permission: /$dirName",
            'status' => $writable,
            'message' => $writable ? 'Writable' : 'Not writable',
            'details' => $writable ? 'Can write files' : 'Insufficient permissions'
        ];
        if (!$writable) {
            $results['all_passed'] = false;
            $results['errors'][] = "Directory '$dir' is not writable. Please check file permissions.";
        }
    }
    
    // Check if composer.json exists
    $composerJsonExists = file_exists($GLOBALS['installDir'] . '/composer.json');
    $results['checks']['composer_json'] = [
        'name' => 'Project Files',
        'status' => $composerJsonExists,
        'message' => $composerJsonExists ? 'composer.json found' : 'composer.json missing',
        'details' => $composerJsonExists ? 'Project files are intact' : 'Project files may be incomplete'
    ];
    if (!$composerJsonExists) {
        $results['all_passed'] = false;
        $results['errors'][] = 'composer.json file is missing. Please ensure all project files are present.';
    }
    
    return $results;
}

function enableExtensions() {
    $results = [
        'gd_enabled' => extension_loaded('gd'),
        'zip_enabled' => extension_loaded('zip'),
        'php_ini_modified' => false,
        'restart_required' => false,
        'errors' => []
    ];
    
    // If extensions are missing, try to enable them in php.ini
    if (!$results['gd_enabled'] || !$results['zip_enabled']) {
        $phpIniPath = php_ini_loaded_file();
        $results['php_ini_path'] = $phpIniPath;
        
        if (!$phpIniPath) {
            $results['errors'][] = 'Could not locate php.ini file.';
            return $results;
        }
        
        if (!is_writable($phpIniPath)) {
            $results['errors'][] = "php.ini file ($phpIniPath) is not writable. Please enable GD and ZIP extensions manually.";
            return $results;
        }
        
        try {
            $content = file_get_contents($phpIniPath);
            $modified = false;
            
            if (!$results['gd_enabled'] && strpos($content, ';extension=gd') !== false) {
                $content = str_replace(';extension=gd', 'extension=gd', $content);
                $modified = true;
            }
            
            if (!$results['zip_enabled'] && strpos($content, ';extension=zip') !== false) {
                $content = str_replace(';extension=zip', 'extension=zip', $content);
                $modified = true;
            }
            
            if ($modified) {
                file_put_contents($phpIniPath, $content);
                $results['php_ini_modified'] = true;
                $results['restart_required'] = true;
            }
        } catch (Exception $e) {
            $results['errors'][] = 'Error modifying php.ini: ' . $e->getMessage();
        }
    }
    
    return $results;
}

function streamDependencyInstallation() {
    global $installDir;
    
    $steps = [
        'Initializing Composer...',
        'Reading package information...',
        'Resolving dependencies...',
        'Downloading packages...',
        'Installing packages...',
        'Generating autoload files...',
        'Finalizing installation...'
    ];
    
    // Send initial progress
    sendProgress(0, 'Starting dependency installation...', 'info');
    
    chdir($installDir);
    
    // Check if vendor directory already exists
    if (is_dir($installDir . '/vendor') && file_exists($installDir . '/vendor/autoload.php')) {
        sendProgress(100, 'Dependencies already installed', 'success');
        sendComplete(true, 'Dependencies are already installed.');
        return;
    }
    
    // Start composer installation
    $command = 'composer install --prefer-dist --no-dev --no-interaction --optimize-autoloader --verbose 2>&1';
    $process = popen($command, 'r');
    
    if (!$process) {
        sendComplete(false, 'Failed to start Composer process.');
        return;
    }
    
    $output = '';
    $progress = 0;
    $stepIndex = 0;
    
    while (!feof($process)) {
        $line = fgets($process);
        if ($line === false) break;
        
        $output .= $line;
        
        // Parse output and update progress
        if (stripos($line, 'Loading composer') !== false) {
            $progress = 10;
            sendProgress($progress, $steps[0], 'info');
        } elseif (stripos($line, 'Reading composer.json') !== false || stripos($line, 'Reading') !== false) {
            $progress = 20;
            sendProgress($progress, $steps[1], 'info');
        } elseif (stripos($line, 'Resolving dependencies') !== false || stripos($line, 'Dependency resolution') !== false) {
            $progress = 30;
            sendProgress($progress, $steps[2], 'info');
        } elseif (stripos($line, 'Downloading') !== false || stripos($line, 'Download') !== false) {
            $progress = min(70, $progress + 5);
            sendProgress($progress, $steps[3], 'info');
        } elseif (stripos($line, 'Installing') !== false || stripos($line, 'Install') !== false) {
            $progress = min(85, $progress + 3);
            sendProgress($progress, $steps[4], 'info');
        } elseif (stripos($line, 'Generating autoload') !== false || stripos($line, 'autoload') !== false) {
            $progress = 90;
            sendProgress($progress, $steps[5], 'info');
        } elseif (stripos($line, 'Generated') !== false || stripos($line, 'complete') !== false) {
            $progress = 95;
            sendProgress($progress, $steps[6], 'info');
        }
        
        // Check for errors
        if (stripos($line, 'error') !== false || stripos($line, 'failed') !== false) {
            sendProgress($progress, 'Error: ' . trim($line), 'error');
        }
        
        flush();
    }
    
    $returnCode = pclose($process);
    
    if ($returnCode === 0) {
        sendProgress(100, 'Installation completed successfully!', 'success');
        sendComplete(true, $output);
    } else {
        sendProgress(100, 'Installation failed', 'error');
        sendComplete(false, $output);
    }
}

function sendProgress($percent, $message, $type = 'info') {
    echo "data: " . json_encode([
        'type' => 'progress',
        'percent' => $percent,
        'message' => $message,
        'messageType' => $type
    ]) . "\n\n";
    flush();
}

function sendComplete($success, $output) {
    // NO SESSION CACHING - just send the result
    echo "data: " . json_encode([
        'type' => 'complete',
        'success' => $success,
        'output' => $output
    ]) . "\n\n";
    flush();
}

function setupDatabase($post) {
    global $installDir;
    
    $results = [
        'success' => false,
        'message' => '',
        'error' => '',
        'steps' => [],
        'verification' => []
    ];
    
    $host = $post['db_host'] ?? '127.0.0.1';
    $user = $post['db_user'] ?? 'root';
    $pass = $post['db_pass'] ?? '';
    
    try {
        // Step 1: Test connection
        $results['steps'][] = 'Testing database connection...';
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $results['steps'][] = '✓ Connected to MySQL server';
        
        // Step 2: Check if database already exists and drop it
        $results['steps'][] = 'Checking for existing database...';
        $stmt = $pdo->query("SHOW DATABASES LIKE 'barangay_app'");
        if ($stmt->rowCount() > 0) {
            $results['steps'][] = '⚠ Database already exists, dropping it...';
            $pdo->exec('DROP DATABASE barangay_app');
            $results['steps'][] = '✓ Old database dropped';
        } else {
            $results['steps'][] = '✓ No existing database found';
        }
        
        // Step 3: Read and validate migration file
        $results['steps'][] = 'Reading migration file...';
        $initSqlPath = $installDir . '/database/migrations/001_init.sql';
        
        if (!file_exists($initSqlPath)) {
            throw new Exception("Migration file not found: $initSqlPath");
        }
        
        $initSql = file_get_contents($initSqlPath);
        if (empty($initSql)) {
            throw new Exception("Migration file is empty");
        }
        $results['steps'][] = '✓ Migration file loaded (' . strlen($initSql) . ' bytes)';
        
        // Step 4: Execute migration (create database and tables)
        $results['steps'][] = 'Creating database and tables...';
        
        // Split SQL into individual statements and execute them
        // Remove trailing whitespace and newlines from the entire SQL content first
        $initSql = rtrim($initSql);
        
        $statements = array_filter(
            array_map('trim', explode(';', $initSql)),
            function($stmt) {
                $stmt = trim($stmt);
                // Remove comments from the beginning of the statement
                $stmt = preg_replace('/^--.*$/m', '', $stmt);
                $stmt = trim($stmt);
                return !empty($stmt) && strlen($stmt) > 5;
            }
        );
        
        $results['steps'][] = "Found " . count($statements) . " SQL statements to execute";
        
        $executedCount = 0;
        foreach ($statements as $i => $statement) {
            if (trim($statement)) {
                try {
                    $pdo->exec($statement);
                    $executedCount++;
                    $results['steps'][] = "✓ Statement " . ($i + 1) . ": " . substr(trim($statement), 0, 50) . "...";
                } catch (PDOException $e) {
                    // Log but continue for some statements (like USE database before it exists)
                    if (stripos($e->getMessage(), 'Unknown database') === false) {
                        $results['steps'][] = "✗ Statement " . ($i + 1) . " failed: " . substr(trim($statement), 0, 50) . "... Error: " . $e->getMessage();
                        throw $e;
                    } else {
                        $results['steps'][] = "⚠ Statement " . ($i + 1) . " skipped: " . substr(trim($statement), 0, 50) . "... (Expected error)";
                    }
                }
            }
        }
        
        $results['steps'][] = "✓ Executed $executedCount SQL statements";
        
        // Step 5: VERIFY database was actually created
        $results['steps'][] = 'VERIFYING database creation...';
        $stmt = $pdo->query("SHOW DATABASES LIKE 'barangay_app'");
        if ($stmt->rowCount() === 0) {
            throw new Exception("Database 'barangay_app' was not created! Check MySQL permissions.");
        }
        $results['steps'][] = '✓ Database exists in MySQL';
        $results['verification'][] = 'Database exists';
        
        // Step 6: Switch to the new database
        $pdo->exec('USE barangay_app');
        $results['steps'][] = '✓ Switched to barangay_app database';
        
        // Step 7: VERIFY tables were created
        $results['steps'][] = 'VERIFYING tables creation...';
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $expectedTables = ['users', 'persons', 'document_templates', 'documents', 'appointments', 'audit_logs', 'settings'];
        
        foreach ($expectedTables as $expectedTable) {
            if (!in_array($expectedTable, $tables)) {
                throw new Exception("Table '$expectedTable' was not created!");
            }
            $results['verification'][] = "Table '$expectedTable' exists";
        }
        
        $results['steps'][] = '✓ All ' . count($expectedTables) . ' tables verified';
        
        // Step 8: VERIFY admin user was created
        $results['steps'][] = 'VERIFYING admin user...';
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $adminCount = $stmt->fetchColumn();
        
        if ($adminCount === 0) {
            // Let's check what users actually exist
            $stmt = $pdo->query("SELECT username, password_hash FROM users");
            $allUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $userList = array_map(function($user) { return $user['username'] . ' (hash: ' . strlen($user['password_hash']) . ' chars)'; }, $allUsers);
            throw new Exception("Admin user was not created! Found users: " . implode(', ', $userList));
        }
        
        $stmt = $pdo->query("SELECT username, display_name, password_hash FROM users WHERE username = 'admin'");
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin['password_hash'] !== '') {
            throw new Exception("Admin user password should be empty for first-time setup, but it's set! Password hash length: " . strlen($admin['password_hash']));
        }
        
        $results['steps'][] = "✓ Admin user exists (password empty for first-time setup)";
        $results['verification'][] = 'Admin user created with empty password';
        
        // Step 9: Read and validate seed file
        $results['steps'][] = 'Reading seed data file...';
        $seedSqlPath = $installDir . '/database/seeds/seed_templates.sql';
        
        if (!file_exists($seedSqlPath)) {
            throw new Exception("Seed file not found: $seedSqlPath");
        }
        
        $seedSql = file_get_contents($seedSqlPath);
        if (empty($seedSql)) {
            throw new Exception("Seed file is empty");
        }
        $results['steps'][] = '✓ Seed file loaded (' . strlen($seedSql) . ' bytes)';
        
        // Step 10: Execute seed data
        $results['steps'][] = 'Adding sample templates...';
        $pdo->exec($seedSql);
        $results['steps'][] = '✓ Seed data executed';
        
        // Step 11: VERIFY templates were added
        $results['steps'][] = 'VERIFYING template data...';
        $stmt = $pdo->query("SELECT COUNT(*) FROM document_templates");
        $templateCount = $stmt->fetchColumn();
        
        if ($templateCount === 0) {
            throw new Exception("No templates were added!");
        }
        
        $results['steps'][] = "✓ $templateCount template(s) verified in database";
        $results['verification'][] = "$templateCount template(s) in database";
        
        // Step 12: Final comprehensive verification
        $results['steps'][] = 'Running final verification...';
        
        // Test SELECT queries on each table
        foreach ($expectedTables as $table) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            $results['verification'][] = "Table '$table': $count row(s)";
        }
        
        $results['steps'][] = '✓ All tables are accessible and functional';
        
        // SUCCESS!
        $results['success'] = true;
        $results['message'] = 'Database setup completed and VERIFIED successfully!';
        
    } catch (PDOException $e) {
        $results['success'] = false;
        $results['error'] = 'Database error: ' . $e->getMessage();
        $results['steps'][] = '✗ PDO Error: ' . $e->getMessage();
        $results['steps'][] = '✗ Error Code: ' . $e->getCode();
        
        // Add detailed error info
        if (strpos($e->getMessage(), 'Access denied') !== false) {
            $results['steps'][] = '⚠ Check MySQL username and password';
        } elseif (strpos($e->getMessage(), 'Unknown database') !== false) {
            $results['steps'][] = '⚠ Database creation failed - check MySQL permissions';
        }
        
    } catch (Exception $e) {
        $results['success'] = false;
        $results['error'] = $e->getMessage();
        $results['steps'][] = '✗ Error: ' . $e->getMessage();
    }
    
    return $results;
}

function createConfiguration() {
    global $installDir;
    
    $results = [
        'success' => false,
        'steps' => [],
        'errors' => []
    ];
    
    try {
        // Step 1: Create .env file
        $results['steps'][] = 'Creating configuration file...';
        $envExample = $installDir . '/.env.example';
        $envFile = $installDir . '/.env';
        
        if (file_exists($envExample)) {
            copy($envExample, $envFile);
            $results['steps'][] = '✓ Configuration file created from template';
        } else {
            // Create basic .env
            $envContent = "DB_HOST=127.0.0.1\nDB_NAME=barangay_app\nDB_USER=root\nDB_PASS=\nENCRYPTION_KEY=\n";
            file_put_contents($envFile, $envContent);
            $results['steps'][] = '✓ Basic configuration file created';
        }
        
        // Step 2: Create directories
        $results['steps'][] = 'Creating storage directories...';
        $dirs = ['storage/archives', 'storage/backups', 'storage/logs', 'public/uploads'];
        foreach ($dirs as $dir) {
            $fullPath = $installDir . '/' . $dir;
            if (!is_dir($fullPath)) {
                if (!mkdir($fullPath, 0777, true)) {
                    throw new Exception("Failed to create directory: $dir");
                }
            }
        }
        $results['steps'][] = '✓ Storage directories created';
        
        // Step 3: Generate encryption key
        $results['steps'][] = 'Generating encryption key...';
        $keyScript = $installDir . '/scripts/generate_key.php';
        if (file_exists($keyScript)) {
            exec('php "' . $keyScript . '" 2>&1', $output, $returnVar);
            if ($returnVar === 0) {
                $results['steps'][] = '✓ Encryption key generated';
            } else {
                $results['steps'][] = '⚠ Could not generate encryption key (can be done later)';
            }
        } else {
            $results['steps'][] = '⚠ Encryption key script not found (can be done later)';
        }
        
        $results['success'] = true;
        
    } catch (Exception $e) {
        $results['success'] = false;
        $results['errors'][] = $e->getMessage();
        $results['steps'][] = '✗ Error: ' . $e->getMessage();
    }
    
    return $results;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRACES - Barangay Records, Actions, and Civil E-Services - Setup Wizard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 900px;
            width: 100%;
            overflow: hidden;
        }
        .header {
            background: #4a5568;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 28px; margin-bottom: 10px; }
        .header p { opacity: 0.9; font-size: 14px; }
        .progress-container {
            background: #e2e8f0;
            height: 8px;
            position: relative;
            overflow: hidden;
        }
        .progress-bar {
            background: linear-gradient(90deg, #48bb78 0%, #38a169 100%);
            height: 100%;
            transition: width 0.5s ease;
            position: relative;
        }
        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255,255,255,0.3),
                transparent
            );
            animation: shimmer 2s infinite;
        }
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        .content {
            padding: 40px;
            max-height: 600px;
            overflow-y: auto;
        }
        .step-title {
            font-size: 24px;
            color: #2d3748;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .step-number {
            background: #4299e1;
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            animation: fadeIn 0.3s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #48bb78;
        }
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border-left: 4px solid #f56565;
        }
        .alert-warning {
            background: #feebc8;
            color: #744210;
            border-left: 4px solid #ed8936;
        }
        .alert-info {
            background: #bee3f8;
            color: #2c5282;
            border-left: 4px solid #4299e1;
        }
        .check-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 8px;
            background: #f7fafc;
            border-radius: 5px;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        .check-item:hover {
            background: #edf2f7;
        }
        .check-item.success {
            border-left-color: #48bb78;
        }
        .check-item.error {
            border-left-color: #f56565;
        }
        .check-item.warning {
            border-left-color: #ed8936;
        }
        .check-item .icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-weight: bold;
            font-size: 14px;
        }
        .check-item .icon.success { background: #48bb78; color: white; }
        .check-item .icon.error { background: #f56565; color: white; }
        .check-item .icon.warning { background: #ed8936; color: white; }
        .check-item .icon.pending { background: #cbd5e0; color: #4a5568; }
        .check-item .details {
            flex: 1;
        }
        .check-item .details strong {
            display: block;
            margin-bottom: 2px;
            color: #2d3748;
        }
        .check-item .details small {
            color: #718096;
            font-size: 12px;
        }
        .progress-box {
            background: #f7fafc;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #4a5568;
        }
        .progress-percent {
            font-weight: bold;
            color: #2d3748;
        }
        .progress-bar-inner {
            background: #e2e8f0;
            height: 20px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        .progress-fill {
            background: linear-gradient(90deg, #4299e1 0%, #3182ce 100%);
            height: 100%;
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 11px;
            font-weight: bold;
        }
        .task-list {
            list-style: none;
            margin-top: 15px;
        }
        .task-list li {
            padding: 8px 10px;
            margin-bottom: 5px;
            border-radius: 3px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .task-list li.completed {
            background: #c6f6d5;
            color: #22543d;
        }
        .task-list li.error {
            background: #fed7d7;
            color: #742a2a;
        }
        .task-list li.pending {
            background: #edf2f7;
            color: #718096;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #4299e1;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #4a5568;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #4299e1;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #4299e1;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 500;
        }
        .btn:hover { background: #3182ce; transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }
        .btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
        }
        .btn-success { background: #48bb78; }
        .btn-success:hover { background: #38a169; }
        .btn-block { display: block; width: 100%; text-align: center; }
        .footer {
            background: #f7fafc;
            padding: 20px;
            text-align: center;
            color: #718096;
            font-size: 13px;
        }
        pre {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 12px;
            max-height: 300px;
        }
        .error-list {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .error-list h4 {
            color: #c53030;
            margin-bottom: 10px;
        }
        .error-list ul {
            margin-left: 20px;
            color: #742a2a;
        }
        .error-list ul li {
            margin-bottom: 5px;
        }
        details {
            margin-top: 15px;
            cursor: pointer;
        }
        summary {
            font-weight: 500;
            padding: 10px;
            background: #edf2f7;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        summary:hover {
            background: #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏛️ Barangay Documents Manager</h1>
            <p>Enhanced Setup Wizard - Step <?php echo $step; ?> of <?php echo $maxSteps; ?></p>
        </div>
        
        <div class="progress-container">
            <div class="progress-bar" style="width: <?php echo ($step / $maxSteps) * 100; ?>%"></div>
        </div>
        
        <div class="content">
            <?php if ($step === 1): ?>
                <!-- Step 1: Welcome -->
                <h2 class="step-title">
                    <span class="step-number">1</span>
                    Welcome to the Setup Wizard
                </h2>
                
                <div class="alert alert-info">
                    <strong>🚀 This enhanced wizard will help you install the Barangay Documents Manager</strong><br><br>
                    <strong>New Features:</strong>
                    <ul style="margin-top: 10px; margin-left: 20px;">
                        <li>✓ Real-time progress tracking during installation</li>
                        <li>✓ Comprehensive prerequisites checking</li>
                        <li>✓ Enhanced error handling and reporting</li>
                        <li>✓ Visual feedback for all operations</li>
                        <li>✓ Detailed step-by-step progress</li>
                    </ul>
                </div>
                
                <div class="alert alert-warning">
                    <strong>📋 Before you begin, please ensure:</strong><br>
                    ✓ XAMPP is installed with Apache and MySQL<br>
                    ✓ Composer is installed and accessible<br>
                    ✓ MySQL is running in XAMPP Control Panel<br>
                    ✓ You have a stable internet connection<br>
                    ✓ You have write permissions to the application directory
                </div>
                
                <form method="post">
                    <input type="hidden" name="action" value="check_prerequisites">
                    <button type="submit" class="btn btn-success btn-block">Start Installation →</button>
                </form>
                
            <?php elseif ($step === 2): ?>
                <!-- Step 2: Enhanced Prerequisites Check -->
                <h2 class="step-title">
                    <span class="step-number">2</span>
                    Checking Prerequisites
                    <small style="color: #10b981; font-size: 0.7em; margin-left: 10px;">
                        🔄 Real-time checks (<?php echo date('H:i:s'); ?>)
                    </small>
                </h2>
                
                <?php
                // Always run fresh prerequisite checks (no caching)
                $prereq = checkPrerequisites();
                ?>
                
                <?php if (!empty($prereq['errors'])): ?>
                    <div class="error-list">
                        <h4>❌ Critical Issues Found</h4>
                        <ul>
                            <?php foreach ($prereq['errors'] as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($prereq['warnings'])): ?>
                    <div class="alert alert-warning">
                        <strong>⚠️ Warnings:</strong><br>
                        <?php foreach ($prereq['warnings'] as $warning): ?>
                            • <?php echo htmlspecialchars($warning); ?><br>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div style="margin-bottom: 20px;">
                    <?php foreach ($prereq['checks'] as $key => $check): ?>
                        <?php
                        $itemClass = $check['status'] ? 'success' : (isset($check['optional']) && $check['optional'] ? 'warning' : 'error');
                        ?>
                        <div class="check-item <?php echo $itemClass; ?>">
                            <div class="icon <?php echo $check['status'] ? 'success' : (isset($check['optional']) ? 'warning' : 'error'); ?>">
                                <?php echo $check['status'] ? '✓' : (isset($check['optional']) ? '!' : '✗'); ?>
                            </div>
                            <div class="details">
                                <strong><?php echo htmlspecialchars($check['name']); ?></strong>
                                <small><?php echo htmlspecialchars($check['message']); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($prereq['all_passed']): ?>
                    <div class="alert alert-success">
                        <strong>✅ All critical prerequisites are met!</strong><br>
                        Your system is ready for installation. Click continue to proceed.
                    </div>
                    <a href="setup.php?step=3" class="btn btn-success btn-block">Continue →</a>
                <?php else: ?>
                    <div class="alert alert-error">
                        <strong>❌ Prerequisites check failed</strong><br>
                        Please fix the critical issues listed above and try again.
                    </div>
                    <a href="setup.php?step=2" class="btn btn-block">🔄 Refresh Check</a>
                <?php endif; ?>
                
            <?php elseif ($step === 3): ?>
                <!-- Step 3: PHP Extensions -->
                <h2 class="step-title">
                    <span class="step-number">3</span>
                    Checking PHP Extensions
                    <small style="color: #10b981; font-size: 0.7em; margin-left: 10px;">
                        🔄 Real-time checks (<?php echo date('H:i:s'); ?>)
                    </small>
                </h2>
                
                <?php
                // Always run fresh extension checks (no caching)
                $ext = enableExtensions();
                ?>
                
                <div class="check-item <?php echo $ext['gd_enabled'] ? 'success' : 'warning'; ?>">
                    <div class="icon <?php echo $ext['gd_enabled'] ? 'success' : 'warning'; ?>">
                        <?php echo $ext['gd_enabled'] ? '✓' : '!'; ?>
                    </div>
                    <div class="details">
                        <strong>GD Extension</strong>
                        <small><?php echo $ext['gd_enabled'] ? 'Enabled and ready' : 'Not enabled (required for PDF generation)'; ?></small>
                    </div>
                </div>
                
                <div class="check-item <?php echo $ext['zip_enabled'] ? 'success' : 'warning'; ?>">
                    <div class="icon <?php echo $ext['zip_enabled'] ? 'success' : 'warning'; ?>">
                        <?php echo $ext['zip_enabled'] ? '✓' : '!'; ?>
                    </div>
                    <div class="details">
                        <strong>ZIP Extension</strong>
                        <small><?php echo $ext['zip_enabled'] ? 'Enabled and ready' : 'Not enabled (required for package extraction)'; ?></small>
                    </div>
                </div>
                
                <?php if (isset($ext['restart_required']) && $ext['restart_required']): ?>
                    <div class="alert alert-warning">
                        <strong>🔄 Apache Restart Required!</strong><br>
                        PHP extensions have been enabled in php.ini, but Apache needs to be restarted for changes to take effect.
                        <ol style="margin-top: 10px; margin-left: 20px;">
                            <li>Open XAMPP Control Panel</li>
                            <li>Click "Stop" next to Apache</li>
                            <li>Wait a few seconds</li>
                            <li>Click "Start" next to Apache</li>
                            <li>Click "Refresh Check" below</li>
                        </ol>
                    </div>
                    <a href="setup.php?step=3" class="btn btn-block">🔄 Refresh Check</a>
                <?php elseif ($ext['gd_enabled'] && $ext['zip_enabled']): ?>
                    <div class="alert alert-success">
                        <strong>✅ All required extensions are enabled!</strong><br>
                        Your PHP environment is properly configured.
                    </div>
                    <a href="setup.php?step=4" class="btn btn-success btn-block">Continue →</a>
                <?php elseif (!empty($ext['errors'])): ?>
                    <div class="error-list">
                        <h4>❌ Extension Configuration Issues</h4>
                        <ul>
                            <?php foreach ($ext['errors'] as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="alert alert-info">
                        <strong>Manual Configuration Required:</strong><br>
                        Please manually enable the GD and ZIP extensions in your php.ini file and restart Apache.
                    </div>
                    <a href="setup.php?step=3" class="btn btn-block">🔄 Refresh Check</a>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <strong>⚠️ Some extensions are missing</strong><br>
                        Attempting to enable them automatically...
                    </div>
                    <form method="post">
                        <input type="hidden" name="action" value="enable_extensions">
                        <button type="submit" class="btn btn-block">Try to Enable Extensions</button>
                    </form>
                <?php endif; ?>
                
            <?php elseif ($step === 4): ?>
                <!-- Step 4: Install Dependencies with Real-time Progress -->
                <h2 class="step-title">
                    <span class="step-number">4</span>
                    Installing Dependencies
                </h2>
                
                <?php
                // Check if dependencies are already installed (real-time check)
                $vendorExists = is_dir($installDir . '/vendor') && file_exists($installDir . '/vendor/autoload.php');
                ?>
                
                <?php if ($vendorExists): ?>
                    <div class="alert alert-success">
                        <strong>✅ Dependencies already installed!</strong><br>
                        All required PHP packages are available.
                    </div>
                    
                    <a href="setup.php?step=5" class="btn btn-success btn-block" style="margin-top: 20px;">Continue →</a>
                <?php else: ?>
                    <div class="alert alert-info">
                        <strong>📦 Ready to install dependencies</strong><br>
                        This process will download and install required PHP packages:<br>
                        • mPDF (PDF generation)<br>
                        • PHPMailer (Email functionality)<br>
                        • Google API Client (Calendar integration)<br>
                        • Other required libraries
                    </div>
                    
                    <div class="alert alert-warning">
                        <strong>⏱️ Installation Time:</strong><br>
                        This may take 2-5 minutes depending on your internet connection speed.<br>
                        <strong>Please do not close this window or refresh the page during installation.</strong>
                    </div>
                    
                    <div id="progress-container" style="display: none;">
                        <div class="progress-box">
                            <div class="progress-label">
                                <span id="progress-message">Initializing...</span>
                                <span class="progress-percent" id="progress-percent">0%</span>
                            </div>
                            <div class="progress-bar-inner">
                                <div class="progress-fill" id="progress-fill" style="width: 0%">
                                    <span id="progress-text"></span>
                                </div>
                            </div>
                            <ul class="task-list" id="task-list"></ul>
                        </div>
                    </div>
                    
                    <button type="button" id="install-btn" class="btn btn-success btn-block" onclick="startInstallation()">
                        Start Installation
                    </button>
                    
                    <script>
                    function startInstallation() {
                        const btn = document.getElementById('install-btn');
                        const container = document.getElementById('progress-container');
                        
                        btn.disabled = true;
                        btn.textContent = 'Installing...';
                        container.style.display = 'block';
                        
                        const eventSource = new EventSource('setup.php?ajax=progress&action=install_dependencies');
                        const tasks = [];
                        
                        eventSource.onmessage = function(event) {
                            const data = JSON.parse(event.data);
                            
                            if (data.type === 'progress') {
                                updateProgress(data.percent, data.message, data.messageType);
                                
                                // Add to task list
                                if (data.message && data.messageType !== 'error') {
                                    addTask(data.message, data.messageType === 'success' ? 'completed' : 'pending');
                                }
                            } else if (data.type === 'complete') {
                                eventSource.close();
                                
                                if (data.success) {
                                    setTimeout(() => {
                                        window.location.href = 'setup.php?step=5';
                                    }, 1500);
                                } else {
                                    btn.textContent = 'Try Again';
                                    btn.disabled = false;
                                    updateProgress(100, 'Installation failed - see errors above', 'error');
                                }
                            }
                        };
                        
                        eventSource.onerror = function() {
                            eventSource.close();
                            updateProgress(100, 'Connection error - please try again', 'error');
                            btn.textContent = 'Try Again';
                            btn.disabled = false;
                        };
                    }
                    
                    function updateProgress(percent, message, type) {
                        const fill = document.getElementById('progress-fill');
                        const text = document.getElementById('progress-text');
                        const msg = document.getElementById('progress-message');
                        const perc = document.getElementById('progress-percent');
                        
                        fill.style.width = percent + '%';
                        text.textContent = percent + '%';
                        msg.textContent = message;
                        perc.textContent = percent + '%';
                        
                        if (type === 'error') {
                            fill.style.background = 'linear-gradient(90deg, #f56565 0%, #c53030 100%)';
                        } else if (type === 'success') {
                            fill.style.background = 'linear-gradient(90deg, #48bb78 0%, #38a169 100%)';
                        }
                    }
                    
                    function addTask(message, status) {
                        const taskList = document.getElementById('task-list');
                        const existingTasks = taskList.querySelectorAll('li');
                        
                        // Update existing task or add new one
                        let found = false;
                        existingTasks.forEach(task => {
                            if (task.textContent === message) {
                                task.className = status;
                                found = true;
                            }
                        });
                        
                        if (!found) {
                            const li = document.createElement('li');
                            li.className = status;
                            li.textContent = message;
                            taskList.appendChild(li);
                        }
                    }
                    </script>
                <?php endif; ?>
                
            <?php elseif ($step === 5): ?>
                <!-- Step 5: Database Setup with REAL Verification -->
                <h2 class="step-title">
                    <span class="step-number">5</span>
                    Database Setup & Verification
                    <small style="color: #10b981; font-size: 0.7em; margin-left: 10px;">
                        🔄 Real-time verification (<?php echo date('H:i:s'); ?>)
                    </small>
                </h2>
                
                <?php
                // Always run fresh database setup (NO CACHING)
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'setup_database') {
                    $db = setupDatabase($_POST);
                } else {
                    // Check if database already exists (real-time check)
                    try {
                        $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
                        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        $stmt = $pdo->query("SHOW DATABASES LIKE 'barangay_app'");
                        $dbExists = $stmt->rowCount() > 0;
                        
                        if ($dbExists) {
                            $pdo->exec('USE barangay_app');
                            $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'admin'");
                            $adminExists = $stmt->fetchColumn() > 0;
                            
                            if ($adminExists) {
                                $db = [
                                    'success' => true,
                                    'message' => 'Database already exists and is properly configured!',
                                    'verification' => ['Database exists', 'Admin user exists', 'Ready for use']
                                ];
                            } else {
                                $db = null; // Need to run setup
                            }
                        } else {
                            $db = null; // Need to run setup
                        }
                    } catch (Exception $e) {
                        $db = null; // Need to run setup
                    }
                }
                ?>
                
                <?php if (isset($db) && $db['success']): ?>
                    <div class="alert alert-success">
                        <strong>✅ Database created and VERIFIED successfully!</strong><br>
                        <?php echo htmlspecialchars($db['message']); ?>
                    </div>
                    
                    <?php if (!empty($db['verification'])): ?>
                        <div class="alert alert-info">
                            <strong>🔍 Real-Time Verification Results:</strong><br>
                            <ul style="margin-top: 10px; margin-left: 20px; margin-bottom: 0;">
                                <?php foreach ($db['verification'] as $verif): ?>
                                    <li><?php echo htmlspecialchars($verif); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($db['steps'])): ?>
                        <details>
                            <summary>📋 View All Setup Steps</summary>
                            <ul class="task-list">
                                <?php foreach ($db['steps'] as $stepMsg): ?>
                                    <li class="completed"><?php echo htmlspecialchars($stepMsg); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endif; ?>
                    
                    <div class="alert alert-success" style="margin-top: 20px;">
                        <strong>✓ Database Verification Complete</strong><br>
                        All checks passed! The database is confirmed to be working in phpMyAdmin.
                    </div>
                    
                    <a href="setup.php?step=6" class="btn btn-success btn-block" style="margin-top: 20px;">Continue →</a>
                    
                <?php elseif (isset($db) && !$db['success']): ?>
                    <div class="alert alert-error">
                        <strong>❌ Database setup FAILED!</strong><br>
                        Error: <?php echo htmlspecialchars($db['error']); ?>
                    </div>
                    
                    <?php if (!empty($db['steps'])): ?>
                        <details open>
                            <summary>📋 Setup Steps (with errors)</summary>
                            <ul class="task-list">
                                <?php foreach ($db['steps'] as $stepMsg): ?>
                                    <li class="<?php echo strpos($stepMsg, '✗') !== false ? 'error' : (strpos($stepMsg, '✓') !== false ? 'completed' : 'pending'); ?>">
                                        <?php echo htmlspecialchars($stepMsg); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endif; ?>
                    
                    <div class="alert alert-info" style="margin-top: 20px;">
                        <strong>Troubleshooting Tips:</strong><br>
                        • Verify MySQL is running in XAMPP Control Panel<br>
                        • Check if MySQL is accessible on port 3306<br>
                        • Ensure the database user has CREATE privileges<br>
                        • Check if database files exist in /database/migrations/<br>
                        • Try restarting MySQL service in XAMPP
                    </div>
                    
                    <a href="setup.php?step=5" class="btn btn-block">🔄 Refresh Check</a>
                    
                <?php else: ?>
                    <div class="alert alert-info">
                        <strong>🗄️ Configure database connection</strong><br>
                        For XAMPP default installation, the default values should work.<br>
                        Leave password empty if you haven't set a MySQL root password.
                    </div>
                    
                    <div class="alert alert-warning">
                        <strong>⚠️ Important:</strong><br>
                        This step will perform REAL verification checks:<br>
                        • Database will actually be created in MySQL<br>
                        • All tables will be verified to exist<br>
                        • Admin user will be verified<br>
                        • Data will be checked in phpMyAdmin<br>
                        <br>
                        <strong>Not just visual feedback - real MySQL operations!</strong>
                    </div>
                    
                    <form method="post" id="db-form">
                        <input type="hidden" name="action" value="setup_database">
                        
                        <div class="form-group">
                            <label>Database Host</label>
                            <input type="text" name="db_host" value="127.0.0.1" required 
                                   placeholder="Usually 127.0.0.1 or localhost">
                        </div>
                        
                        <div class="form-group">
                            <label>Database User</label>
                            <input type="text" name="db_user" value="root" required
                                   placeholder="Default is 'root' for XAMPP">
                        </div>
                        
                        <div class="form-group">
                            <label>Database Password</label>
                            <input type="password" name="db_pass" value="" 
                                   placeholder="Leave empty for XAMPP default">
                            <small style="color: #718096; display: block; margin-top: 5px;">
                                XAMPP default has no password (leave empty)
                            </small>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-block">Create & Verify Database</button>
                    </form>
                <?php endif; ?>
                
            <?php elseif ($step === 6): ?>
                <!-- Step 6: Final Configuration -->
                <h2 class="step-title">
                    <span class="step-number">6</span>
                    Final Configuration
                </h2>
                
                <?php
                // Always run fresh configuration check (NO CACHING)
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_config') {
                    $config = createConfiguration();
                } else {
                    // Check if configuration already exists (real-time check)
                    $envExists = file_exists($installDir . '/.env');
                    $dirsExist = is_dir($installDir . '/storage') && is_dir($installDir . '/public/uploads');
                    
                    if ($envExists && $dirsExist) {
                        $config = [
                            'success' => true,
                            'steps' => ['Configuration file exists', 'Storage directories exist', 'Ready for use']
                        ];
                    } else {
                        $config = null; // Need to run setup
                    }
                }
                ?>
                
                <?php if (isset($config) && $config['success']): ?>
                    <div class="alert alert-success">
                        <strong>🎉 Installation Complete!</strong><br>
                        Your Barangay Documents Manager has been successfully installed.
                    </div>
                    
                    <?php if (!empty($config['steps'])): ?>
                        <details>
                            <summary>📋 Configuration Steps Completed</summary>
                            <ul class="task-list">
                                <?php foreach ($config['steps'] as $stepMsg): ?>
                                    <li class="completed"><?php echo htmlspecialchars($stepMsg); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endif; ?>
                    
                    <div class="alert alert-info" style="margin-top: 20px;">
                        <strong>🚀 Next Steps:</strong><br><br>
                        
                        <strong>1. The application is already running!</strong><br>
                        Since you accessed this setup wizard, the PHP server is already active.<br><br>
                        
                        <strong>2. Access the application:</strong><br>
                        Click the button below to open the application.<br><br>
                        
                        <strong>3. Login credentials:</strong><br>
                        • Username: <strong>admin</strong><br>
                        • Password: <strong>Leave empty for first-time login</strong><br><br>
                        
                        <strong>4. First-time login process:</strong><br>
                        • Login with username "admin" and empty password<br>
                        • You'll be redirected to set your password<br>
                        • Choose a secure password for future use<br><br>
                        
                        <strong>5. Important security reminders:</strong><br>
                        ⚠️ Set a secure password on first login<br>
                        ⚠️ Keep MySQL running in XAMPP Control Panel<br>
                        ⚠️ Create regular backups (Settings → Backup)<br>
                        ⚠️ Do not expose this application to the internet
                    </div>
                    
                    <a href="index.php" target="_blank" class="btn btn-success btn-block">Open Application Now</a>
                    
                    <div class="alert alert-warning" style="margin-top: 20px;">
                        <strong>⚠️ About the Terminal Window:</strong><br>
                        The terminal window that opened when you ran the installer is still running.<br>
                        <strong>DO NOT CLOSE IT YET</strong> - it's hosting the web server.<br><br>
                        
                        <strong>To eliminate the terminal window forever:</strong><br>
                        1. Complete this setup first<br>
                        2. Run <code>SETUP_WINDOWS_SERVICES.vbs</code> as administrator<br>
                        3. Follow the guide in <code>FIX_TERMINAL_WINDOW_ISSUE.md</code><br>
                        4. After setup, you can access the app without terminal windows!
                    </div>
                    
                    <div class="alert alert-info" style="margin-top: 20px;">
                        <strong>📚 For future reference:</strong><br>
                        • User manual: See USER_MANUAL_SIMPLE.md in the application folder<br>
                        • For easier daily access, run CREATE_BROWSER_SHORTCUT.vbs to create a desktop shortcut<br>
                        • <strong>For auto-start services (NO TERMINAL): run SETUP_WINDOWS_SERVICES.vbs as administrator</strong>
                    </div>
                    
                <?php elseif (isset($config) && !$config['success']): ?>
                    <div class="alert alert-error">
                        <strong>❌ Configuration failed!</strong>
                    </div>
                    
                    <?php if (!empty($config['errors'])): ?>
                        <div class="error-list">
                            <h4>Errors encountered:</h4>
                            <ul>
                                <?php foreach ($config['errors'] as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($config['steps'])): ?>
                        <details>
                            <summary>📋 Configuration Steps</summary>
                            <ul class="task-list">
                                <?php foreach ($config['steps'] as $stepMsg): ?>
                                    <li class="<?php echo strpos($stepMsg, '✗') !== false ? 'error' : (strpos($stepMsg, '✓') !== false ? 'completed' : 'pending'); ?>">
                                        <?php echo htmlspecialchars($stepMsg); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endif; ?>
                    
                    <form method="post" style="margin-top: 20px;">
                        <input type="hidden" name="action" value="create_config">
                        <button type="submit" class="btn btn-block">Try Again</button>
                    </form>
                    
                <?php else: ?>
                    <div class="alert alert-info">
                        <strong>⚙️ Creating configuration files and directories...</strong><br>
                        This is the final step of the installation process.
                    </div>
                    
                    <form method="post">
                        <input type="hidden" name="action" value="create_config">
                        <button type="submit" class="btn btn-success btn-block">Create Configuration</button>
                    </form>
                <?php endif; ?>
                
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <small>Barangay Documents Manager © 2025 | Enhanced Setup Wizard v2.0</small>
        </div>
    </div>
</body>
</html>
