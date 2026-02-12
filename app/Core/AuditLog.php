<?php

namespace App\Core;

use App\Core\Database;

/**
 * Audit logging for sensitive operations
 */
class AuditLog
{
    /**
     * Log an action
     * 
     * @param string $action Action performed
     * @param string $category Category (e.g., 'settings', 'user', 'database')
     * @param string $details Additional details (JSON or text)
     * @param string $severity Severity level (info, warning, error, critical)
     * @param int|null $userId User ID (null for system)
     */
    public static function log($action, $category, $details = '', $severity = 'info', $userId = null)
    {
        try {
            $db = Database::getInstance();
            
            // Get user ID from session if not provided
            if ($userId === null && isset($_SESSION['user_id'])) {
                $userId = $_SESSION['user_id'];
            }
            
            // Get client IP
            $ipAddress = Security::getClientIP();
            
            // Use existing audit_logs table structure (legacy format)
            $sql = "INSERT INTO audit_logs 
                    (user_id, action_type, target_table, payload, ip_address, created_at) 
                    VALUES (?, ?, ?, ?, ?, NOW())";
            
            // Format details as JSON for payload
            $payload = json_encode([
                'action' => $action,
                'category' => $category,
                'details' => $details,
                'severity' => $severity
            ]);
            
            $db->query($sql, [
                $userId,
                $action,
                $category,
                $payload,
                $ipAddress
            ]);
            
            return true;
        } catch (\Exception $e) {
            // Fail silently - don't break application if logging fails
            error_log("Audit log error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Log settings change
     */
    public static function logSettingsChange($setting, $oldValue, $newValue)
    {
        $details = json_encode([
            'setting' => $setting,
            'old_value' => self::maskSensitive($setting, $oldValue),
            'new_value' => self::maskSensitive($setting, $newValue)
        ]);
        
        return self::log(
            'Settings Updated: ' . $setting,
            'settings',
            $details,
            'info'
        );
    }

    /**
     * Log database operation
     */
    public static function logDatabaseOperation($operation, $details = '')
    {
        return self::log(
            'Database Operation: ' . $operation,
            'database',
            $details,
            'warning'
        );
    }

    /**
     * Log security event
     */
    public static function logSecurityEvent($event, $details = '', $severity = 'warning')
    {
        return self::log(
            'Security Event: ' . $event,
            'security',
            $details,
            $severity
        );
    }

    /**
     * Log authentication event
     */
    public static function logAuth($action, $details = '')
    {
        return self::log(
            'Authentication: ' . $action,
            'auth',
            $details,
            'info'
        );
    }

    /**
     * Mask sensitive values
     */
    private static function maskSensitive($setting, $value)
    {
        $sensitiveKeys = ['password', 'secret', 'token', 'key'];
        
        foreach ($sensitiveKeys as $key) {
            if (stripos($setting, $key) !== false) {
                return $value ? '***MASKED***' : '';
            }
        }
        
        return $value;
    }

    /**
     * Get recent audit logs
     */
    public static function getRecent($limit = 100, $category = null)
    {
        try {
            $db = Database::getInstance();
            
            $sql = "SELECT al.*, u.first_name, u.last_name, u.email 
                    FROM audit_logs al 
                    LEFT JOIN users u ON al.user_id = u.id";
            
            $params = [];
            
            if ($category) {
                $sql .= " WHERE al.target_table = ?";
                $params[] = $category;
            }
            
            $sql .= " ORDER BY al.created_at DESC LIMIT ?";
            $params[] = $limit;
            
            $logs = $db->fetchAll($sql, $params);
            
            // Parse payload JSON and add to result
            foreach ($logs as &$log) {
                if (!empty($log['payload'])) {
                    $payload = json_decode($log['payload'], true);
                    if ($payload) {
                        $log['action'] = $payload['action'] ?? $log['action_type'];
                        $log['category'] = $payload['category'] ?? $log['target_table'];
                        $log['severity'] = $payload['severity'] ?? 'info';
                        $log['details'] = $payload['details'] ?? '';
                    }
                } else {
                    $log['action'] = $log['action_type'];
                    $log['category'] = $log['target_table'];
                    $log['severity'] = 'info';
                }
            }
            
            return $logs;
        } catch (\Exception $e) {
            error_log("Error fetching audit logs: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get logs by user
     */
    public static function getByUser($userId, $limit = 50)
    {
        try {
            $db = Database::getInstance();
            
            $sql = "SELECT * FROM audit_logs 
                    WHERE user_id = ? 
                    ORDER BY created_at DESC 
                    LIMIT ?";
            
            return $db->fetchAll($sql, [$userId, $limit]);
        } catch (\Exception $e) {
            error_log("Error fetching user audit logs: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Clean old logs (data retention)
     */
    public static function cleanOldLogs($daysToKeep = 365)
    {
        try {
            $db = Database::getInstance();
            
            $sql = "DELETE FROM audit_logs 
                    WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
            
            $db->query($sql, [$daysToKeep]);
            
            return true;
        } catch (\Exception $e) {
            error_log("Error cleaning audit logs: " . $e->getMessage());
            return false;
        }
    }
}
