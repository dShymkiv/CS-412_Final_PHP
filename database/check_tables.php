<?php
/**
 * Check Database Tables
 * Simple script to verify what tables exist
 */

// Database configuration for local MySQL
$host = '127.0.0.1';
$port = '3307';
$username = 'root';
$password = 'root';
$database = 'medicare_db';

echo "<h1>MediCare Database Tables Check</h1>\n";

try {
    // Create database connection
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<span style='color: green;'>✓ Connected to database successfully</span><br>\n";
    
    // Show all tables
    echo "<h2>All Tables in Database:</h2>\n";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "<p>No tables found in database.</p>\n";
    } else {
        echo "<ul>\n";
        foreach ($tables as $table) {
            echo "<li><strong>$table</strong></li>\n";
        }
        echo "</ul>\n";
    }
    
    // Check migrations table
    echo "<h2>Migration History:</h2>\n";
    try {
        $stmt = $pdo->query("SELECT migration_name, executed_at FROM migrations ORDER BY executed_at");
        $migrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($migrations)) {
            echo "<p>No migrations found.</p>\n";
        } else {
            echo "<ul>\n";
            foreach ($migrations as $migration) {
                echo "<li><strong>{$migration['migration_name']}</strong> - {$migration['executed_at']}</li>\n";
            }
            echo "</ul>\n";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Error checking migrations: " . $e->getMessage() . "</p>\n";
    }
    
    // Try to create a simple test table
    echo "<h2>Testing Table Creation:</h2>\n";
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS test_table (id INT PRIMARY KEY)");
        echo "<span style='color: green;'>✓ Test table created successfully</span><br>\n";
        
        $pdo->exec("DROP TABLE test_table");
        echo "<span style='color: green;'>✓ Test table dropped successfully</span><br>\n";
    } catch (PDOException $e) {
        echo "<span style='color: red;'>✗ Error creating test table: " . $e->getMessage() . "</span><br>\n";
    }
    
} catch (PDOException $e) {
    echo "<h2>Database Connection Error</h2>\n";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>\n";
}
?> 