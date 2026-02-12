-- Migration: Enhance persons table with additional fields
-- Date: October 26, 2025

-- Add profile photo field
ALTER TABLE persons 
ADD COLUMN photo_path VARCHAR(255) NULL AFTER province;

-- Add email field for sending notifications
ALTER TABLE persons
ADD COLUMN email VARCHAR(100) NULL AFTER photo_path;

-- Add created_by to track which user created the person
ALTER TABLE persons
ADD COLUMN created_by VARCHAR(100) NULL AFTER email;

-- Add soft delete fields
ALTER TABLE persons
ADD COLUMN is_deleted TINYINT(1) DEFAULT 0 AFTER created_by,
ADD COLUMN deleted_by VARCHAR(100) NULL AFTER is_deleted,
ADD COLUMN deleted_at DATETIME NULL AFTER deleted_by;

-- Add indexes for better performance
CREATE INDEX idx_persons_email ON persons(email);
CREATE INDEX idx_persons_is_deleted ON persons(is_deleted);
CREATE INDEX idx_persons_deleted_by ON persons(deleted_by);
CREATE INDEX idx_persons_created_by ON persons(created_by);

-- Add composite index for name-based duplicate detection
CREATE INDEX idx_persons_duplicate_check ON persons(first_name, last_name, birthdate, is_deleted);
