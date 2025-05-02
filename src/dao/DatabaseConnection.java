package dao;

import java.sql.*;

public class DatabaseConnection {
    private Connection connection;
    
    private static final String URL = "jdbc:mysql://localhost:3306/your_db?";
    private static final String USER = "your_username";
    private static final String PASSWORD = "your_password";
    
    public DatabaseConnection() {
        try {
            connection = DriverManager.getConnection(URL + "user=" + USER + "&password=" + PASSWORD);
        } catch (SQLException e) {
            e.printStackTrace();
        }
    }
    
    public Connection getConnection() {
        return connection;
    }
    
    public void close() throws SQLException {
        if (connection != null && !connection.isClosed()) {
            connection.close();
        }
    }
} 