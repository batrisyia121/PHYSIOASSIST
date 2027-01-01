- PHYSIO ASSIST DATABASE
-- ==========================================

CREATE DATABASE IF NOT EXISTS physioassist_db;

USE physioassist_db;


-- ==========================================
-- TABLE 1: STUDENTS
-- Used by Login, Signup and My Profile
-- ==========================================

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    matric_no VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    faculty VARCHAR(100),
    phone VARCHAR(20),
    gender VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

