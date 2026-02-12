-- Migration: Add void tracking and datetime fields to documents
-- Date: October 26, 2025

-- Add voided_by and voided_at columns to track who voided the document and when
ALTER TABLE documents 
ADD COLUMN voided_by VARCHAR(100) NULL AFTER status,
ADD COLUMN voided_at DATETIME NULL AFTER voided_by;

-- Add issued_at column to store the exact date and time of issuance
ALTER TABLE documents
ADD COLUMN issued_at DATETIME NULL AFTER issued_on;

-- Update existing documents to set issued_at from issued_on (set to noon for existing records)
UPDATE documents 
SET issued_at = CONCAT(issued_on, ' 12:00:00') 
WHERE issued_at IS NULL AND issued_on IS NOT NULL;

-- Add is_active column to document_templates for enable/disable functionality
ALTER TABLE document_templates
ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER updated_at;

-- Add index for better query performance
CREATE INDEX idx_documents_voided_by ON documents(voided_by);
CREATE INDEX idx_documents_issued_at ON documents(issued_at);
CREATE INDEX idx_templates_is_active ON document_templates(is_active);
