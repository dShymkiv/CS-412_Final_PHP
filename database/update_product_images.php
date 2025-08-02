<?php
/**
 * Update Product Images
 * Add image URLs to existing products
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Update products with image URLs
    $products = [
        [
            'name' => 'Aspirin 500mg',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Ibuprofen 400mg',
            'image_url' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Blood Pressure Monitor',
            'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Vitamin D3 1000IU',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Insulin Syringes',
            'image_url' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Surgical Masks',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Thermometer',
            'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Omega-3 Fish Oil',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Bandages',
            'image_url' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop'
        ],
        [
            'name' => 'Hand Sanitizer',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop'
        ]
    ];
    
    $stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
    
    foreach ($products as $product) {
        $stmt->execute([$product['image_url'], $product['name']]);
        echo "Updated image for: " . $product['name'] . "\n";
    }
    
    echo "All product images updated successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 