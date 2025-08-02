<?php
/**
 * Reset Database Migrations
 * Clears all tables and migration history for fresh start
 */

// Database configuration for local MySQL
$host = '127.0.0.1';
$port = '3307';
$username = 'root';
$password = 'root';
$database = 'medicare_db';

echo "<h1>MediCare Database Reset</h1>\n";
echo "<p>Connecting to MySQL at $host:$port...</p>\n";

try {
    // Create database connection
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<span style='color: green;'>✓ Connected to MySQL successfully</span><br>\n";
    
    // Select the database
    $pdo->exec("USE `$database`");
    echo "<span style='color: green;'>✓ Using database '$database'</span><br>\n";
    
    // Drop all tables in correct order (respecting foreign keys)
    echo "<h2>Dropping all tables...</h2>\n";
    
    $tablesToDrop = [
        'update_order_total_delete',
        'update_order_total_update', 
        'update_order_total_insert',
        'order_items',
        'shopping_cart',
        'orders',
        'products',
        'TreatmentRecord',
        'TimeEntry',
        'Payment',
        'Appointment',
        'Patient',
        'User',
        'Role',
        'migrations'
    ];
    
    foreach ($tablesToDrop as $table) {
        try {
            // Check if it's a trigger
            if (strpos($table, 'update_order_total') === 0) {
                $pdo->exec("DROP TRIGGER IF EXISTS `$table`");
                echo "<span style='color: green;'>✓ Dropped trigger '$table'</span><br>\n";
            } else {
                $pdo->exec("DROP TABLE IF EXISTS `$table`");
                echo "<span style='color: green;'>✓ Dropped table '$table'</span><br>\n";
            }
        } catch (PDOException $e) {
            echo "<span style='color: orange;'>⚠ Could not drop '$table': " . $e->getMessage() . "</span><br>\n";
        }
    }
    
    echo "<h2>Database reset completed!</h2>\n";
    echo "<p>All tables and triggers have been removed.</p>\n";
    echo "<p><a href='run_migrations.php'>Run Migrations Again</a></p>\n";
    
} catch (PDOException $e) {
    echo "<h2>Database Connection Error</h2>\n";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>\n";
}
?> 