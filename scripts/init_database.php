<?php
require_once 'config/database.php';

echo "<h2>Initializing MediCare Database...</h2>";

try {
    $pdo = getDBConnection();
    
    // Initialize database tables
    initializeDatabase();
    
    // Add sample users for testing
    $sampleUsers = [
        ['customer', 'customer123', 'John Customer', 'customer@example.com', 'CUSTOMER'],
        ['doctor1', 'doctor123', 'Dr. Sarah Johnson', 'sarah.johnson@medicare.com', 'DOCTOR'],
        ['doctor2', 'doctor123', 'Dr. Michael Chen', 'michael.chen@medicare.com', 'DOCTOR'],
        ['pharmacist1', 'pharmacist123', 'Lisa Pharmacist', 'lisa.pharmacist@medicare.com', 'PHARMACIST'],
        ['pharmacist2', 'pharmacist123', 'Tom Pharmacist', 'tom.pharmacist@medicare.com', 'PHARMACIST']
    ];
    
    foreach ($sampleUsers as $user) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$user[0]]);
        if ($stmt->fetchColumn() == 0) {
            $hashedPassword = password_hash($user[1], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, name, email, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user[0], $hashedPassword, $user[2], $user[3], $user[4]]);
            echo "✓ Added user: {$user[0]}<br>";
        }
    }
    
    // Add more sample products
    $additionalProducts = [
        ['Ibuprofen 400mg', 'Anti-inflammatory pain relief medication', 12.99, 150, 'MEDICATION', false],
        ['Vitamin C 1000mg', 'Immune system booster', 18.50, 80, 'VITAMINS', false],
        ['Digital Thermometer', 'Accurate body temperature measurement', 25.99, 45, 'EQUIPMENT', false],
        ['First Aid Kit', 'Comprehensive emergency medical kit', 35.75, 30, 'MEDICAL_SUPPLIES', false],
        ['Blood Glucose Monitor', 'Diabetes management device', 65.00, 25, 'EQUIPMENT', false],
        ['Omega-3 Fish Oil', 'Heart health supplement', 22.99, 60, 'VITAMINS', false],
        ['Antibacterial Wipes', 'Disinfecting wipes pack', 8.99, 200, 'MEDICAL_SUPPLIES', false],
        ['Prescription Glasses', 'Reading glasses with case', 45.00, 40, 'EQUIPMENT', false],
        ['Pain Relief Cream', 'Topical pain relief medication', 15.50, 75, 'MEDICATION', false],
        ['Multivitamin Daily', 'Complete daily vitamin supplement', 28.99, 90, 'VITAMINS', false]
    ];
    
    foreach ($additionalProducts as $product) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name = ?");
        $stmt->execute([$product[0]]);
        if ($stmt->fetchColumn() == 0) {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock_quantity, category, requires_prescription) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute($product);
            echo "✓ Added product: {$product[0]}<br>";
        }
    }
    
    echo "<br><h3>Database initialization completed successfully!</h3>";
    echo "<h4>Demo Accounts:</h4>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin / admin123</li>";
    echo "<li><strong>Customer:</strong> customer / customer123</li>";
    echo "<li><strong>Doctor 1:</strong> doctor1 / doctor123</li>";
    echo "<li><strong>Doctor 2:</strong> doctor2 / doctor123</li>";
    echo "<li><strong>Pharmacist 1:</strong> pharmacist1 / pharmacist123</li>";
    echo "<li><strong>Pharmacist 2:</strong> pharmacist2 / pharmacist123</li>";
    echo "</ul>";
    
    echo "<p><a href='index.php' class='btn btn-primary'>Go to Homepage</a></p>";
    
} catch (Exception $e) {
    echo "<h3>Error initializing database:</h3>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Initialization - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .btn { margin: 5px; }
    </style>
</head>
<body>
    <!-- Content will be displayed above -->
</body>
</html> 