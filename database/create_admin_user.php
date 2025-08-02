<?php
/**
 * Create Admin User
 * Creates a mock admin user with simple credentials
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `User` WHERE email = ?");
    $stmt->execute(['admin@medicare.com']);
    
    if ($stmt->fetchColumn() > 0) {
        echo "Admin user already exists!\n";
        echo "Email: admin@medicare.com\n";
        echo "Password: admin123\n";
    } else {
        // Get admin role ID
        $stmt = $pdo->prepare("SELECT role_id FROM Role WHERE role_name = 'ADMIN'");
        $stmt->execute();
        $roleResult = $stmt->fetch();
        
        if (!$roleResult) {
            echo "Error: ADMIN role not found in database!\n";
            exit(1);
        }
        
        // Create admin user
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO `User` (name, email, password, role_id, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['Administrator', 'admin@medicare.com', $hashedPassword, $roleResult['role_id'], '+1234567890']);
        
        echo "✅ Admin user created successfully!\n";
        echo "📧 Email: admin@medicare.com\n";
        echo "🔑 Password: admin123\n";
        echo "👤 Role: Administrator\n";
        echo "\nYou can now login at: http://localhost:8000/login.php\n";
    }
    
    // Also create a test customer if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `User` WHERE email = ?");
    $stmt->execute(['customer@example.com']);
    
    if ($stmt->fetchColumn() == 0) {
        // Get customer role ID
        $stmt = $pdo->prepare("SELECT role_id FROM Role WHERE role_name = 'CUSTOMER'");
        $stmt->execute();
        $roleResult = $stmt->fetch();
        
        if ($roleResult) {
            $hashedPassword = password_hash('customer123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO `User` (name, email, password, role_id, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(['Test Customer', 'customer@example.com', $hashedPassword, $roleResult['role_id'], '+1234567891']);
            
            echo "\n✅ Test customer created successfully!\n";
            echo "📧 Email: customer@example.com\n";
            echo "🔑 Password: customer123\n";
        }
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 