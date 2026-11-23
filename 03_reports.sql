USE physioassist_db;

-- 1. Laporan lengkap rekod rawatan & sesi pesakit (Medical / Treatment Report)
SELECT
    mr.record_id,
    a.appointment_code,
    u.matric_or_staff_id,
    u.full_name AS student_name,
    u.faculty,
    s.service_name,
    mr.complaint_summary,
    mr.pain_score,
    mr.treatment_given,
    mr.clinical_notes,
    mr.next_session_note,
    adm.full_name AS recorded_by_staff,
    mr.recorded_at
FROM medical_records mr
LEFT JOIN appointments a ON mr.appointment_id = a.appointment_id
JOIN users u ON mr.student_id = u.user_id
LEFT JOIN services s ON a.service_id = s.service_id
LEFT JOIN users adm ON mr.recorded_by_admin_id = adm.user_id
ORDER BY mr.recorded_at DESC;

-- 2. Laporan ringkasan tahap kesakitan (Pain Score) mengikut pelajar
SELECT
    u.matric_or_staff_id,
    u.full_name AS student_name,
    COUNT(mr.record_id) AS total_sessions_recorded,
    MIN(mr.pain_score) AS lowest_pain_score,
    MAX(mr.pain_score) AS highest_pain_score,
    ROUND(AVG(mr.pain_score), 1) AS avg_pain_score
FROM medical_records mr
JOIN users u ON mr.student_id = u.user_id
GROUP BY u.user_id, u.matric_or_staff_id, u.full_name;

-- 3. Laporan ringkasan rawatan mengikut perkhidmatan fisioterapi
SELECT
    s.service_code,
    s.service_name,
    COUNT(mr.record_id) AS total_medical_records,
    ROUND(AVG(mr.pain_score), 1) AS avg_pain_score
FROM medical_records mr
LEFT JOIN appointments a ON mr.appointment_id = a.appointment_id
LEFT JOIN services s ON a.service_id = s.service_id
GROUP BY s.service_id, s.service_code, s.service_name;