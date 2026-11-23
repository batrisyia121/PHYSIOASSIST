USE physioassist_db;

-- 1. Data contoh pengguna (1 Admin/Klinik & 2 Student)
-- Nota: Gunakan password_hash sebenar (contohnya password_hash() dalam PHP) apabila sambung ke backend
INSERT INTO users (
    matric_or_staff_id, full_name, email, password_hash, role,
    phone_number, faculty, program_year, is_active
) VALUES
('STF001', 'Nurul Huda binti Ahmad', 'huda.physio@physioassist.edu.my', '$2y$10$exampleadminhash0000000000000000000000000000000000001', 'admin', '012-3456789', 'Fakulti Sains Kesihatan', 'Klinik Fisioterapi', TRUE),
('S2140101', 'Aiman Hakim bin Razak', 'aiman.hakim@student.edu.my', '$2y$10$examplestudenthash0000000000000000000000000000000001', 'student', '013-9876543', 'Fakulti Kejuruteraan', 'Tahun 3', TRUE),
('S2140102', 'Farah Nadia binti Ismail', 'farah.nadia@student.edu.my', '$2y$10$examplestudenthash0000000000000000000000000000000002', 'student', '019-2233445', 'Fakulti Pengurusan', 'Tahun 2', TRUE);

-- 2. Data contoh perkhidmatan fisioterapi
INSERT INTO services (
    service_code, service_name, category, duration_minutes, description, is_active
) VALUES
('PHY-MSK', 'Musculoskeletal Physiotherapy', 'Orthopedic & Joint', 45, 'Penilaian dan rawatan sakit belakang, leher, bahu, serta kecederaan otot dan sendi.', TRUE),
('PHY-SPT', 'Sports Injury Rehabilitation', 'Sports Rehab', 60, 'Pemulihan kecederaan sukan seperti terseliuh, regangan ligamen, dan latihan semula pergerakan.', TRUE),
('PHY-PST', 'Postural & Ergonomic Assessment', 'Prevention & Posture', 30, 'Pemeriksaan postur badan dan panduan ergonomik untuk pelajar yang banyak duduk atau belajar.', TRUE);

-- 3. Data contoh slot jadual klinik
INSERT INTO schedules (
    slot_date, start_time, end_time, bay_or_room, assigned_admin_id, status, notes
) VALUES
('2026-11-24', '09:00:00', '09:45:00', 'Bay 1', 1, 'booked', 'Slot pagi sesi musculoskeletal'),
('2026-11-24', '10:00:00', '11:00:00', 'Bay 2', 1, 'available', 'Slot tersedia untuk kecederaan sukan'),
('2026-11-25', '14:00:00', '14:30:00', 'Room A', 1, 'available', 'Sesi penilaian postur petang');

-- 4. Data contoh tempahan janji temu
INSERT INTO appointments (
    appointment_code, student_id, service_id, schedule_id,
    chief_complaint, medical_notes, status
) VALUES
('APT-2026-0001', 2, 1, 1, 'Sakit di bahagian bawah pinggang sejak minggu lepas selepas bermain futsal.', 'Tiada alahan ubat; pernah tergelincir sekali tahun lalu.', 'approved');

-- 5. Data contoh rekod perubatan & rawatan
INSERT INTO medical_records (
    student_id, appointment_id, recorded_by_admin_id,
    complaint_summary, pain_score, treatment_given, clinical_notes, next_session_note
) VALUES
(2, 1, 1, 'Lower back pain (LBP)', 6, 'Hot pack 15 minit, gentle lumbar stretching, dan nasihat postur.', 'Julat pergerakan sedikit terbatas pada fleksi ke hadapan; tiada tanda neurologi membimbangkan.', 'Ulang penilaian selepas 1 minggu dan tambah senaman core ringan.');

-- 6. Data contoh pengumuman klinik
INSERT INTO announcements (
    title, content, target_audience, status, created_by_admin_id, published_at
) VALUES
('Waktu Operasi Klinik Sepanjang Semester', 'Klinik Fisioterapi dibuka Isnin hingga Jumaat (8:30 pagi – 4:30 petang). Sila buat tempahan slot melalui sistem PHYSIOASSIST sebelum hadir.', 'all', 'published', 1, '2026-11-20 09:00:00'),
('Peringatan Kehadiran Janji Temu Pelajar', 'Pelajar diminta hadir 10 minit awal sebelum waktu slot yang ditempah dan memaklumkan pembatalan sekurang-kurangnya 24 jam lebih awal.', 'student', 'published', 1, '2026-11-21 08:30:00');