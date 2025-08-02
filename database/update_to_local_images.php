<?php
/**
 * Update to Local Images
 * Update products to use local images instead of external URLs
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Update products to use local images
    $products = [
        [
            'name' => 'Bandages',
            'image_url' => 'images/bandages.jpeg'
        ],
        [
            'name' => 'Thermometer',
            'image_url' => 'images/Thermometer.jpeg'
        ],
        [
            'name' => 'Omega-3 Fish Oil',
            'image_url' => 'images/Omega-3.jpeg'
        ],
        [
            'name' => 'Surgical Masks',
            'image_url' => 'images/Surgical_Mask.jpeg'
        ]
    ];
    
    $stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
    $updated = 0;
    
    foreach ($products as $product) {
        $stmt->execute([$product['image_url'], $product['name']]);
        if ($stmt->rowCount() > 0) {
            echo "✅ Updated to local image: {$product['name']} -> {$product['image_url']}\n";
            $updated++;
        } else {
            echo "⚠️  Product not found: {$product['name']}\n";
        }
    }
    
    echo "\n🎉 Successfully updated {$updated} products to use local images!\n";
    
    // Show updated products
    echo "\n📋 Products with local images:\n";
    $stmt = $pdo->query("SELECT name, price, image_url FROM products WHERE image_url LIKE 'images/%' ORDER BY name");
    while ($row = $stmt->fetch()) {
        echo "- {$row['name']}: \${$row['price']} -> {$row['image_url']}\n";
    }
    
    echo "\n📁 Local images should be placed in: public/images/\n";
    echo "   - bandages.jpeg\n";
    echo "   - Thermometer.jpeg\n";
    echo "   - Omega-3.jpeg\n";
    echo "   - Surgical_Mask.jpeg\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 