<?php

namespace App\Models;

use App\Core\Database;
use App\Core\AuditLogger;

class Document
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
        $sql = "SELECT d.*, p.first_name, p.last_name, t.name as template_name 
                FROM documents d 
                LEFT JOIN persons p ON d.person_id = p.person_id 
                LEFT JOIN document_templates t ON d.template_id = t.template_id 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['person_id'])) {
            $sql .= " AND d.person_id = ?";
            $params[] = $filters['person_id'];
        }

        if (!empty($filters['status'])) {
            if (is_array($filters['status'])) {
                $placeholders = str_repeat('?,', count($filters['status']) - 1) . '?';
                $sql .= " AND d.status IN ($placeholders)";
                $params = array_merge($params, $filters['status']);
            } else {
                $sql .= " AND d.status = ?";
                $params[] = $filters['status'];
            }
        }

        if (!empty($filters['from_date'])) {
            $sql .= " AND d.issued_on >= ?";
            $params[] = $filters['from_date'];
        }

        if (!empty($filters['to_date'])) {
            $sql .= " AND d.issued_on <= ?";
            $params[] = $filters['to_date'];
        }

        if (!empty($filters['template_id'])) {
            $sql .= " AND d.template_id = ?";
            $params[] = $filters['template_id'];
        }

        if (!empty($filters['issued_by'])) {
            $sql .= " AND d.issued_by = ?";
            $params[] = $filters['issued_by'];
        }

        $sql .= " ORDER BY d.issued_on DESC LIMIT 100";

        return $this->db->fetchAll($sql, $params);
    }

    public function findById($docId)
    {
        $sql = "SELECT d.*, p.first_name, p.last_name, t.name as template_name 
                FROM documents d 
                LEFT JOIN persons p ON d.person_id = p.person_id 
                LEFT JOIN document_templates t ON d.template_id = t.template_id 
                WHERE d.doc_id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$docId]);
    }

    public function create($personId, $templateId, $dataJson, $issuedBy, $pdfPath, $userId = null)
    {
        $sql = "INSERT INTO documents (person_id, template_id, data_json, issued_by, pdf_path, status, created_by_user_id, issued_at) 
                VALUES (?, ?, ?, ?, ?, 'issued', ?, NOW())";
        
        $this->db->query($sql, [
            $personId,
            $templateId,
            json_encode($dataJson),
            $issuedBy,
            $pdfPath,
            $userId ?? $_SESSION['user_id'] ?? null
        ]);

        $docId = $this->db->lastInsertId();

        // Audit log
        $this->audit->log('document_created', 'documents', $docId, [
            'person_id' => $personId,
            'template_id' => $templateId,
            'issued_by' => $issuedBy
        ], $userId ?? $_SESSION['user_id'] ?? null);

        return $docId;
    }

    public function voidDocument($docId, $voidedBy)
    {
        $sql = "UPDATE documents SET status = 'voided', voided_by = ?, voided_at = NOW() WHERE doc_id = ?";
        $this->db->query($sql, [$voidedBy, $docId]);

        $this->audit->log('document_voided', 'documents', $docId, [
            'voided_by' => $voidedBy
        ], $_SESSION['user_id'] ?? null);
        return true;
    }

    public function getByPersonId($personId)
    {
        $sql = "SELECT d.*, t.name as template_name 
                FROM documents d 
                LEFT JOIN document_templates t ON d.template_id = t.template_id 
                WHERE d.person_id = ? 
                ORDER BY d.issued_on DESC";
        return $this->db->fetchAll($sql, [$personId]);
    }

    public function countVoided()
    {
        $sql = "SELECT COUNT(*) as count FROM documents WHERE status = 'voided'";
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }
}

