<?php
/**
 * Update Product Images v2
 * Update all products with proper medical-related images
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Updated product images with better medical-related photos
    $products = [
        [
            'name' => 'Aspirin 500mg',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Bandages',
            'image_url' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Blood Pressure Monitor',
            'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Hand Sanitizer',
            'image_url' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Ibuprofen 400mg',
            'image_url' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Insulin Syringes',
            'image_url' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Omega-3 Fish Oil',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Surgical Masks',
            'image_url' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Thermometer',
            'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Vitamin D3 1000IU',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ]
    ];
    
    $stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
    $updated = 0;
    
    foreach ($products as $product) {
        $stmt->execute([$product['image_url'], $product['name']]);
        if ($stmt->rowCount() > 0) {
            echo "✅ Updated image for: " . $product['name'] . "\n";
            $updated++;
        } else {
            echo "⚠️  Product not found: " . $product['name'] . "\n";
        }
    }
    
    echo "\n🎉 Successfully updated {$updated} product images!\n";
    
    // Show updated products
    echo "\n📋 Products with updated images:\n";
    $stmt = $pdo->query("SELECT name, price, image_url FROM products ORDER BY name");
    while ($row = $stmt->fetch()) {
        echo "- {$row['name']}: \${$row['price']}\n";
        echo "  Image: {$row['image_url']}\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 