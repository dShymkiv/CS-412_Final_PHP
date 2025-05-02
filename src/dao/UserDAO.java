package dao;

import entity.User;
import entity.Role;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class UserDAO implements DAO<User> {
    private DatabaseConnection db;
    
    public UserDAO(DatabaseConnection db) {
        this.db = db;
    }
    
    @Override
    public User getById(int id) throws SQLException {
        String query = "SELECT u.*, r.role_name FROM User u " +
                      "JOIN Role r ON u.role_id = r.role_id " +
                      "WHERE u.user_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return new User(
                    rs.getInt("user_id"),
                    rs.getString("name"),
                    rs.getString("email"),
                    rs.getString("password"),
                    new Role(rs.getInt("role_id"), rs.getString("role_name"))
                );
            }
        }
        return null;
    }
    
    @Override
    public List<User> getAll() throws SQLException {
        List<User> users = new ArrayList<>();
        String query = "SELECT u.*, r.role_name FROM User u " +
                      "JOIN Role r ON u.role_id = r.role_id";
        try (Statement stmt = db.getConnection().createStatement();
             ResultSet rs = stmt.executeQuery(query)) {
            while (rs.next()) {
                users.add(new User(
                    rs.getInt("user_id"),
                    rs.getString("name"),
                    rs.getString("email"),
                    rs.getString("password"),
                    new Role(rs.getInt("role_id"), rs.getString("role_name"))
                ));
            }
        }
        return users;
    }
    
    @Override
    public void insert(User user) throws SQLException {
        String query = "INSERT INTO User (name, email, password, role_id) VALUES (?, ?, ?, ?)";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query, Statement.RETURN_GENERATED_KEYS)) {
            stmt.setString(1, user.getName());
            stmt.setString(2, user.getEmail());
            stmt.setString(3, user.getPassword());
            stmt.setInt(4, user.getRole().getRoleId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void update(User user) throws SQLException {
        String query = "UPDATE User SET name = ?, email = ?, password = ?, role_id = ? WHERE user_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setString(1, user.getName());
            stmt.setString(2, user.getEmail());
            stmt.setString(3, user.getPassword());
            stmt.setInt(4, user.getRole().getRoleId());
            stmt.setInt(5, user.getUserId());
            stmt.executeUpdate();
        }
    }
    
    @Override
    public void delete(int id) throws SQLException {
        String query = "DELETE FROM User WHERE user_id = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setInt(1, id);
            stmt.executeUpdate();
        }
    }
    
    public User findByEmail(String email) throws SQLException {
        String query = "SELECT u.*, r.role_name FROM User u " +
                      "JOIN Role r ON u.role_id = r.role_id " +
                      "WHERE u.email = ?";
        try (PreparedStatement stmt = db.getConnection().prepareStatement(query)) {
            stmt.setString(1, email);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return new User(
                    rs.getInt("user_id"),
                    rs.getString("name"),
                    rs.getString("email"),
                    rs.getString("password"),
                    new Role(rs.getInt("role_id"), rs.getString("role_name"))
                );
            }
        }
        return null;
    }
} 