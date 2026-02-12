<?php

namespace App\Core;

class AuditLogger
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function log($actionType, $targetTable, $targetId, $payload = [], $userId = null)
    {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        
        if ($userId === null && isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
        }

        $sql = "INSERT INTO audit_logs (user_id, action_type, target_table, target_id, payload, ip_address) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $this->db->query($sql, [
            $userId,
            $actionType,
            $targetTable,
            $targetId,
            json_encode($payload),
            $ipAddress
        ]);
    }
}

