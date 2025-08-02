<?php
/**
 * Fix Product Images
 * Update products with correct medical-related images
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Fix product images with correct medical images
    $products = [
        [
            'name' => 'Bandages',
            'image_url' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop',
            'description' => 'Assorted adhesive bandages in various sizes for minor cuts and scrapes. Sterile and hypoallergenic.'
        ],
        [
            'name' => 'Thermometer',
            'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop',
            'description' => 'Digital oral thermometer with fast reading and easy-to-read display. Accurate temperature measurement.'
        ],
        [
            'name' => 'Omega-3 Fish Oil',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop',
            'description' => '1000mg fish oil capsules for heart health and joint support.'
        ],
        [
            'name' => 'Surgical Masks',
            'image_url' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=400&h=300&fit=crop',
            'description' => '3-ply disposable surgical masks for protection against airborne particles.'
        ]
    ];
    
    $stmt = $pdo->prepare("UPDATE products SET image_url = ?, description = ? WHERE name = ?");
    $updated = 0;
    
    foreach ($products as $product) {
        $stmt->execute([$product['image_url'], $product['description'], $product['name']]);
        if ($stmt->rowCount() > 0) {
            echo "✅ Fixed image for: {$product['name']}\n";
            echo "   Image: {$product['image_url']}\n";
            $updated++;
        } else {
            echo "⚠️  Product not found: {$product['name']}\n";
        }
    }
    
    echo "\n🎉 Successfully fixed {$updated} product images!\n";
    
    // Show all products with their images
    echo "\n📋 All products with images:\n";
    $stmt = $pdo->query("SELECT name, price, image_url FROM products ORDER BY name");
    while ($row = $stmt->fetch()) {
        echo "- {$row['name']}: \${$row['price']}\n";
        echo "  Image: {$row['image_url']}\n";
    }
    
    echo "\n🌐 Check the results at: http://localhost:8000/products.php\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 