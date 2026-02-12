USE barangay_app;

-- Step 1: Add new columns first (nullable to allow for migration)
ALTER TABLE users 
  ADD COLUMN first_name VARCHAR(100) NULL AFTER id,
  ADD COLUMN last_name VARCHAR(100) NULL AFTER first_name,
  ADD COLUMN email VARCHAR(255) NULL AFTER last_name,
  ADD COLUMN role ENUM('admin', 'staff') DEFAULT 'staff' AFTER email,
  ADD COLUMN otp_code VARCHAR(10) NULL AFTER password_hash,
  ADD COLUMN otp_expires_at DATETIME NULL AFTER otp_code,
  ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER otp_expires_at;

-- Step 2: Migrate existing data - set admin user data
UPDATE users 
SET first_name = 'admin', 
    last_name = 'admin', 
    email = CONCAT('admin-', id, '@localhost.local'),
    role = 'admin',
    is_active = 1
WHERE username = 'admin';

-- Step 3: Migrate any other existing users (if any)
UPDATE users 
SET first_name = COALESCE(first_name, username),
    last_name = COALESCE(last_name, 'User'),
    email = COALESCE(email, CONCAT(username, '-', id, '@localhost.local')),
    role = COALESCE(role, 'staff')
WHERE first_name IS NULL OR last_name IS NULL OR email IS NULL;

-- Step 4: Now make the columns NOT NULL and add constraints
ALTER TABLE users 
  MODIFY COLUMN first_name VARCHAR(100) NOT NULL,
  MODIFY COLUMN last_name VARCHAR(100) NOT NULL,
  MODIFY COLUMN email VARCHAR(255) NOT NULL,
  ADD UNIQUE KEY email_unique (email),
  ADD INDEX name_idx (first_name, last_name);

-- Step 5: Update display_name to be computed from first and last name
ALTER TABLE users 
  MODIFY COLUMN display_name VARCHAR(150) NULL;

UPDATE users 
SET display_name = CONCAT(first_name, ' ', last_name);

-- Add user_id tracking to existing tables for audit purposes
ALTER TABLE documents 
  ADD COLUMN created_by_user_id INT NULL AFTER issued_by,
  ADD COLUMN voided_by_user_id INT NULL AFTER created_by_user_id,
  ADD FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE SET NULL,
  ADD FOREIGN KEY (voided_by_user_id) REFERENCES users(id) ON DELETE SET NULL;

ALTER TABLE persons 
  ADD COLUMN created_by_user_id INT NULL AFTER consent_given,
  ADD COLUMN updated_by_user_id INT NULL AFTER created_by_user_id,
  ADD FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE SET NULL,
  ADD FOREIGN KEY (updated_by_user_id) REFERENCES users(id) ON DELETE SET NULL;

ALTER TABLE appointments 
  ADD COLUMN created_by_user_id INT NULL AFTER google_event_id,
  ADD COLUMN updated_by_user_id INT NULL AFTER created_by_user_id,
  ADD FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE SET NULL,
  ADD FOREIGN KEY (updated_by_user_id) REFERENCES users(id) ON DELETE SET NULL;

-- Create a password reset tokens table for added security
CREATE TABLE IF NOT EXISTS password_reset_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token VARCHAR(100) NOT NULL,
  otp_code VARCHAR(10) NOT NULL,
  expires_at DATETIME NOT NULL,
  used TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX user_idx (user_id),
  INDEX token_idx (token)
);
