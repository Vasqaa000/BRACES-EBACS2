<?php
/**
 * Restore Script
 * Restores database and archives from a backup ZIP file
 * 
 * Usage: php scripts/restore.php path/to/backup.zip
 */

require __DIR__ . '/../bootstrap/bootstrap.php';

if ($argc < 2) {
    die("Usage: php scripts/restore.php path/to/backup.zip\n");
}

$zipFile = $argv[1];

if (!file_exists($zipFile)) {
    die("Backup file not found: $zipFile\n");
}

echo "WARNING: This will overwrite all current data!\n";
echo "Are you sure you want to continue? (yes/no): ";
$handle = fopen("php://stdin", "r");
$line = trim(fgets($handle));

if ($line !== 'yes') {
    die("Restore cancelled.\n");
}

echo "Starting restore process...\n";

$zip = new ZipArchive();
if ($zip->open($zipFile) !== TRUE) {
    die("Cannot open backup file!\n");
}

$extractPath = __DIR__ . '/../storage/backups/restore_temp_' . time();
$zip->extractTo($extractPath);
$zip->close();

// Restore database
$dumpFile = $extractPath . '/database.sql';
if (file_exists($dumpFile)) {
    echo "Restoring database...\n";
    
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $database = getenv('DB_DATABASE') ?: 'barangay_app';
    $username = getenv('DB_USERNAME') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';

    $command = sprintf(
        'mysql --host=%s --user=%s %s %s < %s',
        escapeshellarg($host),
        escapeshellarg($username),
        $password ? '--password=' . escapeshellarg($password) : '',
        escapeshellarg($database),
        escapeshellarg($dumpFile)
    );

    exec($command, $output, $returnCode);

    if ($returnCode !== 0) {
        die("Database restore failed!\n");
    }
    
    echo "Database restored successfully.\n";
}

// Restore archives
$archivesBackup = $extractPath . '/archives';
if (is_dir($archivesBackup)) {
    echo "Restoring archives...\n";
    $archivesDir = __DIR__ . '/../storage/archives';
    
    // Copy archives
    copyDir($archivesBackup, $archivesDir);
    
    echo "Archives restored successfully.\n";
}

// Clean up
echo "Cleaning up temporary files...\n";
removeDir($extractPath);

echo "Restore completed successfully!\n";

function copyDir($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst, 0755, true);
    
    while (($file = readdir($dir)) !== false) {
        if ($file != '.' && $file != '..') {
            if (is_dir($src . '/' . $file)) {
                copyDir($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    
    closedir($dir);
}

function removeDir($dir) {
    if (!is_dir($dir)) {
        return;
    }

    $files = array_diff(scandir($dir), ['.', '..']);
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        is_dir($path) ? removeDir($path) : unlink($path);
    }
    
    rmdir($dir);
}

