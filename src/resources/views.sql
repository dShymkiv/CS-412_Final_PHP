-- Представлення для перегляду всіх активних прийомів
CREATE OR REPLACE VIEW active_appointments AS
SELECT 
    a.appointment_id,
    a.appointment_date,
    p.name as patient_name,
    p.phone as patient_phone,
    u.name as therapist_name,
    u.email as therapist_email
FROM Appointment a
JOIN Patient p ON a.patient_id = p.patient_id
JOIN User u ON a.therapist_id = u.user_id
WHERE a.appointment_date >= CURRENT_TIMESTAMP
ORDER BY a.appointment_date;

-- Представлення для перегляду статистики платежів
CREATE OR REPLACE VIEW payment_statistics AS
SELECT 
    p.payment_status,
    COUNT(*) as payment_count,
    SUM(p.amount) as total_amount,
    AVG(p.amount) as average_amount
FROM Payment p
GROUP BY p.payment_status;

-- Представлення для перегляду завантаженості терапевтів
CREATE OR REPLACE VIEW therapist_schedule AS
SELECT 
    u.user_id,
    u.name as therapist_name,
    COUNT(a.appointment_id) as appointment_count,
    MIN(a.appointment_date) as first_appointment,
    MAX(a.appointment_date) as last_appointment
FROM User u
LEFT JOIN Appointment a ON u.user_id = a.therapist_id
WHERE u.role_id = (SELECT role_id FROM Role WHERE role_name = 'THERAPIST')
GROUP BY u.user_id, u.name;

-- Представлення для перегляду історії лікування пацієнтів
CREATE OR REPLACE VIEW patient_treatment_history AS
SELECT 
    p.patient_id,
    p.name as patient_name,
    a.appointment_date,
    u.name as therapist_name,
    tr.treatment_details,
    py.amount as payment_amount,
    py.payment_status
FROM Patient p
JOIN Appointment a ON p.patient_id = a.patient_id
JOIN User u ON a.therapist_id = u.user_id
LEFT JOIN TreatmentRecord tr ON a.appointment_id = tr.appointment_id
LEFT JOIN Payment py ON a.appointment_id = py.appointment_id
ORDER BY a.appointment_date DESC; 