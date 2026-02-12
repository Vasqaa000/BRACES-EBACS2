-- Migration: Add signup approval system
-- Date: 2025-10-26

USE barangay_app;

-- Add approval status column to users table
ALTER TABLE users ADD COLUMN IF NOT EXISTS approval_status ENUM('pending', 'approved', 'denied') DEFAULT 'approved' AFTER is_active;
ALTER TABLE users ADD COLUMN IF NOT EXISTS approved_by_user_id INT DEFAULT NULL AFTER approval_status;
ALTER TABLE users ADD COLUMN IF NOT EXISTS approved_at DATETIME DEFAULT NULL AFTER approved_by_user_id;
ALTER TABLE users ADD COLUMN IF NOT EXISTS denial_reason TEXT DEFAULT NULL AFTER approved_at;
ALTER TABLE users ADD COLUMN IF NOT EXISTS applied_at DATETIME DEFAULT CURRENT_TIMESTAMP AFTER denial_reason;

-- Add index for faster queries on approval status
ALTER TABLE users ADD INDEX idx_approval_status (approval_status);

-- Update existing users to have 'approved' status
UPDATE users SET approval_status = 'approved', approved_at = created_at WHERE approval_status IS NULL OR approval_status = 'approved';

-- Add unique constraint for email
ALTER TABLE users ADD UNIQUE INDEX idx_unique_email (email);

-- Add composite index for name uniqueness check (we'll check this in application code)
ALTER TABLE users ADD INDEX idx_name_combo (first_name, last_name);

SELECT 'Migration 003: Signup approval system completed successfully!' as status;
