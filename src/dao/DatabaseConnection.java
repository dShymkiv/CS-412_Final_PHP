package dao;

import java.sql.*;

public class DatabaseConnection {
    private Connection connection;
    
    private static final String URL = "jdbc:mysql://cs.neiu.edu:3306/dshymkiv?serverTimezone=UTC&";
     private static final String USER = "dshymkiv";
     private static final String PASSWORD = "731324dsh@@X";
    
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