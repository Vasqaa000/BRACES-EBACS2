CREATE DATABASE IF NOT EXISTS barangay_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barangay_app;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) DEFAULT '',
  display_name VARCHAR(150),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  last_login DATETIME NULL
);

CREATE TABLE IF NOT EXISTS persons (
  person_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  middle_name VARCHAR(100),
  last_name VARCHAR(100) NOT NULL,
  suffix VARCHAR(20),
  birthdate DATE,
  gender ENUM('Male','Female','Other') DEFAULT 'Male',
  barangay VARCHAR(150),
  municipality VARCHAR(150),
  province VARCHAR(150),
  contact_number VARCHAR(50),
  valid_id_type VARCHAR(100),
  valid_id_number VARCHAR(100),
  consent_given TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX name_idx (last_name, first_name)
);

CREATE TABLE IF NOT EXISTS document_templates (
  template_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  description TEXT,
  html_content LONGTEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS documents (
  doc_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NULL,
  template_id INT NOT NULL,
  data_json JSON NOT NULL,
  issued_by VARCHAR(150),
  issued_on DATETIME DEFAULT CURRENT_TIMESTAMP,
  pdf_path VARCHAR(500),
  status ENUM('issued','voided') DEFAULT 'issued',
  audit_log JSON,
  FOREIGN KEY (person_id) REFERENCES persons(person_id) ON DELETE SET NULL,
  INDEX person_idx (person_id)
);

CREATE TABLE IF NOT EXISTS appointments (
  appt_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  assigned_staff VARCHAR(150),
  start_datetime DATETIME NOT NULL,
  end_datetime DATETIME NOT NULL,
  location VARCHAR(255),
  reminder_email_sent TINYINT(1) DEFAULT 0,
  google_event_id VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (person_id) REFERENCES persons(person_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS audit_logs (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action_type VARCHAR(100),
  target_table VARCHAR(100),
  target_id INT,
  payload JSON,
  ip_address VARCHAR(100),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(150) UNIQUE,
  `value` TEXT
);

-- Insert default admin user with NULL password (must be set on first login)
-- Password will be set during first-time setup
INSERT INTO users (username, password_hash, display_name) 
VALUES ('admin', '', 'Administrator')
ON DUPLICATE KEY UPDATE username=username;
