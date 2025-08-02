<?php
/**
 * Fix User Passwords
 * Update test user passwords to match the expected credentials
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    echo "🔧 Fixing user passwords...\n\n";
    
    // Update admin password
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE `User` SET password = ? WHERE email = ?");
    $stmt->execute([$adminPassword, 'admin@medicare.com']);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Admin password updated: admin@medicare.com / admin123\n";
    } else {
        echo "⚠️  Admin user not found or password already correct\n";
    }
    
    // Update customer password
    $customerPassword = password_hash('customer123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE `User` SET password = ? WHERE email = ?");
    $stmt->execute([$customerPassword, 'customer@example.com']);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Customer password updated: customer@example.com / customer123\n";
    } else {
        echo "⚠️  Customer user not found or password already correct\n";
    }
    
    // Update other test users with simple passwords
    $testUsers = [
        ['email' => 'doctor1@medicare.com', 'password' => 'doctor123'],
        ['email' => 'doctor2@medicare.com', 'password' => 'doctor123'],
        ['email' => 'pharmacist1@medicare.com', 'password' => 'pharmacist123'],
        ['email' => 'therapist1@medicare.com', 'password' => 'therapist123']
    ];
    
    foreach ($testUsers as $user) {
        $hashedPassword = password_hash($user['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE `User` SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $user['email']]);
        
        if ($stmt->rowCount() > 0) {
            echo "✅ Updated: {$user['email']} / {$user['password']}\n";
        }
    }
    
    echo "\n🧪 Testing updated passwords...\n";
    
    // Test admin login
    $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM `User` u JOIN Role r ON u.role_id = r.role_id WHERE u.email = ?");
    $stmt->execute(['admin@medicare.com']);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify('admin123', $admin['password'])) {
        echo "✅ Admin login test: PASSED\n";
    } else {
        echo "❌ Admin login test: FAILED\n";
    }
    
    // Test customer login
    $stmt->execute(['customer@example.com']);
    $customer = $stmt->fetch();
    
    if ($customer && password_verify('customer123', $customer['password'])) {
        echo "✅ Customer login test: PASSED\n";
    } else {
        echo "❌ Customer login test: FAILED\n";
    }
    
    echo "\n🎉 Password fix completed!\n";
    echo "🌐 You can now login at: http://localhost:8000/login.php\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 