-- =====================================================================
-- PHYSIOASSIST - Full Database Initialization & Seed Script
-- Menggabungkan skema pangkalan data dan data contoh awal
-- =====================================================================

CREATE DATABASE IF NOT EXISTS physioassist_db;
USE physioassist_db;

-- ---------------------------------------------------------------------
-- 1. STRUKTUR JADUAL (SCHEMA)
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    matric_or_staff_id VARCHAR(30) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    phone_number VARCHAR(25) NULL,
    faculty VARCHAR(100) NULL,
    program_year VARCHAR(100) NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    service_code VARCHAR(20) NOT NULL UNIQUE,
    service_name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NULL,
    duration_minutes INT NOT NULL DEFAULT 45,
    description TEXT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE IF NOT EXISTS schedules (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    slot_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    bay_or_room VARCHAR(80) NULL,
    assigned_admin_id INT NULL,
    status ENUM('available', 'booked', 'unavailable') NOT NULL DEFAULT 'available',
    notes VARCHAR(255) NULL,
    CONSTRAINT fk_schedules_admin
        FOREIGN KEY (assigned_admin_id) REFERENCES users(user_id)
        ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_code VARCHAR(30) NOT NULL UNIQUE,
    student_id INT NOT NULL,
    service_id INT NOT NULL,
    schedule_id INT NOT NULL,
    chief_complaint TEXT NULL,
    medical_notes TEXT NULL,
    status ENUM('pending', 'approved', 'completed', 'cancelled', 'rescheduled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_student
        FOREIGN KEY (student_id) REFERENCES users(user_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_appointments_service
        FOREIGN KEY (service_id) REFERENCES services(service_id)
        ON DELETE RESTRICT,
    CONSTRAINT fk_appointments_schedule
        FOREIGN KEY (schedule_id) REFERENCES schedules(schedule_id)
        ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS medical_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    appointment_id INT NULL,
    recorded_by_admin_id INT NULL,
    complaint_summary VARCHAR(255) NULL,
    pain_score INT NULL,
    treatment_given TEXT NULL,
    clinical_notes TEXT NULL,
    next_session_note VARCHAR(255) NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_records_student
        FOREIGN KEY (student_id) REFERENCES users(user_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_records_appointment
        FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id)
        ON DELETE SET NULL,
    CONSTRAINT fk_records_admin
        FOREIGN KEY (recorded_by_admin_id) REFERENCES users(user_id)
        ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS announcements (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    target_audience ENUM('all', 'student', 'admin') NOT NULL DEFAULT 'all',
    status ENUM('draft', 'published', 'scheduled') NOT NULL DEFAULT 'draft',
    created_by_admin_id INT NULL,
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_announcements_admin
        FOREIGN KEY (created_by_admin_id) REFERENCES users(user_id)
        ON DELETE SET NULL
);

-- ---------------------------------------------------------------------
-- 2. DATA CONTOH AWAL (SEED DATA)
-- ---------------------------------------------------------------------

INSERT IGNORE INTO users (
    matric_or_staff_id, full_name, email, password_hash, role,
    phone_number, faculty, program_year, is_active
) VALUES
('STF001', 'Nurul Huda binti Ahmad', 'huda.physio@physioassist.edu.my', '$2y$10$exampleadminhash0000000000000000000000000000000000001', 'admin', '012-3456789', 'Fakulti Sains Kesihatan', 'Klinik Fisioterapi', TRUE),
('S2140101', 'Aiman Hakim bin Razak', 'aiman.hakim@student.edu.my', '$2y$10$examplestudenthash0000000000000000000000000000000001', 'student', '013-9876543', 'Fakulti Kejuruteraan', 'Tahun 3', TRUE),
('S2140102', 'Farah Nadia binti Ismail', 'farah.nadia@student.edu.my', '$2y$10$examplestudenthash0000000000000000000000000000000002', 'student', '019-2233445', 'Fakulti Pengurusan', 'Tahun 2', TRUE);

INSERT IGNORE INTO services (
    service_code, service_name, category, duration_minutes, description, is_active
) VALUES
('PHY-MSK', 'Musculoskeletal Physiotherapy', 'Orthopedic & Joint', 45, 'Penilaian dan rawatan sakit belakang, leher, bahu, serta kecederaan otot dan sendi.', TRUE),
('PHY-SPT', 'Sports Injury Rehabilitation', 'Sports Rehab', 60, 'Pemulihan kecederaan sukan seperti terseliuh, regangan ligamen, dan latihan semula pergerakan.', TRUE),
('PHY-PST', 'Postural & Ergonomic Assessment', 'Prevention & Posture', 30, 'Pemeriksaan postur badan dan panduan ergonomik untuk pelajar yang banyak duduk atau belajar.', TRUE);

INSERT IGNORE INTO schedules (
    slot_date, start_time, end_time, bay_or_room, assigned_admin_id, status, notes
) VALUES
('2026-11-24', '09:00:00', '09:45:00', 'Bay 1', 1, 'booked', 'Slot pagi sesi musculoskeletal'),
('2026-11-24', '10:00:00', '11:00:00', 'Bay 2', 1, 'available', 'Slot tersedia untuk kecederaan sukan'),
('2026-11-25', '14:00:00', '14:30:00', 'Room A', 1, 'available', 'Sesi penilaian postur petang');

INSERT IGNORE INTO appointments (
    appointment_code, student_id, service_id, schedule_id,
    chief_complaint, medical_notes, status
) VALUES
('APT-2026-0001', 2, 1, 1, 'Sakit di bahagian bawah pinggang sejak minggu lepas selepas bermain futsal.', 'Tiada alahan ubat; pernah tergelincir sekali tahun lalu.', 'approved');

INSERT IGNORE INTO medical_records (
    student_id, appointment_id, recorded_by_admin_id,
    complaint_summary, pain_score, treatment_given, clinical_notes, next_session_note
) VALUES
(2, 1, 1, 'Lower back pain (LBP)', 6, 'Hot pack 15 minit, gentle lumbar stretching, dan nasihat postur.', 'Julat pergerakan sedikit terbatas pada fleksi ke hadapan; tiada tanda neurologi membimbangkan.', 'Ulang penilaian selepas 1 minggu dan tambah senaman core ringan.');

INSERT IGNORE INTO announcements (
    title, content, target_audience, status, created_by_admin_id, published_at
) VALUES
('Waktu Operasi Klinik Sepanjang Semester', 'Klinik Fisioterapi dibuka Isnin hingga Jumaat (8:30 pagi – 4:30 petang). Sila buat tempahan slot melalui sistem PHYSIOASSIST sebelum hadir.', 'all', 'published', 1, '2026-11-20 09:00:00'),
('Peringatan Kehadiran Janji Temu Pelajar', 'Pelajar diminta hadir 10 minit awal sebelum waktu slot yang ditempah dan memaklumkan pembatalan sekurang-kurangnya 24 jam lebih awal.', 'student', 'published', 1, '2026-11-21 08:30:00');