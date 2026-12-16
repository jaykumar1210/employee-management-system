-- Back up first; resolve duplicate emails, then run exactly once.
ALTER TABLE employees ADD COLUMN password_hash VARCHAR(255) NULL;
ALTER TABLE attendance MODIFY punch_out_time DATETIME NULL DEFAULT NULL;
ALTER TABLE employees ADD UNIQUE KEY unique_employee_email (email);
