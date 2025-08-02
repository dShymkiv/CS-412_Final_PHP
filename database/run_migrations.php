<?php
/**
 * Database Migration Runner
 * Connects to local MySQL and runs all migrations
 */

// Database configuration for local MySQL
$host = '127.0.0.1';
$port = '3307';
$username = 'root';
$password = 'root';
$database = 'medicare_db';

echo "<h1>MediCare Database Migration Runner</h1>\n";
echo "<p>Connecting to MySQL at $host:$port...</p>\n";

try {
    // Create database connection
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<span style='color: green;'>✓ Connected to MySQL successfully</span><br>\n";
    
    // Create database if it doesn't exist
    echo "<h2>Creating database...</h2>\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<span style='color: green;'>✓ Database '$database' created/verified</span><br>\n";
    
    // Select the database
    $pdo->exec("USE `$database`");
    echo "<span style='color: green;'>✓ Using database '$database'</span><br>\n";
    
    // Get all migration files
    $migrationsDir = __DIR__ . '/migrations/';
    $migrationFiles = glob($migrationsDir . '*.sql');
    sort($migrationFiles); // Ensure migrations run in order
    
    echo "<h2>Found " . count($migrationFiles) . " migration files</h2>\n";
    
    // Create migrations table to track executed migrations
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS migrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            migration_name VARCHAR(255) NOT NULL UNIQUE,
            executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Run each migration
    foreach ($migrationFiles as $migrationFile) {
        $migrationName = basename($migrationFile);
        
        // Check if migration already executed
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM migrations WHERE migration_name = ?");
        $stmt->execute([$migrationName]);
        $alreadyExecuted = $stmt->fetchColumn() > 0;
        
        if ($alreadyExecuted) {
            echo "<span style='color: orange;'>⚠ Migration '$migrationName' already executed, skipping...</span><br>\n";
            continue;
        }
        
        echo "<h3>Running migration: $migrationName</h3>\n";
        
        // Read migration file
        $sql = file_get_contents($migrationFile);
        
        // Execute the entire SQL file as one statement
        $success = true;
        $executedStatements = 0;
        try {
            $pdo->exec($sql);
            $executedStatements = 1;
            echo "<span style='color: green;'>✓ Executed migration successfully</span><br>\n";
        } catch (PDOException $e) {
            echo "<span style='color: red;'>✗ Error: " . $e->getMessage() . "</span><br>\n";
            $success = false;
        }
        
        if ($success) {
            // Record migration as executed
            $stmt = $pdo->prepare("INSERT INTO migrations (migration_name) VALUES (?)");
            $stmt->execute([$migrationName]);
            
            echo "<span style='color: green;'>✓ Migration '$migrationName' completed successfully ($executedStatements statements)</span><br>\n";
        } else {
            echo "<span style='color: red;'>✗ Migration '$migrationName' failed</span><br>\n";
            break;
        }
    }
    
    // Verify tables were created
    echo "<h2>Verifying database structure...</h2>\n";
    $tables = [
        'Role', 'User', 'Patient', 'Appointment', 'Payment', 'TimeEntry', 'TreatmentRecord',
        'products', 'orders', 'order_items', 'shopping_cart', 'migrations'
    ];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "<span style='color: green;'>✓ Table '$table' exists</span><br>\n";
            } else {
                echo "<span style='color: red;'>✗ Table '$table' missing</span><br>\n";
            }
        } catch (PDOException $e) {
            echo "<span style='color: red;'>✗ Error checking table '$table': " . $e->getMessage() . "</span><br>\n";
        }
    }
    
    // Check sample data
    echo "<h2>Checking sample data...</h2>\n";
    $checks = [
        'Role' => 'SELECT COUNT(*) FROM Role',
        'User' => 'SELECT COUNT(*) FROM `User`',
        'Patient' => 'SELECT COUNT(*) FROM Patient',
        'Appointment' => 'SELECT COUNT(*) FROM Appointment',
        'Payment' => 'SELECT COUNT(*) FROM Payment',
        'products' => 'SELECT COUNT(*) FROM products',
        'orders' => 'SELECT COUNT(*) FROM orders'
    ];
    
    foreach ($checks as $table => $query) {
        try {
            $stmt = $pdo->query($query);
            $count = $stmt->fetchColumn();
            echo "<span style='color: green;'>✓ Table '$table' has $count records</span><br>\n";
        } catch (PDOException $e) {
            echo "<span style='color: red;'>✗ Error checking '$table': " . $e->getMessage() . "</span><br>\n";
        }
    }
    
    // Show executed migrations
    echo "<h2>Migration History</h2>\n";
    $stmt = $pdo->query("SELECT migration_name, executed_at FROM migrations ORDER BY executed_at");
    $migrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($migrations)) {
        echo "<p>No migrations have been executed yet.</p>\n";
    } else {
        echo "<ul>\n";
        foreach ($migrations as $migration) {
            echo "<li><strong>{$migration['migration_name']}</strong> - {$migration['executed_at']}</li>\n";
        }
        echo "</ul>\n";
    }
    
    echo "<h2>Database migration completed successfully!</h2>\n";
    echo "<p><strong>Connection Details:</strong></p>\n";
    echo "<ul>\n";
    echo "<li><strong>Host:</strong> $host</li>\n";
    echo "<li><strong>Port:</strong> $port</li>\n";
    echo "<li><strong>Database:</strong> $database</li>\n";
    echo "<li><strong>Username:</strong> $username</li>\n";
    echo "</ul>\n";
    
    echo "<p><strong>Next steps:</strong></p>\n";
    echo "<ul>\n";
    echo "<li>Update config/database.php with these connection details</li>\n";
    echo "<li>Test the application functionality</li>\n";
    echo "<li>Verify all features are working correctly</li>\n";
    echo "<li>Check user roles and permissions</li>\n";
    echo "</ul>\n";
    
    echo "<p><a href='../public/index.php'>Go to Homepage</a></p>\n";
    
} catch (PDOException $e) {
    echo "<h2>Database Connection Error</h2>\n";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>\n";
    echo "<p>Please check:</p>\n";
    echo "<ul>\n";
    echo "<li>MySQL server is running on port $port</li>\n";
    echo "<li>Username and password are correct</li>\n";
    echo "<li>MySQL server is accessible from this machine</li>\n";
    echo "</ul>\n";
    
    echo "<p><strong>Connection Details:</strong></p>\n";
    echo "<ul>\n";
    echo "<li><strong>Host:</strong> $host</li>\n";
    echo "<li><strong>Port:</strong> $port</li>\n";
    echo "<li><strong>Username:</strong> $username</li>\n";
    echo "<li><strong>Password:</strong> $password</li>\n";
    echo "</ul>\n";
}
?> 