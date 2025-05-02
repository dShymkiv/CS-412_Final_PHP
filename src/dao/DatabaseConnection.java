package dao;

import java.sql.*;

public class DatabaseConnection {
    private Connection connection;
    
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