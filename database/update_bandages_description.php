<?php
/**
 * Update Bandages Description
 * Update Bandages product description to match the screenshot
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Update Bandages description to match the screenshot
    $stmt = $pdo->prepare("UPDATE products SET description = ? WHERE name = ?");
    $stmt->execute([
        'Assorted adhesive bandages in various sizes for minor cuts and scrapes. Sterile and hypoallergenic.',
        'Bandages'
    ]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Bandages description updated successfully!\n";
    } else {
        echo "⚠️  Bandages product not found or description already updated.\n";
    }
    
    // Also update Thermometer description
    $stmt = $pdo->prepare("UPDATE products SET description = ? WHERE name = ?");
    $stmt->execute([
        'Digital oral thermometer with fast reading and easy-to-read display. Accurate temperature measurement.',
        'Thermometer'
    ]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Thermometer description updated successfully!\n";
    }
    
    // Show updated product info
    $stmt = $pdo->prepare("SELECT name, price, description, image_url FROM products WHERE name IN ('Bandages', 'Thermometer') ORDER BY name");
    $stmt->execute();
    
    echo "\n📦 Updated Product Details:\n";
    while ($product = $stmt->fetch()) {
        echo "\n🔹 {$product['name']}:\n";
        echo "   Price: \${$product['price']}\n";
        echo "   Description: {$product['description']}\n";
        echo "   Image: {$product['image_url']}\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 