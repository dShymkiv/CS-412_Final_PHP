package dao;

import entity.Appointment;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;
import java.util.Map;
import java.util.HashMap;

public class AppointmentDAO implements DAO<Appointment> {
    private DatabaseConnection db;
    private PatientDAO patientDAO;
    private UserDAO userDAO;
    
    public AppointmentDAO(DatabaseConnection db) {
        this.db = db;
        this.patientDAO = new PatientDAO(db);
        this.userDAO = new UserDAO(db);
    }
    
    @Override
    public Appointment getById(int id) throws SQLException {
        String query = "SELECT * FROM Appointment WHERE appointment_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return new Appointment(
                    rs.getInt("appointment_id"),
                    rs.getTimestamp("appointment_date").toLocalDateTime(),
                    patientDAO.getById(rs.getInt("patient_id")),
                    userDAO.getById(rs.getInt("therapist_id")),
                    userDAO.getById(rs.getInt("created_by"))
                );
            }
        }
        return null;
    }
    
    @Override
    public List<Appointment> getAll() throws SQLException {
        List<Appointment> appointments = new ArrayList<>();
        String query = "SELECT * FROM Appointment ORDER BY appointment_date";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                appointments.add(new Appointment(
                    rs.getInt("appointment_id"),
                    rs.getTimestamp("appointment_date").toLocalDateTime(),
                    patientDAO.getById(rs.getInt("patient_id")),
                    userDAO.getById(rs.getInt("therapist_id")),
                    userDAO.getById(rs.getInt("created_by"))
                ));
            }
        }
        return appointments;
    }
    
    @Override
    public void insert(Appointment appointment) throws SQLException {
        String query = "INSERT INTO Appointment (appointment_date, patient_id, therapist_id, created_by) " +
                      "VALUES (?, ?, ?, ?)";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query, Statement.RETURN_GENERATED_KEYS)) {
            stmt.setTimestamp(1, Timestamp.valueOf(appointment.getAppointmentDate()));
            stmt.setInt(2, appointment.getPatient().getPatientId());
            stmt.setInt(3, appointment.getTherapist().getUserId());
            stmt.setInt(4, appointment.getCreatedBy().getUserId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void update(Appointment appointment) throws SQLException {
        String query = "UPDATE Appointment SET appointment_date = ?, patient_id = ?, " +
                      "therapist_id = ?, created_by = ? WHERE appointment_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setTimestamp(1, Timestamp.valueOf(appointment.getAppointmentDate()));
            stmt.setInt(2, appointment.getPatient().getPatientId());
            stmt.setInt(3, appointment.getTherapist().getUserId());
            stmt.setInt(4, appointment.getCreatedBy().getUserId());
            stmt.setInt(5, appointment.getAppointmentId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void delete(int id) throws SQLException {
        String query = "DELETE FROM Appointment WHERE appointment_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            stmt.executeUpdate();
        }
    }
    
    public List<Map<String, Object>> getUpcomingAppointments() throws SQLException {
        List<Map<String, Object>> appointments = new ArrayList<>();
        String query = "SELECT * FROM upcoming_appointments ORDER BY appointment_date";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                Map<String, Object> appointment = new HashMap<>();
                appointment.put("appointment_id", rs.getInt("appointment_id"));
                appointment.put("appointment_date", rs.getTimestamp("appointment_date").toLocalDateTime());
                appointment.put("patient_id", rs.getInt("patient_id"));
                appointment.put("patient_name", rs.getString("patient_name"));
                appointment.put("therapist_id", rs.getInt("therapist_id"));
                appointment.put("therapist_name", rs.getString("therapist_name"));
                appointment.put("days_until", rs.getInt("days_until"));
                appointments.add(appointment);
            }
        }
        return appointments;
    }
    
    public List<Appointment> getAppointmentsByTherapist(int therapistId) throws SQLException {
        List<Appointment> appointments = new ArrayList<>();
        String query = "SELECT * FROM Appointment WHERE therapist_id = ? ORDER BY appointment_date";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, therapistId);
            ResultSet rs = stmt.executeQuery();
            while (rs.next()) {
                appointments.add(new Appointment(
                    rs.getInt("appointment_id"),
                    rs.getTimestamp("appointment_date").toLocalDateTime(),
                    patientDAO.getById(rs.getInt("patient_id")),
                    userDAO.getById(rs.getInt("therapist_id")),
                    userDAO.getById(rs.getInt("created_by"))
                ));
            }
        }
        return appointments;
    }
    
    public List<Map<String, Object>> getActiveAppointments() throws SQLException {
        List<Map<String, Object>> appointments = new ArrayList<>();
        String query = "SELECT * FROM active_appointments";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                Map<String, Object> appointment = new HashMap<>();
                appointment.put("appointment_id", rs.getInt("appointment_id"));
                appointment.put("appointment_date", rs.getTimestamp("appointment_date").toLocalDateTime());
                appointment.put("patient_name", rs.getString("patient_name"));
                appointment.put("patient_phone", rs.getString("patient_phone"));
                appointment.put("therapist_name", rs.getString("therapist_name"));
                appointment.put("therapist_email", rs.getString("therapist_email"));
                appointments.add(appointment);
            }
        }
        return appointments;
    }
    
    public List<Map<String, Object>> getTherapistSchedule() throws SQLException {
        List<Map<String, Object>> schedule = new ArrayList<>();
        String query = "SELECT * FROM therapist_schedule";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                Map<String, Object> therapist = new HashMap<>();
                therapist.put("user_id", rs.getInt("user_id"));
                therapist.put("therapist_name", rs.getString("therapist_name"));
                therapist.put("appointment_count", rs.getInt("appointment_count"));
                therapist.put("first_appointment", rs.getTimestamp("first_appointment") != null ? 
                    rs.getTimestamp("first_appointment").toLocalDateTime() : null);
                therapist.put("last_appointment", rs.getTimestamp("last_appointment") != null ? 
                    rs.getTimestamp("last_appointment").toLocalDateTime() : null);
                schedule.add(therapist);
            }
        }
        return schedule;
    }
} 