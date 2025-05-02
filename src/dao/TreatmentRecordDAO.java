package dao;

import entity.TreatmentRecord;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;
import java.util.Map;
import java.util.HashMap;

public class TreatmentRecordDAO implements DAO<TreatmentRecord> {
    private DatabaseConnection db;
    private AppointmentDAO appointmentDAO;
    private UserDAO userDAO;
    
    public TreatmentRecordDAO(DatabaseConnection db) {
        this.db = db;
        this.appointmentDAO = new AppointmentDAO(db);
        this.userDAO = new UserDAO(db);
    }
    
    @Override
    public TreatmentRecord getById(int id) throws SQLException {
        String query = "SELECT * FROM TreatmentRecord WHERE record_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return new TreatmentRecord(
                    rs.getInt("record_id"),
                    appointmentDAO.getById(rs.getInt("appointment_id")),
                    userDAO.getById(rs.getInt("therapist_id")),
                    rs.getString("treatment_details")
                );
            }
        }
        return null;
    }
    
    @Override
    public List<TreatmentRecord> getAll() throws SQLException {
        List<TreatmentRecord> records = new ArrayList<>();
        String query = "SELECT * FROM TreatmentRecord ORDER BY record_id DESC";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                records.add(new TreatmentRecord(
                    rs.getInt("record_id"),
                    appointmentDAO.getById(rs.getInt("appointment_id")),
                    userDAO.getById(rs.getInt("therapist_id")),
                    rs.getString("treatment_details")
                ));
            }
        }
        return records;
    }
    
    @Override
    public void insert(TreatmentRecord record) throws SQLException {
        String query = "INSERT INTO TreatmentRecord (appointment_id, therapist_id, treatment_details) " +
                      "VALUES (?, ?, ?)";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query, Statement.RETURN_GENERATED_KEYS)) {
            stmt.setInt(1, record.getAppointment().getAppointmentId());
            stmt.setInt(2, record.getTherapist().getUserId());
            stmt.setString(3, record.getTreatmentDetails());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void update(TreatmentRecord record) throws SQLException {
        String query = "UPDATE TreatmentRecord SET treatment_details = ? WHERE record_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setString(1, record.getTreatmentDetails());
            stmt.setInt(2, record.getRecordId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void delete(int id) throws SQLException {
        String query = "DELETE FROM TreatmentRecord WHERE record_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            stmt.executeUpdate();
        }
    }
    
    public List<TreatmentRecord> getRecordsByTherapist(int therapistId) throws SQLException {
        List<TreatmentRecord> records = new ArrayList<>();
        String query = "SELECT * FROM TreatmentRecord WHERE therapist_id = ? ORDER BY record_id DESC";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, therapistId);
            ResultSet rs = stmt.executeQuery();
            while (rs.next()) {
                records.add(new TreatmentRecord(
                    rs.getInt("record_id"),
                    appointmentDAO.getById(rs.getInt("appointment_id")),
                    userDAO.getById(rs.getInt("therapist_id")),
                    rs.getString("treatment_details")
                ));
            }
        }
        return records;
    }
    
    public List<TreatmentRecord> getRecordsByAppointment(int appointmentId) throws SQLException {
        List<TreatmentRecord> records = new ArrayList<>();
        String query = "SELECT * FROM TreatmentRecord WHERE appointment_id = ? ORDER BY record_id DESC";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, appointmentId);
            ResultSet rs = stmt.executeQuery();
            while (rs.next()) {
                records.add(new TreatmentRecord(
                    rs.getInt("record_id"),
                    appointmentDAO.getById(rs.getInt("appointment_id")),
                    userDAO.getById(rs.getInt("therapist_id")),
                    rs.getString("treatment_details")
                ));
            }
        }
        return records;
    }
    
    public List<Map<String, Object>> getPatientTreatmentHistory(int patientId) throws SQLException {
        List<Map<String, Object>> history = new ArrayList<>();
        String query = "SELECT * FROM patient_treatment_history WHERE patient_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, patientId);
            ResultSet rs = stmt.executeQuery();
            while (rs.next()) {
                Map<String, Object> record = new HashMap<>();
                record.put("patient_id", rs.getInt("patient_id"));
                record.put("patient_name", rs.getString("patient_name"));
                record.put("appointment_date", rs.getTimestamp("appointment_date").toLocalDateTime());
                record.put("therapist_name", rs.getString("therapist_name"));
                record.put("treatment_details", rs.getString("treatment_details"));
                record.put("payment_amount", rs.getBigDecimal("payment_amount"));
                record.put("payment_status", rs.getString("payment_status"));
                history.add(record);
            }
        }
        return history;
    }
} 