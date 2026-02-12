<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Encryption;

class SettingsController
{
    private $db;
    private $authController;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->authController = new AuthController();
    }

    public function index()
    {
        $this->authController->requireAdmin();
        $settings = $this->getAllSettings();
        require __DIR__ . '/../Views/settings.php';
    }

    public function update()
    {
        $this->authController->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settings');
            exit;
        }

        try {
            // Update SMTP settings
            if (!empty($_POST['smtp_host'])) {
                $this->setSetting('smtp_host', $_POST['smtp_host']);
                $this->setSetting('smtp_port', $_POST['smtp_port'] ?? '587');
                $this->setSetting('smtp_username', $_POST['smtp_username'] ?? '');
                
                // Encrypt SMTP password
                if (!empty($_POST['smtp_password'])) {
                    $encrypted = Encryption::encrypt($_POST['smtp_password']);
                    $this->setSetting('smtp_password_enc', $encrypted);
                }
            }

            // Update Google Calendar settings
            if (!empty($_POST['google_client_id'])) {
                $this->setSetting('google_client_id', $_POST['google_client_id']);
                $this->setSetting('google_client_secret', $_POST['google_client_secret'] ?? '');
                
                // Encrypt refresh token
                if (!empty($_POST['google_refresh_token'])) {
                    $encrypted = Encryption::encrypt($_POST['google_refresh_token']);
                    $this->setSetting('google_refresh_token_enc', $encrypted);
                }
            }

            // Update barangay info
            $this->setSetting('barangay_name', $_POST['barangay_name'] ?? '');
            $this->setSetting('municipality_name', $_POST['municipality_name'] ?? '');
            $this->setSetting('province_name', $_POST['province_name'] ?? '');
            $this->setSetting('barangay_captain', $_POST['barangay_captain'] ?? '');

            // Update retention policy
            $this->setSetting('retention_years', $_POST['retention_years'] ?? '7');

            $_SESSION['success'] = 'Settings updated successfully.';
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error updating settings: ' . $e->getMessage();
        }

        header('Location: /settings');
        exit;
    }

    public function backup()
    {
        $this->authController->requireAdmin();
        require __DIR__ . '/../Views/backup.php';
    }

    public function downloadBackup()
    {
        $this->authController->requireAdmin();
        try {
            $backupPath = $this->createBackup();
            
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . basename($backupPath) . '"');
            header('Content-Length: ' . filesize($backupPath));
            readfile($backupPath);
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Backup failed: ' . $e->getMessage();
            header('Location: /settings/backup');
            exit;
        }
    }

    public function restore()
    {
        $this->authController->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['backup_file'])) {
            $_SESSION['error'] = 'No backup file provided.';
            header('Location: /settings/backup');
            exit;
        }

        try {
            $uploadedFile = $_FILES['backup_file']['tmp_name'];
            $this->restoreBackup($uploadedFile);
            $_SESSION['success'] = 'Backup restored successfully.';
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Restore failed: ' . $e->getMessage();
        }

        header('Location: /settings/backup');
        exit;
    }

    private function getAllSettings()
    {
        $sql = "SELECT `key`, `value` FROM settings";
        $results = $this->db->fetchAll($sql);
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['key']] = $row['value'];
        }
        
        return $settings;
    }

    private function setSetting($key, $value)
    {
        $sql = "INSERT INTO settings (`key`, `value`) VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE `value` = ?";
        $this->db->query($sql, [$key, $value, $value]);
    }

    public function testEmail()
    {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settings');
            exit;
        }

        $testEmail = $_POST['test_email'] ?? $_SESSION['email'] ?? '';
        
        if (empty($testEmail)) {
            $_SESSION['error'] = 'Please provide an email address to test.';
            header('Location: /settings');
            exit;
        }

        try {
            $emailService = new \App\Services\EmailService();
            
            if (!$emailService->isEnabled()) {
                $_SESSION['error'] = 'Email service is not configured. Please configure SMTP settings first.';
                header('Location: /settings');
                exit;
            }

            $subject = 'Test Email from BRACES';
            $body = '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <h2 style="color: #667eea;">✅ Email Test Successful!</h2>
                    <p>This is a test email from your BRACES system (Barangay Records, Actions, & Civil E-Services System).</p>
                    <p><strong>Configuration Status:</strong> ✓ Working</p>
                    <p><strong>SMTP Host:</strong> Configured</p>
                    <p><strong>Test Time:</strong> ' . date('Y-m-d H:i:s') . '</p>
                    <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
                    <p style="color: #666; font-size: 12px;">If you received this email, your SMTP configuration is working correctly!</p>
                </div>
            ';

            $sent = $emailService->send($testEmail, $subject, $body);

            if ($sent) {
                $_SESSION['success'] = "Test email sent successfully to $testEmail! Please check your inbox (and spam folder).";
            } else {
                $_SESSION['error'] = 'Failed to send test email. Please check the error logs for details.';
            }
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Email test failed: ' . $e->getMessage();
            error_log('Email test error: ' . $e->getMessage());
        }

        header('Location: /settings');
        exit;
    }

    private function createBackup()
    {
        $timestamp = date('Ymd_His');
        $backupDir = __DIR__ . '/../../storage/backups';
        $backupFile = $backupDir . '/backup_' . $timestamp . '.zip';

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        // Create database dump
        $dumpFile = $backupDir . '/dump_' . $timestamp . '.sql';
        $this->dumpDatabase($dumpFile);

        // Create ZIP archive
        $zip = new \ZipArchive();
        if ($zip->open($backupFile, \ZipArchive::CREATE) !== TRUE) {
            throw new \Exception('Cannot create backup file');
        }

        // Add database dump
        $zip->addFile($dumpFile, 'database.sql');

        // Add archives directory
        $archivesDir = __DIR__ . '/../../storage/archives';
        if (is_dir($archivesDir)) {
            $this->addDirToZip($zip, $archivesDir, 'archives/');
        }

        $zip->close();

        // Clean up dump file
        unlink($dumpFile);

        return $backupFile;
    }

    private function dumpDatabase($outputFile)
    {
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
            escapeshellarg($outputFile)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception('Database dump failed');
        }
    }

    private function addDirToZip($zip, $dir, $zipPath)
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $zipPath . substr($filePath, strlen($dir) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }

    private function restoreBackup($zipFile)
    {
        $zip = new \ZipArchive();
        if ($zip->open($zipFile) !== TRUE) {
            throw new \Exception('Cannot open backup file');
        }

        $extractPath = __DIR__ . '/../../storage/backups/restore_temp_' . time();
        $zip->extractTo($extractPath);
        $zip->close();

        // Restore database
        $dumpFile = $extractPath . '/database.sql';
        if (file_exists($dumpFile)) {
            $this->restoreDatabase($dumpFile);
        }

        // Restore archives
        $archivesBackup = $extractPath . '/archives';
        if (is_dir($archivesBackup)) {
            $archivesDir = __DIR__ . '/../../storage/archives';
            $this->copyDir($archivesBackup, $archivesDir);
        }

        // Clean up
        $this->removeDir($extractPath);
    }

    private function restoreDatabase($dumpFile)
    {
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
            throw new \Exception('Database restore failed');
        }
    }

    private function copyDir($src, $dst)
    {
        $dir = opendir($src);
        @mkdir($dst, 0755, true);
        
        while (($file = readdir($dir)) !== false) {
            if ($file != '.' && $file != '..') {
                if (is_dir($src . '/' . $file)) {
                    $this->copyDir($src . '/' . $file, $dst . '/' . $file);
                } else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                }
            }
        }
        
        closedir($dir);
    }

    private function removeDir($dir)
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->removeDir($path) : unlink($path);
        }
        
        rmdir($dir);
    }
}

