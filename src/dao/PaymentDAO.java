package dao;

import entity.Payment;
import java.sql.*;
import java.math.BigDecimal;
import java.util.ArrayList;
import java.util.List;
import java.util.Map;
import java.util.HashMap;

public class PaymentDAO implements DAO<Payment> {
    private DatabaseConnection db;
    private AppointmentDAO appointmentDAO;
    
    public PaymentDAO(DatabaseConnection db) {
        this.db = db;
        this.appointmentDAO = new AppointmentDAO(db);
    }
    
    @Override
    public Payment getById(int id) throws SQLException {
        String query = "SELECT * FROM Payment WHERE payment_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return new Payment(
                    rs.getInt("payment_id"),
                    rs.getBigDecimal("amount"),
                    rs.getTimestamp("payment_date").toLocalDateTime(),
                    Payment.PaymentStatus.valueOf(rs.getString("payment_status")),
                    appointmentDAO.getById(rs.getInt("appointment_id"))
                );
            }
        }
        return null;
    }
    
    @Override
    public List<Payment> getAll() throws SQLException {
        List<Payment> payments = new ArrayList<>();
        String query = "SELECT * FROM Payment ORDER BY payment_date DESC";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                payments.add(new Payment(
                    rs.getInt("payment_id"),
                    rs.getBigDecimal("amount"),
                    rs.getTimestamp("payment_date").toLocalDateTime(),
                    Payment.PaymentStatus.valueOf(rs.getString("payment_status")),
                    appointmentDAO.getById(rs.getInt("appointment_id"))
                ));
            }
        }
        return payments;
    }
    
    @Override
    public void insert(Payment payment) throws SQLException {
        String query = "INSERT INTO Payment (amount, payment_date, payment_status, appointment_id) " +
                      "VALUES (?, ?, ?, ?)";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query, Statement.RETURN_GENERATED_KEYS)) {
            stmt.setBigDecimal(1, payment.getAmount());
            stmt.setTimestamp(2, Timestamp.valueOf(payment.getPaymentDate()));
            stmt.setString(3, payment.getStatus().name());
            stmt.setInt(4, payment.getAppointment().getAppointmentId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void update(Payment payment) throws SQLException {
        String query = "UPDATE Payment SET amount = ?, payment_date = ?, payment_status = ? " +
                      "WHERE payment_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setBigDecimal(1, payment.getAmount());
            stmt.setTimestamp(2, Timestamp.valueOf(payment.getPaymentDate()));
            stmt.setString(3, payment.getStatus().name());
            stmt.setInt(4, payment.getPaymentId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void delete(int id) throws SQLException {
        String query = "DELETE FROM Payment WHERE payment_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            stmt.executeUpdate();
        }
    }
    
    public List<Payment> getPaymentsByStatus(Payment.PaymentStatus status) throws SQLException {
        List<Payment> payments = new ArrayList<>();
        String query = "SELECT * FROM Payment WHERE payment_status = ? ORDER BY payment_date DESC";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setString(1, status.name());
            ResultSet rs = stmt.executeQuery();
            while (rs.next()) {
                payments.add(new Payment(
                    rs.getInt("payment_id"),
                    rs.getBigDecimal("amount"),
                    rs.getTimestamp("payment_date").toLocalDateTime(),
                    Payment.PaymentStatus.valueOf(rs.getString("payment_status")),
                    appointmentDAO.getById(rs.getInt("appointment_id"))
                ));
            }
        }
        return payments;
    }
    
    public BigDecimal getTotalRevenue() throws SQLException {
        String query = "SELECT SUM(amount) FROM Payment WHERE payment_status = 'PAID'";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            if (rs.next()) {
                return rs.getBigDecimal(1);
            }
        }
        return BigDecimal.ZERO;
    }
    
    public List<Map<String, Object>> getMonthlyRevenue() throws SQLException {
        List<Map<String, Object>> revenue = new ArrayList<>();
        String query = "SELECT * FROM monthly_revenue";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                Map<String, Object> month = new HashMap<>();
                month.put("month", rs.getString("month"));
                month.put("payments_count", rs.getInt("payments_count"));
                month.put("total_amount", rs.getBigDecimal("total_amount"));
                month.put("total_paid", rs.getBigDecimal("total_paid"));
                month.put("total_pending", rs.getBigDecimal("total_pending"));
                month.put("total_failed", rs.getBigDecimal("total_failed"));
                month.put("total_refunded", rs.getBigDecimal("total_refunded"));
                revenue.add(month);
            }
        }
        return revenue;
    }
} 