<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Encryption;
use App\Core\Security;
use App\Core\AuditLog;
use App\Services\EmailService;
use App\Services\GoogleCalendarService;
use App\Services\GoogleOAuthHelper;

class EnhancedSettingsController
{
    private $db;
    private $authController;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->authController = new AuthController();
    }

    /**
     * Main settings page with tabs
     */
    public function index()
    {
        $this->authController->requireAdmin();
        
        $settings = $this->getAllSettings();
        
        // Try to get audit logs (will be empty if table doesn't exist yet)
        try {
            $recentLogs = AuditLog::getRecent(20, 'settings');
        } catch (\Exception $e) {
            $recentLogs = [];
        }
        
        $systemHealth = $this->getSystemHealth();
        $csrfToken = Security::generateCSRFToken();
        
        require __DIR__ . '/../Views/settings/enhanced_complete.php';
    }

    /**
     * Update settings with validation and audit logging
     */
    public function update()
    {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settings');
            exit;
        }

        // CSRF validation
        if (!Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Invalid security token. Please try again.';
            AuditLog::logSecurityEvent('CSRF Token Validation Failed', 'Settings update attempt', 'warning');
            header('Location: /settings');
            exit;
        }

        // Rate limiting
        if (!Security::checkRateLimit('settings_update', 10, 600)) {
            $wait = Security::getRateLimitWaitTime('settings_update', 600);
            $_SESSION['error'] = "Too many update attempts. Please wait $wait seconds.";
            header('Location: /settings');
            exit;
        }

        try {
            $updatedSettings = [];

            // Update General Settings
            if (isset($_POST['barangay_name'])) {
                $this->updateSetting('barangay_name', $_POST['barangay_name'], 'general');
                $updatedSettings[] = 'Barangay Information';
            }

            if (isset($_POST['municipality_name'])) {
                $this->updateSetting('municipality_name', $_POST['municipality_name'], 'general');
            }

            if (isset($_POST['province_name'])) {
                $this->updateSetting('province_name', $_POST['province_name'], 'general');
            }

            if (isset($_POST['barangay_captain'])) {
                $this->updateSetting('barangay_captain', $_POST['barangay_captain'], 'general');
            }

            // Update SMTP Settings
            if (isset($_POST['smtp_host']) && !empty($_POST['smtp_host'])) {
                $this->updateSetting('smtp_host', $_POST['smtp_host'], 'email');
                $this->updateSetting('smtp_port', $_POST['smtp_port'] ?? '587', 'email');
                $this->updateSetting('smtp_username', $_POST['smtp_username'] ?? '', 'email');
                $this->updateSetting('smtp_encryption', $_POST['smtp_encryption'] ?? 'tls', 'email');
                $this->updateSetting('email_from_name', $_POST['email_from_name'] ?? 'Barangay System', 'email');
                
                // Encrypt and store password if provided
                if (!empty($_POST['smtp_password'])) {
                    $encrypted = Encryption::encrypt($_POST['smtp_password']);
                    $this->updateSetting('smtp_password_enc', $encrypted, 'email', true);
                }
                
                $updatedSettings[] = 'SMTP Configuration';
            }

            // Update Google Calendar Settings
            if (isset($_POST['google_client_id']) && !empty($_POST['google_client_id'])) {
                $this->updateSetting('google_client_id', $_POST['google_client_id'], 'google');
                
                if (!empty($_POST['google_client_secret'])) {
                    $encrypted = Encryption::encrypt($_POST['google_client_secret']);
                    $this->updateSetting('google_client_secret_enc', $encrypted, 'google', true);
                }
                
                if (!empty($_POST['google_refresh_token'])) {
                    $encrypted = Encryption::encrypt($_POST['google_refresh_token']);
                    $this->updateSetting('google_refresh_token_enc', $encrypted, 'google', true);
                }
                
                $this->updateSetting('google_calendar_timezone', $_POST['google_calendar_timezone'] ?? 'Asia/Manila', 'google');
                
                $updatedSettings[] = 'Google Calendar Configuration';
            }

            // Update Security Settings
            if (isset($_POST['session_timeout'])) {
                $this->updateSetting('session_timeout', intval($_POST['session_timeout']), 'security');
            }

            if (isset($_POST['login_attempts'])) {
                $this->updateSetting('login_attempts', intval($_POST['login_attempts']), 'security');
            }

            if (isset($_POST['password_min_length'])) {
                $this->updateSetting('password_min_length', intval($_POST['password_min_length']), 'security');
            }

            // Update Data Retention
            if (isset($_POST['retention_years'])) {
                $this->updateSetting('retention_years', intval($_POST['retention_years']), 'backup');
            }

            if (isset($_POST['audit_log_retention_days'])) {
                $this->updateSetting('audit_log_retention_days', intval($_POST['audit_log_retention_days']), 'security');
            }

            // Log successful update
            AuditLog::log(
                'Settings Updated',
                'settings',
                'Updated: ' . implode(', ', $updatedSettings),
                'info'
            );

            // Check if AJAX request
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Settings updated successfully.',
                    'updated' => $updatedSettings
                ]);
                exit;
            }

            $_SESSION['success'] = 'Settings updated successfully.';
            
        } catch (\Exception $e) {
            AuditLog::log('Settings Update Failed', 'settings', $e->getMessage(), 'error');
            
            // Check if AJAX request
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Error updating settings: ' . $e->getMessage()
                ]);
                exit;
            }
            
            $_SESSION['error'] = 'Error updating settings: ' . $e->getMessage();
        }

        header('Location: /settings');
        exit;
    }

    /**
     * Test SMTP connection
     */
    public function testSMTP()
    {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        // CSRF validation
        if (!Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid security token']);
            exit;
        }

        try {
            $startTime = microtime(true);
            $emailService = new EmailService();
            
            if (!$emailService->isEnabled()) {
                $result = [
                    'success' => false,
                    'message' => 'SMTP not configured',
                    'response_time' => 0
                ];
            } else {
                $testEmail = $_POST['test_email'] ?? $_SESSION['email'];
                $subject = 'SMTP Test - ' . date('Y-m-d H:i:s');
                $body = '<h3>✅ SMTP Configuration Test</h3><p>Your email configuration is working correctly!</p>';
                
                $sent = $emailService->send($testEmail, $subject, $body);
                $responseTime = round((microtime(true) - $startTime) * 1000);
                
                $result = [
                    'success' => $sent,
                    'message' => $sent ? "Test email sent successfully to $testEmail" : 'Failed to send test email',
                    'response_time' => $responseTime
                ];
            }
            
            // Log test result
            $this->db->query(
                "INSERT INTO connection_tests (test_type, status, response_time, tested_by) VALUES (?, ?, ?, ?)",
                ['smtp', $result['success'] ? 'success' : 'failed', $result['response_time'], $_SESSION['user_id']]
            );
            
            AuditLog::log('SMTP Connection Test', 'email', json_encode($result), 'info');
            
            header('Content-Type: application/json');
            echo json_encode($result);
            
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage(),
                'response_time' => 0
            ]);
        }
        exit;
    }

    /**
     * Test Google Calendar connection
     */
    public function testGoogleCalendar()
    {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        // CSRF validation
        if (!Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Invalid security token']);
            exit;
        }

        try {
            $startTime = microtime(true);
            $calendarService = new GoogleCalendarService();
            
            if (!$calendarService->isEnabled()) {
                $result = [
                    'success' => false,
                    'message' => 'Google Calendar not configured',
                    'response_time' => 0
                ];
            } else {
                // Try to list calendars as a test
                $oauth = new GoogleOAuthHelper();
                $settings = $this->getAllSettings();
                
                $clientId = $settings['google_client_id'] ?? '';
                $clientSecret = isset($settings['google_client_secret_enc']) ? 
                    Encryption::decrypt($settings['google_client_secret_enc']) : '';
                $refreshToken = isset($settings['google_refresh_token_enc']) ? 
                    Encryption::decrypt($settings['google_refresh_token_enc']) : '';
                
                $testResult = $oauth->testConnection($clientId, $clientSecret, $refreshToken);
                $testResult['response_time'] = round((microtime(true) - $startTime) * 1000);
                
                $result = $testResult;
            }
            
            // Log test result
            $this->db->query(
                "INSERT INTO connection_tests (test_type, status, response_time, error_message, tested_by) VALUES (?, ?, ?, ?, ?)",
                [
                    'google_calendar', 
                    $result['success'] ? 'success' : 'failed', 
                    $result['response_time'],
                    $result['success'] ? null : $result['message'],
                    $_SESSION['user_id']
                ]
            );
            
            AuditLog::log('Google Calendar Connection Test', 'google', json_encode($result), 'info');
            
            header('Content-Type: application/json');
            echo json_encode($result);
            
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage(),
                'response_time' => 0
            ]);
        }
        exit;
    }

    /**
     * Start Google OAuth flow
     */
    public function startGoogleOAuth()
    {
        $this->authController->requireAdmin();
        
        try {
            $settings = $this->getAllSettings();
            $clientId = $_POST['client_id'] ?? $settings['google_client_id'] ?? '';
            $clientSecret = $_POST['client_secret'] ?? '';
            
            if (empty($clientId) || empty($clientSecret)) {
                $_SESSION['error'] = 'Please provide Client ID and Client Secret';
                header('Location: /settings');
                exit;
            }
            
            $oauth = new GoogleOAuthHelper();
            $oauth->initializeClient($clientId, $clientSecret);
            $authUrl = $oauth->getAuthorizationUrl($_SESSION['user_id']);
            
            // Store credentials temporarily in session for callback
            $_SESSION['google_oauth_client_id'] = $clientId;
            $_SESSION['google_oauth_client_secret'] = $clientSecret;
            
            header('Location: ' . $authUrl);
            exit;
            
        } catch (\Exception $e) {
            $_SESSION['error'] = 'OAuth initialization failed: ' . $e->getMessage();
            AuditLog::log('Google OAuth Failed', 'google', $e->getMessage(), 'error');
            header('Location: /settings');
            exit;
        }
    }

    /**
     * Google OAuth callback
     */
    public function googleOAuthCallback()
    {
        $this->authController->requireAdmin();
        
        $code = $_GET['code'] ?? '';
        $state = $_GET['state'] ?? '';
        $error = $_GET['error'] ?? '';
        
        if ($error) {
            $_SESSION['error'] = 'OAuth authorization denied: ' . $error;
            header('Location: /settings');
            exit;
        }
        
        if (empty($code) || empty($state)) {
            $_SESSION['error'] = 'Invalid OAuth callback';
            header('Location: /settings');
            exit;
        }
        
        try {
            // Validate state token
            $oauth = new GoogleOAuthHelper();
            if (!$oauth->validateState($state, $_SESSION['user_id'])) {
                throw new \Exception('Invalid or expired state token');
            }
            
            // Get stored credentials
            $clientId = $_SESSION['google_oauth_client_id'] ?? '';
            $clientSecret = $_SESSION['google_oauth_client_secret'] ?? '';
            
            if (empty($clientId) || empty($clientSecret)) {
                throw new \Exception('OAuth session expired');
            }
            
            // Exchange code for tokens
            $oauth->initializeClient($clientId, $clientSecret);
            $tokens = $oauth->exchangeCodeForTokens($code);
            
            if (isset($tokens['refresh_token'])) {
                // Encrypt and save refresh token
                $encryptedToken = $oauth->encryptRefreshToken($tokens['refresh_token']);
                $this->updateSetting('google_refresh_token_enc', $encryptedToken, 'google', true);
                
                // Save client credentials
                $this->updateSetting('google_client_id', $clientId, 'google');
                $encryptedSecret = Encryption::encrypt($clientSecret);
                $this->updateSetting('google_client_secret_enc', $encryptedSecret, 'google', true);
                
                AuditLog::log('Google OAuth Completed', 'google', 'Refresh token obtained successfully', 'info');
                
                $_SESSION['success'] = '✅ Google Calendar connected successfully! Refresh token has been saved.';
            } else {
                $_SESSION['warning'] = 'OAuth completed but no refresh token received. You may need to revoke access and try again.';
            }
            
            // Clean up session
            unset($_SESSION['google_oauth_client_id']);
            unset($_SESSION['google_oauth_client_secret']);
            
        } catch (\Exception $e) {
            $_SESSION['error'] = 'OAuth callback failed: ' . $e->getMessage();
            AuditLog::log('Google OAuth Callback Failed', 'google', $e->getMessage(), 'error');
        }
        
        header('Location: /settings');
        exit;
    }

    /**
     * Get system health metrics
     */
    private function getSystemHealth()
    {
        try {
            $health = [];
            
            // Database connection - test with simple query
            try {
                $this->db->fetchOne("SELECT 1");
                $health['database'] = 'healthy';
            } catch (\Exception $e) {
                $health['database'] = 'critical';
            }
            
            // Storage usage
            $storagePath = __DIR__ . '/../../storage';
            if (is_dir($storagePath)) {
                $health['storage_used_mb'] = round(disk_free_space($storagePath) / 1048576);
                $health['storage_total_mb'] = round(disk_total_space($storagePath) / 1048576);
                $health['storage_percent'] = round(($health['storage_used_mb'] / $health['storage_total_mb']) * 100);
            }
            
            // Active sessions
            $health['active_sessions'] = count(glob(session_save_path() . '/sess_*'));
            
            // Recent errors (last 24 hours) - check if we can parse payload
            try {
                $errorCount = $this->db->fetchOne(
                    "SELECT COUNT(*) as count FROM audit_logs 
                     WHERE created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)"
                );
                $health['error_count_24h'] = $errorCount['count'] ?? 0;
            } catch (\Exception $e) {
                $health['error_count_24h'] = 0;
            }
            
            // Last backup
            $backupDir = __DIR__ . '/../../storage/backups';
            if (is_dir($backupDir)) {
                $backups = glob($backupDir . '/backup_*.zip');
                if (!empty($backups)) {
                    usort($backups, function($a, $b) {
                        return filemtime($b) - filemtime($a);
                    });
                    $health['last_backup'] = date('Y-m-d H:i:s', filemtime($backups[0]));
                    $daysSince = floor((time() - filemtime($backups[0])) / 86400);
                    $health['backup_status'] = $daysSince > 7 ? 'outdated' : 'current';
                } else {
                    $health['backup_status'] = 'missing';
                }
            }
            
            return $health;
            
        } catch (\Exception $e) {
            error_log('System health check error: ' . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Get all settings grouped by category
     */
    private function getAllSettings()
    {
        // Check if enhanced columns exist
        try {
            $sql = "SELECT `key`, `value`, category, description, is_encrypted FROM settings ORDER BY category, `key`";
            $results = $this->db->fetchAll($sql);
        } catch (\Exception $e) {
            // Fallback to basic columns if migration not run yet
            $sql = "SELECT `key`, `value` FROM settings";
            $results = $this->db->fetchAll($sql);
        }
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['key']] = $row['value'];
        }
        
        return $settings;
    }

    /**
     * Update or insert setting with history tracking
     */
    private function updateSetting($key, $value, $category = 'general', $isEncrypted = false)
    {
        // Get old value for history
        $oldValue = $this->db->fetchOne("SELECT `value` FROM settings WHERE `key` = ?", [$key]);
        
        // Update or insert
        $sql = "INSERT INTO settings (`key`, `value`, category, is_encrypted, updated_by) 
                VALUES (?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE 
                    `value` = VALUES(`value`), 
                    category = VALUES(category),
                    is_encrypted = VALUES(is_encrypted),
                    updated_by = VALUES(updated_by),
                    updated_at = CURRENT_TIMESTAMP";
        
        $this->db->query($sql, [$key, $value, $category, $isEncrypted ? 1 : 0, $_SESSION['user_id']]);
        
        // Record in history
        $this->db->query(
            "INSERT INTO settings_history (setting_key, old_value, new_value, changed_by) VALUES (?, ?, ?, ?)",
            [
                $key,
                $oldValue['value'] ?? null,
                $isEncrypted ? '***ENCRYPTED***' : $value,
                $_SESSION['user_id']
            ]
        );
        
        // Audit log
        AuditLog::logSettingsChange($key, $oldValue['value'] ?? '', $value);
    }

    /**
     * View audit logs
     */
    public function viewAuditLogs()
    {
        $this->authController->requireAdmin();
        
        $category = $_GET['category'] ?? null;
        $limit = $_GET['limit'] ?? 100;
        
        $logs = AuditLog::getRecent($limit, $category);
        
        require __DIR__ . '/../Views/settings/audit_logs.php';
    }

    /**
     * Database maintenance endpoint
     */
    public function databaseMaintenance()
    {
        $this->authController->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settings');
            exit;
        }

        // CSRF validation
        if (!Security::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Invalid security token';
            header('Location: /settings');
            exit;
        }

        $action = $_POST['action'] ?? '';
        
        try {
            switch ($action) {
                case 'optimize':
                    $this->optimizeTables();
                    $_SESSION['success'] = 'Database tables optimized successfully';
                    break;
                    
                case 'clean_logs':
                    $days = intval($_POST['retention_days'] ?? 365);
                    AuditLog::cleanOldLogs($days);
                    $_SESSION['success'] = "Audit logs older than $days days have been cleaned";
                    break;
                    
                case 'vacuum':
                    $this->db->query("ANALYZE TABLE persons, documents, appointments, users, settings");
                    $_SESSION['success'] = 'Database statistics updated';
                    break;
                    
                default:
                    $_SESSION['error'] = 'Invalid maintenance action';
            }
            
            AuditLog::logDatabaseOperation($action, 'Maintenance completed');
            
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Maintenance failed: ' . $e->getMessage();
            AuditLog::logDatabaseOperation($action, 'Failed: ' . $e->getMessage());
        }
        
        header('Location: /settings');
        exit;
    }

    /**
     * Optimize database tables
     */
    private function optimizeTables()
    {
        $tables = ['persons', 'documents', 'appointments', 'users', 'settings', 'audit_logs'];
        
        foreach ($tables as $table) {
            $this->db->query("OPTIMIZE TABLE $table");
        }
    }
}
