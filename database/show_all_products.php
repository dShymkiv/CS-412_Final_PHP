<?php
/**
 * Show All Products
 * Display all products with their details
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    echo "🏥 MediCare Products Database\n";
    echo "=============================\n\n";
    
    $stmt = $pdo->query("SELECT name, price, description, category, stock_quantity, image_url FROM products ORDER BY name");
    
    $totalProducts = 0;
    $totalValue = 0;
    
    while ($product = $stmt->fetch()) {
        $totalProducts++;
        $totalValue += $product['price'] * $product['stock_quantity'];
        
        echo "🔹 {$product['name']}\n";
        echo "   💰 Price: \${$product['price']}\n";
        echo "   📦 Stock: {$product['stock_quantity']} units\n";
        echo "   📂 Category: {$product['category']}\n";
        echo "   📝 Description: {$product['description']}\n";
        echo "   🖼️  Image: {$product['image_url']}\n";
        echo "   ──────────────────────────────────────────────\n";
    }
    
    echo "\n📊 Summary:\n";
    echo "   Total Products: {$totalProducts}\n";
    echo "   Total Inventory Value: \$" . number_format($totalValue, 2) . "\n";
    
    echo "\n🌐 Access your products at:\n";
    echo "   http://localhost:8000/products.php\n";
    echo "   http://localhost:8000/test_login.php\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 