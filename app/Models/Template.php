<?php

namespace App\Models;

use App\Core\Database;

class Template
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll()
    {
        $sql = "SELECT template_id, name, description, 
                LEFT(html_content, 200) as preview, 
                created_at, updated_at, is_active 
                FROM document_templates 
                ORDER BY name";
        return $this->db->fetchAll($sql);
    }

    public function getActive()
    {
        $sql = "SELECT template_id, name, description, 
                LEFT(html_content, 200) as preview, 
                created_at, updated_at, is_active 
                FROM document_templates 
                WHERE is_active = 1
                ORDER BY name";
        return $this->db->fetchAll($sql);
    }

    public function toggleStatus($templateId)
    {
        $sql = "UPDATE document_templates SET is_active = NOT is_active WHERE template_id = ?";
        $this->db->query($sql, [$templateId]);
        return true;
    }

    public function findById($templateId)
    {
        $sql = "SELECT * FROM document_templates WHERE template_id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$templateId]);
    }

    public function create($name, $description, $htmlContent)
    {
        $sql = "INSERT INTO document_templates (name, description, html_content) 
                VALUES (?, ?, ?)";
        $this->db->query($sql, [$name, $description, $htmlContent]);
        return $this->db->lastInsertId();
    }

    public function update($templateId, $name, $description, $htmlContent)
    {
        $sql = "UPDATE document_templates 
                SET name = ?, description = ?, html_content = ? 
                WHERE template_id = ?";
        $this->db->query($sql, [$name, $description, $htmlContent, $templateId]);
        return true;
    }

    public function delete($templateId)
    {
        $sql = "DELETE FROM document_templates WHERE template_id = ?";
        $this->db->query($sql, [$templateId]);
        return true;
    }
}

