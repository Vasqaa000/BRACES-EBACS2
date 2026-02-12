<?php

namespace App\Models;

use App\Core\Database;
use App\Core\AuditLogger;

class Person
{
    private $db;
    private $audit;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->audit = new AuditLogger();
    }

    public function getAll($search = null, $limit = 100, $offset = 0, $filters = [])
    {
        $sql = "SELECT * FROM persons WHERE is_deleted = 0";
        $params = [];

        if ($search) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR middle_name LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Address filter (barangay, municipality, or province)
        if (!empty($filters['address'])) {
            $sql .= " AND (barangay LIKE ? OR municipality LIKE ? OR province LIKE ?)";
            $addressTerm = "%{$filters['address']}%";
            $params[] = $addressTerm;
            $params[] = $addressTerm;
            $params[] = $addressTerm;
        }

        // Created by filter
        if (!empty($filters['created_by'])) {
            $sql .= " AND created_by = ?";
            $params[] = $filters['created_by'];
        }

        $sql .= " ORDER BY last_name, first_name LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    public function getDeleted($search = null, $limit = 100, $offset = 0, $filters = [])
    {
        $sql = "SELECT * FROM persons WHERE is_deleted = 1";
        $params = [];

        if ($search) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR middle_name LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Address filter
        if (!empty($filters['address'])) {
            $sql .= " AND (barangay LIKE ? OR municipality LIKE ? OR province LIKE ?)";
            $addressTerm = "%{$filters['address']}%";
            $params[] = $addressTerm;
            $params[] = $addressTerm;
            $params[] = $addressTerm;
        }

        // Deleted by filter
        if (!empty($filters['deleted_by'])) {
            $sql .= " AND deleted_by = ?";
            $params[] = $filters['deleted_by'];
        }

        $sql .= " ORDER BY deleted_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    public function checkDuplicate($firstName, $lastName, $birthdate, $excludeId = null)
    {
        $sql = "SELECT person_id, first_name, middle_name, last_name, birthdate 
                FROM persons 
                WHERE first_name = ? AND last_name = ? AND birthdate = ? AND is_deleted = 0";
        $params = [$firstName, $lastName, $birthdate];
        
        if ($excludeId) {
            $sql .= " AND person_id != ?";
            $params[] = $excludeId;
        }
        
        return $this->db->fetchAll($sql, $params);
    }

    public function findById($personId)
    {
        $sql = "SELECT * FROM persons WHERE person_id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$personId]);
    }

    public function create($data)
    {
        // Ensure consent is given
        if (empty($data['consent_given'])) {
            throw new \Exception("Consent must be given before creating a person record.");
        }

        // Get current user's full name
        $userModel = new User();
        $currentUser = $userModel->findById($_SESSION['user_id']);
        $createdBy = $currentUser['first_name'] . ' ' . $currentUser['last_name'];

        $sql = "INSERT INTO persons (
                    first_name, middle_name, last_name, suffix, birthdate, gender, 
                    barangay, municipality, province, contact_number, 
                    valid_id_type, valid_id_number, consent_given, created_by_user_id,
                    photo_path, email, created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $userId = $_SESSION['user_id'] ?? null;
        
        $this->db->query($sql, [
            $data['first_name'],
            $data['middle_name'] ?? null,
            $data['last_name'],
            $data['suffix'] ?? null,
            $data['birthdate'] ?? null,
            $data['gender'] ?? 'Male',
            $data['barangay'] ?? null,
            $data['municipality'] ?? null,
            $data['province'] ?? null,
            $data['contact_number'] ?? null,
            $data['valid_id_type'] ?? null,
            $data['valid_id_number'] ?? null,
            1, // consent_given
            $userId,
            $data['photo_path'] ?? null,
            $data['email'] ?? null,
            $createdBy
        ]);

        $personId = $this->db->lastInsertId();

        // Log consent and creation
        $this->audit->log('person_created', 'persons', $personId, [
            'name' => "{$data['first_name']} {$data['last_name']}",
            'consent_given' => true,
            'consent_timestamp' => date('Y-m-d H:i:s'),
            'created_by' => $createdBy
        ], $userId);

        return $personId;
    }

    public function update($personId, $data)
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        $sql = "UPDATE persons SET 
                first_name = ?, middle_name = ?, last_name = ?, suffix = ?,
                birthdate = ?, gender = ?, barangay = ?, municipality = ?, province = ?,
                contact_number = ?, valid_id_type = ?, valid_id_number = ?, 
                photo_path = ?, email = ?, updated_by_user_id = ?
                WHERE person_id = ?";
        
        $this->db->query($sql, [
            $data['first_name'],
            $data['middle_name'] ?? null,
            $data['last_name'],
            $data['suffix'] ?? null,
            $data['birthdate'] ?? null,
            $data['gender'] ?? 'Male',
            $data['barangay'] ?? null,
            $data['municipality'] ?? null,
            $data['province'] ?? null,
            $data['contact_number'] ?? null,
            $data['valid_id_type'] ?? null,
            $data['valid_id_number'] ?? null,
            $data['photo_path'] ?? null,
            $data['email'] ?? null,
            $userId,
            $personId
        ]);

        $this->audit->log('person_updated', 'persons', $personId, array_merge($data, [
            'updated_by' => $_SESSION['display_name'] ?? 'Unknown'
        ]), $userId);
        return true;
    }

    public function delete($personId, $deletedBy)
    {
        // Soft delete - mark as deleted
        $person = $this->findById($personId);
        $userId = $_SESSION['user_id'] ?? null;
        
        $sql = "UPDATE persons SET is_deleted = 1, deleted_by = ?, deleted_at = NOW() WHERE person_id = ?";
        $this->db->query($sql, [$deletedBy, $personId]);
        
        $this->audit->log('person_deleted', 'persons', $personId, array_merge($person, [
            'deleted_by' => $deletedBy
        ]), $userId);
        
        return true;
    }

    public function restore($personId)
    {
        $userId = $_SESSION['user_id'] ?? null;
        $person = $this->findById($personId);
        
        $sql = "UPDATE persons SET is_deleted = 0, deleted_by = NULL, deleted_at = NULL WHERE person_id = ?";
        $this->db->query($sql, [$personId]);
        
        $this->audit->log('person_restored', 'persons', $personId, $person, $userId);
        return true;
    }

    public function count($search = null, $filters = [], $deleted = false)
    {
        $sql = "SELECT COUNT(*) as total FROM persons WHERE is_deleted = ?";
        $params = [$deleted ? 1 : 0];

        if ($search) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR middle_name LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($filters['address'])) {
            $sql .= " AND (barangay LIKE ? OR municipality LIKE ? OR province LIKE ?)";
            $addressTerm = "%{$filters['address']}%";
            $params[] = $addressTerm;
            $params[] = $addressTerm;
            $params[] = $addressTerm;
        }

        if (!empty($filters['created_by'])) {
            $sql .= " AND created_by = ?";
            $params[] = $filters['created_by'];
        }

        if (!empty($filters['deleted_by']) && $deleted) {
            $sql .= " AND deleted_by = ?";
            $params[] = $filters['deleted_by'];
        }

        $result = $this->db->fetchOne($sql, $params);
        return $result['total'] ?? 0;
    }
}

