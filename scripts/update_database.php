<?php
/**
 * Database Update Script
 * Updates existing database with new tables and features
 */

require_once '../config/database.php';

echo "<h1>MediCare Database Update</h1>\n";
echo "<p>Updating database with new tables and features...</p>\n";

try {
    $pdo = getDBConnection();
    
    // Read and execute the main SQL script
    echo "<h2>Creating main tables...</h2>\n";
    $mainSql = file_get_contents('create_tables.sql');
    
    // Split SQL into individual statements
    $statements = explode(';', $mainSql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement) && !preg_match('/^(--|\/\*)/', $statement)) {
            try {
                $pdo->exec($statement);
                echo "<span style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</span><br>\n";
            } catch (PDOException $e) {
                // Skip if table already exists
                if (strpos($e->getMessage(), 'already exists') !== false) {
                    echo "<span style='color: orange;'>⚠ Skipped (already exists): " . substr($statement, 0, 50) . "...</span><br>\n";
                } else {
                    echo "<span style='color: red;'>✗ Error: " . $e->getMessage() . "</span><br>\n";
                }
            }
        }
    }
    
    // Read and execute the additional tables SQL script
    echo "<h2>Creating additional tables...</h2>\n";
    $additionalSql = file_get_contents('additional_tables.sql');
    
    // Split SQL into individual statements
    $statements = explode(';', $additionalSql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement) && !preg_match('/^(--|\/\*)/', $statement)) {
            try {
                $pdo->exec($statement);
                echo "<span style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</span><br>\n";
            } catch (PDOException $e) {
                // Skip if table already exists
                if (strpos($e->getMessage(), 'already exists') !== false) {
                    echo "<span style='color: orange;'>⚠ Skipped (already exists): " . substr($statement, 0, 50) . "...</span><br>\n";
                } else {
                    echo "<span style='color: red;'>✗ Error: " . $e->getMessage() . "</span><br>\n";
                }
            }
        }
    }
    
    // Verify tables were created
    echo "<h2>Verifying database structure...</h2>\n";
    $tables = [
        'users', 'patients', 'products', 'orders', 'order_items', 
        'shopping_cart', 'appointments', 'payments', 'treatment_records',
        'product_reviews', 'wishlist', 'notifications', 'audit_log',
        'shipping_methods', 'discount_coupons', 'prescription_requests',
        'insurance_providers', 'patient_insurance', 'medical_certificates'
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
    
    // Check views
    echo "<h2>Verifying views...</h2>\n";
    $views = [
        'active_appointments', 'payment_statistics', 'therapist_schedule',
        'patient_treatment_history', 'product_reviews_summary',
        'patient_insurance_summary', 'prescription_requests_summary'
    ];
    
    foreach ($views as $view) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '$view'");
            if ($stmt->rowCount() > 0) {
                echo "<span style='color: green;'>✓ View '$view' exists</span><br>\n";
            } else {
                echo "<span style='color: red;'>✗ View '$view' missing</span><br>\n";
            }
        } catch (PDOException $e) {
            echo "<span style='color: red;'>✗ Error checking view '$view': " . $e->getMessage() . "</span><br>\n";
        }
    }
    
    // Check sample data
    echo "<h2>Checking sample data...</h2>\n";
    $checks = [
        'users' => 'SELECT COUNT(*) FROM users',
        'products' => 'SELECT COUNT(*) FROM products',
        'patients' => 'SELECT COUNT(*) FROM patients',
        'appointments' => 'SELECT COUNT(*) FROM appointments',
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
    
    echo "<h2>Database update completed!</h2>\n";
    echo "<p><strong>Next steps:</strong></p>\n";
    echo "<ul>\n";
    echo "<li>Test the application functionality</li>\n";
    echo "<li>Verify all features are working correctly</li>\n";
    echo "<li>Check user roles and permissions</li>\n";
    echo "<li>Test e-commerce and medical features</li>\n";
    echo "</ul>\n";
    
    echo "<p><a href='../public/index.php'>Go to Homepage</a></p>\n";
    
} catch (PDOException $e) {
    echo "<h2>Database Error</h2>\n";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>\n";
    echo "<p>Please check your database configuration in config/database.php</p>\n";
}
?> 