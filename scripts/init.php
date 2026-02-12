<?php
/**
 * Initialization Script - Uses PDO directly (no external mysql command)
 * Runs database migrations and seeds
 * 
 * Usage: php scripts/init.php
 */

require __DIR__ . '/../bootstrap/bootstrap.php';

use App\Core\Encryption;

echo "========================================\n";
echo "EBACS2 Database Initialization\n";
echo "========================================\n\n";

// Step 1: Generate encryption key if needed
if (!file_exists(__DIR__ . '/../storage/secret.key')) {
    echo "[1/4] Generating encryption key...\n";
    try {
        Encryption::generateKey();
        echo "      ✓ Encryption key generated\n\n";
    } catch (Exception $e) {
        echo "      ✗ Failed: " . $e->getMessage() . "\n\n";
        exit(1);
    }
} else {
    echo "[1/4] Encryption key already exists\n\n";
}

// Step 2: Get database configuration
echo "[2/4] Checking database configuration...\n";
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'barangay_app';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

echo "      Host: $host:$port\n";
echo "      Database: $database\n";
echo "      Username: $username\n\n";

// Step 3: Create database and run migrations
echo "[3/4] Setting up database...\n";

try {
    // Connect without database first to create it
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    
    // Create database if not exists
    echo "      Creating database '$database' if not exists...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "      ✓ Database ready\n";
    
    // Switch to the database
    $pdo->exec("USE `$database`");
    
    // Read and execute migration file
    echo "      Running migration 001_init.sql...\n";
    $migrationFile = __DIR__ . '/../database/migrations/001_init.sql';
    
    if (!file_exists($migrationFile)) {
        throw new Exception("Migration file not found: $migrationFile");
    }
    
    $sql = file_get_contents($migrationFile);
    
    // Split by semicolon and execute each statement
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            // Skip empty statements and comments
            return !empty($stmt) && 
                   strpos($stmt, '--') !== 0 && 
                   strpos($stmt, '/*') !== 0;
        }
    );
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore "table already exists" errors
                if (strpos($e->getMessage(), 'already exists') === false) {
                    throw $e;
                }
            }
        }
    }
    
    echo "      ✓ Tables created\n\n";
    
} catch (PDOException $e) {
    echo "      ✗ Database error: " . $e->getMessage() . "\n\n";
    echo "Troubleshooting:\n";
    echo "- Ensure MySQL is running in XAMPP Control Panel\n";
    echo "- Check .env file has correct credentials\n";
    echo "- Verify MySQL is listening on port $port\n\n";
    exit(1);
} catch (Exception $e) {
    echo "      ✗ Error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Step 4: Seed templates
echo "[4/4] Seeding templates...\n";

try {
    $seedFile = __DIR__ . '/../database/seeds/seed_templates.sql';
    
    if (!file_exists($seedFile)) {
        throw new Exception("Seed file not found: $seedFile");
    }
    
    $sql = file_get_contents($seedFile);
    
    // Split and execute
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt) && 
                   strpos($stmt, '--') !== 0 && 
                   strpos($stmt, '/*') !== 0;
        }
    );
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore duplicate entry errors (templates already seeded)
                if (strpos($e->getMessage(), 'Duplicate entry') === false) {
                    throw $e;
                }
            }
        }
    }
    
    echo "      ✓ Templates seeded\n\n";
    
} catch (Exception $e) {
    echo "      ✗ Seeding error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Success!
echo "========================================\n";
echo "✓ INITIALIZATION COMPLETE\n";
echo "========================================\n\n";
echo "Default login credentials:\n";
echo "  Username: admin\n";
echo "  Password: admin123\n\n";
echo "IMPORTANT: Change the default password after first login!\n\n";
echo "Next step: Start the server\n";
echo "  start-server.bat\n";
echo "  OR\n";
echo "  php -S localhost:8000 -t public public/router.php\n\n";
