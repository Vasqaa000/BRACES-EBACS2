-- Migration: Enhance appointments for multiple persons and staff
-- Date: October 26, 2025

-- Create junction table for multiple persons per appointment
CREATE TABLE IF NOT EXISTS appointment_persons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appt_id INT NOT NULL,
  person_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appt_id) REFERENCES appointments(appt_id) ON DELETE CASCADE,
  FOREIGN KEY (person_id) REFERENCES persons(person_id) ON DELETE CASCADE,
  UNIQUE KEY unique_appt_person (appt_id, person_id)
);

-- Create junction table for multiple staff per appointment
CREATE TABLE IF NOT EXISTS appointment_staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appt_id INT NOT NULL,
  user_id INT NOT NULL,
  email_sent TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appt_id) REFERENCES appointments(appt_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY unique_appt_staff (appt_id, user_id)
);

-- Migrate existing person_id data
INSERT INTO appointment_persons (appt_id, person_id)
SELECT appt_id, person_id 
FROM appointments 
WHERE person_id IS NOT NULL;

-- Add indexes
CREATE INDEX idx_appointment_persons_appt ON appointment_persons(appt_id);
CREATE INDEX idx_appointment_persons_person ON appointment_persons(person_id);
CREATE INDEX idx_appointment_staff_appt ON appointment_staff(appt_id);
CREATE INDEX idx_appointment_staff_user ON appointment_staff(user_id);

-- Note: Keep person_id column for now for backward compatibility
-- Can be removed in future migration after full transition
