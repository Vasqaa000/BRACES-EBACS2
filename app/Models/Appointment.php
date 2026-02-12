<?php

namespace App\Models;

use App\Core\Database;
use App\Core\AuditLogger;

class Appointment
{
    private $db;
    private $audit;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->audit = new AuditLogger();
    }

    public function getAll($filters = [])
    {
        $sql = "SELECT a.*, p.first_name, p.last_name 
                FROM appointments a 
                LEFT JOIN persons p ON a.person_id = p.person_id 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['from_date'])) {
            $sql .= " AND a.start_datetime >= ?";
            $params[] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $sql .= " AND a.end_datetime <= ?";
            $params[] = $filters['to_date'];
        }

        $sql .= " ORDER BY a.start_datetime ASC";

        return $this->db->fetchAll($sql, $params);
    }

    public function findById($apptId)
    {
        $sql = "SELECT a.*, p.first_name, p.last_name 
                FROM appointments a 
                LEFT JOIN persons p ON a.person_id = p.person_id 
                WHERE a.appt_id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$apptId]);
    }

    public function create($data)
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        $sql = "INSERT INTO appointments (
                    person_id, title, description, assigned_staff, 
                    start_datetime, end_datetime, location, created_by_user_id
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $this->db->query($sql, [
            $data['person_id'] ?? null,
            $data['title'],
            $data['description'] ?? null,
            $data['assigned_staff'] ?? null,
            $data['start_datetime'],
            $data['end_datetime'],
            $data['location'] ?? null,
            $userId
        ]);

        $apptId = $this->db->lastInsertId();
        
        $this->audit->log('appointment_created', 'appointments', $apptId, [
            'title' => $data['title'],
            'created_by' => $_SESSION['display_name'] ?? 'Unknown'
        ], $userId);

        return $apptId;
    }

    public function update($apptId, $data)
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        $sql = "UPDATE appointments SET 
                person_id = ?, title = ?, description = ?, assigned_staff = ?,
                start_datetime = ?, end_datetime = ?, location = ?, updated_by_user_id = ?
                WHERE appt_id = ?";
        
        $this->db->query($sql, [
            $data['person_id'] ?? null,
            $data['title'],
            $data['description'] ?? null,
            $data['assigned_staff'] ?? null,
            $data['start_datetime'],
            $data['end_datetime'],
            $data['location'] ?? null,
            $userId,
            $apptId
        ]);

        $this->audit->log('appointment_updated', 'appointments', $apptId, [
            'title' => $data['title'],
            'updated_by' => $_SESSION['display_name'] ?? 'Unknown'
        ], $userId);

        return true;
    }

    public function delete($apptId)
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        $appt = $this->findById($apptId);
        
        $sql = "DELETE FROM appointments WHERE appt_id = ?";
        $this->db->query($sql, [$apptId]);
        
        $this->audit->log('appointment_deleted', 'appointments', $apptId, [
            'title' => $appt['title'] ?? 'Unknown',
            'deleted_by' => $_SESSION['display_name'] ?? 'Unknown'
        ], $userId);
        
        return true;
    }

    public function updateGoogleEventId($apptId, $eventId)
    {
        $sql = "UPDATE appointments SET google_event_id = ? WHERE appt_id = ?";
        $this->db->query($sql, [$eventId, $apptId]);
    }

    public function markReminderSent($apptId)
    {
        $sql = "UPDATE appointments SET reminder_email_sent = 1 WHERE appt_id = ?";
        $this->db->query($sql, [$apptId]);
    }

    // Multiple persons methods
    public function addPersons($apptId, $personIds)
    {
        if (empty($personIds)) return;
        
        // First clear existing persons
        $this->db->query("DELETE FROM appointment_persons WHERE appt_id = ?", [$apptId]);
        
        // Add new persons
        foreach ($personIds as $personId) {
            $sql = "INSERT INTO appointment_persons (appt_id, person_id) VALUES (?, ?)";
            $this->db->query($sql, [$apptId, $personId]);
        }
    }

    public function getPersons($apptId)
    {
        $sql = "SELECT p.* FROM persons p
                INNER JOIN appointment_persons ap ON p.person_id = ap.person_id
                WHERE ap.appt_id = ? AND p.is_deleted = 0";
        return $this->db->fetchAll($sql, [$apptId]);
    }

    // Multiple staff methods
    public function addStaff($apptId, $userIds)
    {
        if (empty($userIds)) return;
        
        // First clear existing staff
        $this->db->query("DELETE FROM appointment_staff WHERE appt_id = ?", [$apptId]);
        
        // Add new staff
        foreach ($userIds as $userId) {
            $sql = "INSERT INTO appointment_staff (appt_id, user_id) VALUES (?, ?)";
            $this->db->query($sql, [$apptId, $userId]);
        }
    }

    public function getStaff($apptId)
    {
        $sql = "SELECT u.* FROM users u
                INNER JOIN appointment_staff ast ON u.id = ast.user_id
                WHERE ast.appt_id = ?";
        return $this->db->fetchAll($sql, [$apptId]);
    }

    public function markStaffEmailSent($apptId, $userId)
    {
        $sql = "UPDATE appointment_staff SET email_sent = 1 
                WHERE appt_id = ? AND user_id = ?";
        $this->db->query($sql, [$apptId, $userId]);
    }
}

