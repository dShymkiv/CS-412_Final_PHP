<?php
/**
 * Check Users
 * Verify that test users exist and can login
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    echo "🔍 Checking users in database...\n\n";
    
    // Check all users
    $stmt = $pdo->query("SELECT u.user_id, u.name, u.email, u.password, r.role_name FROM `User` u JOIN Role r ON u.role_id = r.role_id ORDER BY u.name");
    
    $users = [];
    while ($user = $stmt->fetch()) {
        $users[] = $user;
        echo "👤 User: {$user['name']}\n";
        echo "   Email: {$user['email']}\n";
        echo "   Role: {$user['role_name']}\n";
        echo "   Password Hash: " . substr($user['password'], 0, 20) . "...\n";
        echo "   ──────────────────────────────────────────────\n";
    }
    
    echo "\n📊 Total users: " . count($users) . "\n";
    
    // Test login for admin
    echo "\n🧪 Testing admin login...\n";
    $adminEmail = 'admin@medicare.com';
    $adminPassword = 'admin123';
    
    $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM `User` u JOIN Role r ON u.role_id = r.role_id WHERE u.email = ?");
    $stmt->execute([$adminEmail]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "✅ Admin user found: {$admin['name']}\n";
        echo "   Role: {$admin['role_name']}\n";
        
        if (password_verify($adminPassword, $admin['password'])) {
            echo "✅ Password verification successful!\n";
        } else {
            echo "❌ Password verification failed!\n";
            echo "   Expected: admin123\n";
            echo "   Hash: " . substr($admin['password'], 0, 20) . "...\n";
        }
    } else {
        echo "❌ Admin user not found!\n";
    }
    
    // Test login for customer
    echo "\n🧪 Testing customer login...\n";
    $customerEmail = 'customer@example.com';
    $customerPassword = 'customer123';
    
    $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM `User` u JOIN Role r ON u.role_id = r.role_id WHERE u.email = ?");
    $stmt->execute([$customerEmail]);
    $customer = $stmt->fetch();
    
    if ($customer) {
        echo "✅ Customer user found: {$customer['name']}\n";
        echo "   Role: {$customer['role_name']}\n";
        
        if (password_verify($customerPassword, $customer['password'])) {
            echo "✅ Password verification successful!\n";
        } else {
            echo "❌ Password verification failed!\n";
            echo "   Expected: customer123\n";
            echo "   Hash: " . substr($customer['password'], 0, 20) . "...\n";
        }
    } else {
        echo "❌ Customer user not found!\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 