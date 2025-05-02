package dao;

import entity.Patient;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class PatientDAO implements DAO<Patient> {
    private DatabaseConnection db;
    
    public PatientDAO(DatabaseConnection db) {
        this.db = db;
    }
    
    @Override
    public Patient getById(int id) throws SQLException {
        String query = "SELECT * FROM Patient WHERE patient_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return new Patient(
                    rs.getInt("patient_id"),
                    rs.getString("name"),
                    rs.getString("insurance_number"),
                    rs.getString("phone"),
                    rs.getString("email")
                );
            }
        }
        return null;
    }
    
    @Override
    public List<Patient> getAll() throws SQLException {
        List<Patient> patients = new ArrayList<>();
        String query = "SELECT * FROM Patient";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                patients.add(new Patient(
                    rs.getInt("patient_id"),
                    rs.getString("name"),
                    rs.getString("insurance_number"),
                    rs.getString("phone"),
                    rs.getString("email")
                ));
            }
        }
        return patients;
    }
    
    @Override
    public void insert(Patient patient) throws SQLException {
        String query = "INSERT INTO Patient (name, insurance_number, phone, email) VALUES (?, ?, ?, ?)";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query, Statement.RETURN_GENERATED_KEYS)) {
            stmt.setString(1, patient.getName());
            stmt.setString(2, patient.getInsuranceNumber());
            stmt.setString(3, patient.getPhone());
            stmt.setString(4, patient.getEmail());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void update(Patient patient) throws SQLException {
        String query = "UPDATE Patient SET name = ?, insurance_number = ?, phone = ?, email = ? WHERE patient_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setString(1, patient.getName());
            stmt.setString(2, patient.getInsuranceNumber());
            stmt.setString(3, patient.getPhone());
            stmt.setString(4, patient.getEmail());
            stmt.setInt(5, patient.getPatientId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void delete(int id) throws SQLException {
        String query = "DELETE FROM Patient WHERE patient_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            stmt.executeUpdate();
        }
    }
} 