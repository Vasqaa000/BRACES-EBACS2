<?php
/**
 * Backup Script
 * Creates a ZIP archive containing database dump and storage/archives folder
 * 
 * Usage: php scripts/backup.php
 */

require __DIR__ . '/../bootstrap/bootstrap.php';

echo "Starting backup process...\n";

$timestamp = date('Ymd_His');
$backupDir = __DIR__ . '/../storage/backups';
$backupFile = $backupDir . '/backup_' . $timestamp . '.zip';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// Create database dump
echo "Dumping database...\n";
$dumpFile = $backupDir . '/dump_' . $timestamp . '.sql';

$host = getenv('DB_HOST') ?: '127.0.0.1';
$database = getenv('DB_DATABASE') ?: 'barangay_app';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

$command = sprintf(
    'mysqldump --host=%s --user=%s %s %s > %s',
    escapeshellarg($host),
    escapeshellarg($username),
    $password ? '--password=' . escapeshellarg($password) : '',
    escapeshellarg($database),
    escapeshellarg($dumpFile)
);

exec($command, $output, $returnCode);

if ($returnCode !== 0) {
    die("Database dump failed!\n");
}

echo "Database dumped successfully.\n";

// Create ZIP archive
echo "Creating backup archive...\n";
$zip = new ZipArchive();
if ($zip->open($backupFile, ZipArchive::CREATE) !== TRUE) {
    die("Cannot create backup file!\n");
}

// Add database dump
$zip->addFile($dumpFile, 'database.sql');

// Add archives directory
$archivesDir = __DIR__ . '/../storage/archives';
if (is_dir($archivesDir)) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($archivesDir),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = 'archives/' . substr($filePath, strlen($archivesDir) + 1);
            $zip->addFile($filePath, $relativePath);
        }
    }
}

$zip->close();

// Clean up dump file
unlink($dumpFile);

echo "Backup created successfully: " . basename($backupFile) . "\n";
echo "Size: " . round(filesize($backupFile) / 1024 / 1024, 2) . " MB\n";

