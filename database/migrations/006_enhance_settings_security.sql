-- Migration: Enhance Settings with Security Features
-- Date: 2025-11-01
-- Description: Add audit logging, enhance settings table, add security features

-- Create audit logs table
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    details TEXT NULL,
    severity ENUM('info', 'warning', 'error', 'critical') DEFAULT 'info',
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_category (category),
    INDEX idx_created_at (created_at),
    INDEX idx_severity (severity),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Enhance settings table
ALTER TABLE settings 
ADD COLUMN IF NOT EXISTS category VARCHAR(50) DEFAULT 'general' AFTER `key`,
ADD COLUMN IF NOT EXISTS description TEXT NULL AFTER `value`,
ADD COLUMN IF NOT EXISTS is_encrypted BOOLEAN DEFAULT FALSE AFTER description,
ADD COLUMN IF NOT EXISTS updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
ADD COLUMN IF NOT EXISTS updated_by INT NULL,
ADD INDEX idx_category (category),
ADD FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL;

-- Create connection test logs table
CREATE TABLE IF NOT EXISTS connection_tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_type ENUM('smtp', 'google_calendar', 'database') NOT NULL,
    status ENUM('success', 'failed') NOT NULL,
    response_time INT NULL COMMENT 'Response time in milliseconds',
    error_message TEXT NULL,
    tested_by INT NULL,
    tested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_test_type (test_type),
    INDEX idx_tested_at (tested_at),
    FOREIGN KEY (tested_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create settings backup history table
CREATE TABLE IF NOT EXISTS settings_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(150) NOT NULL,
    old_value TEXT NULL,
    new_value TEXT NULL,
    changed_by INT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key),
    INDEX idx_changed_at (changed_at),
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings with categories
INSERT INTO settings (`key`, `value`, category, description, is_encrypted) VALUES
('system_name', 'Barangay Document System', 'general', 'System name displayed in header', FALSE),
('system_version', '3.0', 'general', 'Current system version', FALSE),
('maintenance_mode', '0', 'general', 'Enable maintenance mode (1=on, 0=off)', FALSE),
('max_upload_size', '10485760', 'general', 'Maximum file upload size in bytes (10MB default)', FALSE),
('session_timeout', '3600', 'security', 'Session timeout in seconds', FALSE),
('login_attempts', '5', 'security', 'Maximum login attempts before lockout', FALSE),
('lockout_duration', '300', 'security', 'Account lockout duration in seconds', FALSE),
('password_min_length', '8', 'security', 'Minimum password length', FALSE),
('require_password_special', '1', 'security', 'Require special characters in passwords', FALSE),
('two_factor_enabled', '0', 'security', 'Enable two-factor authentication', FALSE),
('backup_retention_days', '30', 'backup', 'Number of days to keep backups', FALSE),
('auto_backup_enabled', '0', 'backup', 'Enable automatic backups', FALSE),
('auto_backup_frequency', 'daily', 'backup', 'Backup frequency (daily, weekly, monthly)', FALSE),
('smtp_encryption', 'tls', 'email', 'SMTP encryption type (tls, ssl, none)', FALSE),
('smtp_timeout', '30', 'email', 'SMTP connection timeout in seconds', FALSE),
('email_from_name', 'Barangay System', 'email', 'Default sender name for emails', FALSE),
('google_calendar_timezone', 'Asia/Manila', 'google', 'Timezone for Google Calendar events', FALSE),
('google_calendar_reminder_1', '1440', 'google', 'First reminder in minutes before event', FALSE),
('google_calendar_reminder_2', '30', 'google', 'Second reminder in minutes before event', FALSE),
('audit_log_retention_days', '365', 'security', 'Days to keep audit logs', FALSE),
('enable_api_access', '0', 'advanced', 'Enable external API access', FALSE),
('api_rate_limit', '100', 'advanced', 'API requests per hour per user', FALSE)
ON DUPLICATE KEY UPDATE `key`=`key`;

-- Create system health check table
CREATE TABLE IF NOT EXISTS system_health (
    id INT AUTO_INCREMENT PRIMARY KEY,
    check_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    database_status ENUM('healthy', 'warning', 'critical') DEFAULT 'healthy',
    storage_used_mb INT NULL,
    storage_total_mb INT NULL,
    active_sessions INT NULL,
    error_count_24h INT NULL,
    backup_status ENUM('current', 'outdated', 'missing') DEFAULT 'missing',
    last_backup_date DATETIME NULL,
    INDEX idx_check_time (check_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create rate limit tracking table (for database-backed rate limiting)
CREATE TABLE IF NOT EXISTS rate_limits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identifier VARCHAR(255) NOT NULL COMMENT 'User ID, IP, or API key',
    action VARCHAR(100) NOT NULL,
    attempt_count INT DEFAULT 0,
    window_start DATETIME NOT NULL,
    window_end DATETIME NOT NULL,
    INDEX idx_identifier_action (identifier, action),
    INDEX idx_window_end (window_end)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add Google Calendar OAuth state table for security
CREATE TABLE IF NOT EXISTS oauth_states (
    id INT AUTO_INCREMENT PRIMARY KEY,
    state_token VARCHAR(255) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    INDEX idx_state_token (state_token),
    INDEX idx_expires_at (expires_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
