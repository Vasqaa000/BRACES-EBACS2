<?php

namespace App\Models;

use App\Core\Database;
use App\Core\AuditLogger;

class User
{
    private $db;
    private $audit;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->audit = new AuditLogger();
    }

    public function findByUsername($username)
    {
        // Legacy support - kept for backwards compatibility
        $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$username]);
    }

    public function findByName($firstName, $lastName)
    {
        $sql = "SELECT * FROM users WHERE first_name = ? AND last_name = ? AND is_active = 1 LIMIT 1";
        return $this->db->fetchOne($sql, [$firstName, $lastName]);
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1";
        return $this->db->fetchOne($sql, [$email]);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$id]);
    }

    public function create($firstName, $lastName, $email, $password, $role = 'staff')
    {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (first_name, last_name, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, ?, 1)";
        $this->db->query($sql, [$firstName, $lastName, $email, $passwordHash, $role]);
        return $this->db->lastInsertId();
    }

    public function getAllUsers()
    {
        $sql = "SELECT id, first_name, last_name, email, role, is_active, created_at, last_login 
                FROM users 
                WHERE approval_status != 'pending' 
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }

    public function getPendingUsers()
    {
        $sql = "SELECT id, first_name, last_name, email, applied_at 
                FROM users 
                WHERE approval_status = 'pending' 
                ORDER BY applied_at DESC";
        return $this->db->fetchAll($sql);
    }

    public function updateUser($userId, $firstName, $lastName, $email, $role)
    {
        $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, role = ? WHERE id = ?";
        $this->db->query($sql, [$firstName, $lastName, $email, $role, $userId]);
    }

    public function updatePassword($userId, $newPassword)
    {
        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $sql = "UPDATE users SET password_hash = ? WHERE id = ?";
        $this->db->query($sql, [$passwordHash, $userId]);
    }

    public function deactivateUser($userId)
    {
        $sql = "UPDATE users SET is_active = 0 WHERE id = ?";
        $this->db->query($sql, [$userId]);
    }

    public function activateUser($userId)
    {
        $sql = "UPDATE users SET is_active = 1 WHERE id = ?";
        $this->db->query($sql, [$userId]);
    }

    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public function updateLastLogin($userId)
    {
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        $this->db->query($sql, [$userId]);
    }

    public function generateOTP($userId)
    {
        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Use MySQL's DATE_ADD to ensure timezone consistency
        $sql = "UPDATE users SET otp_code = ?, otp_expires_at = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?";
        $this->db->query($sql, [$otp, $userId]);
        
        return $otp;
    }

    public function verifyOTP($userId, $otp)
    {
        // Trim OTP to remove any whitespace
        $otp = trim($otp);
        
        // First, get the user's OTP details for debugging
        $debugSql = "SELECT otp_code, otp_expires_at FROM users WHERE id = ? LIMIT 1";
        $userOtp = $this->db->fetchOne($debugSql, [$userId]);
        
        if ($userOtp) {
            error_log("OTP Debug - Stored OTP: '{$userOtp['otp_code']}', Entered OTP: '$otp', Expires: {$userOtp['otp_expires_at']}");
        }
        
        $sql = "SELECT * FROM users WHERE id = ? AND otp_code = ? AND otp_expires_at > NOW() LIMIT 1";
        $result = $this->db->fetchOne($sql, [$userId, $otp]);
        
        if ($result) {
            // Clear OTP after successful verification
            $this->clearOTP($userId);
            error_log("OTP Verification SUCCESS for user ID: $userId");
            return true;
        }
        
        error_log("OTP Verification FAILED for user ID: $userId");
        return false;
    }

    public function clearOTP($userId)
    {
        $sql = "UPDATE users SET otp_code = NULL, otp_expires_at = NULL WHERE id = ?";
        $this->db->query($sql, [$userId]);
    }

    public function isAdmin($userId)
    {
        $user = $this->findById($userId);
        return $user && $user['role'] === 'admin';
    }

    public function emailExists($email, $excludeUserId = null)
    {
        $sql = "SELECT id FROM users WHERE email = ?";
        $params = [$email];
        
        if ($excludeUserId) {
            $sql .= " AND id != ?";
            $params[] = $excludeUserId;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return !empty($result);
    }

    public function nameExists($firstName, $lastName, $excludeUserId = null)
    {
        $sql = "SELECT id FROM users WHERE first_name = ? AND last_name = ?";
        $params = [$firstName, $lastName];
        
        if ($excludeUserId) {
            $sql .= " AND id != ?";
            $params[] = $excludeUserId;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return !empty($result);
    }

    public function getPendingApplications()
    {
        $sql = "SELECT * FROM users WHERE approval_status = 'pending' ORDER BY applied_at DESC";
        return $this->db->fetchAll($sql);
    }

    public function approveUser($userId, $adminUserId)
    {
        $sql = "UPDATE users 
                SET approval_status = 'approved', 
                    is_active = 1, 
                    approved_by_user_id = ?,
                    approved_at = NOW()
                WHERE id = ?";
        $this->db->query($sql, [$adminUserId, $userId]);
        
        // Log the approval
        $this->audit->log('user_approved', 'users', $userId, [
            'approved_by' => $_SESSION['display_name'] ?? 'Admin'
        ], $adminUserId);
    }

    public function denyUser($userId, $adminUserId, $reason = null)
    {
        $sql = "UPDATE users 
                SET approval_status = 'denied', 
                    is_active = 0,
                    approved_by_user_id = ?,
                    approved_at = NOW(),
                    denial_reason = ?
                WHERE id = ?";
        $this->db->query($sql, [$adminUserId, $reason, $userId]);
        
        // Log the denial
        $this->audit->log('user_denied', 'users', $userId, [
            'denied_by' => $_SESSION['display_name'] ?? 'Admin',
            'reason' => $reason
        ], $adminUserId);
    }

    public function createPendingUser($data)
    {
        // Generate a unique username from email (before @ symbol) or use first+last name
        $username = $data['username'] ?? strtolower($data['first_name'] . $data['last_name']);
        
        $sql = "INSERT INTO users (username, first_name, last_name, email, password_hash, role, is_active, approval_status, applied_at) 
                VALUES (?, ?, ?, ?, ?, 'staff', 0, 'pending', NOW())";
        
        $this->db->query($sql, [
            $username,
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT)
        ]);

        $userId = $this->db->lastInsertId();
        
        // Log the application
        $this->audit->log('user_application_submitted', 'users', $userId, [
            'name' => "{$data['first_name']} {$data['last_name']}",
            'email' => $data['email']
        ]);

        return $userId;
    }
}

