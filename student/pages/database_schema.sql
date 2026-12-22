-- Starter schema for later MySQL integration. Review with your database teammate.
CREATE DATABASE IF NOT EXISTS physioassist CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE physioassist;
CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  public_id CHAR(32) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  matric_no VARCHAR(40) NOT NULL UNIQUE,
  faculty VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  program VARCHAR(150) NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE appointments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(30) NOT NULL UNIQUE,
  user_id BIGINT UNSIGNED NOT NULL,
  service VARCHAR(150) NOT NULL,
  appointment_date DATE NOT NULL,
  time_slot VARCHAR(30) NOT NULL,
  therapist VARCHAR(150) NULL,
  reason TEXT NOT NULL,
  notes TEXT NULL,
  status ENUM('Pending','Approved','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_appointments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_appointment_user_date (user_id, appointment_date)
);
