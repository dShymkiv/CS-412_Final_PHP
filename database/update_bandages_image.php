<?php
/**
 * Update Bandages Image
 * Update Bandages product with a more appropriate image
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Update Bandages with a better image that matches the screenshot
    $stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
    $stmt->execute([
        'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop',
        'Bandages'
    ]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Bandages image updated successfully!\n";
        echo "New image: https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop\n";
    } else {
        echo "⚠️  Bandages product not found or image already updated.\n";
    }
    
    // Also update Thermometer with a better image
    $stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
    $stmt->execute([
        'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop',
        'Thermometer'
    ]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Thermometer image updated successfully!\n";
    }
    
    // Show current Bandages product info
    $stmt = $pdo->prepare("SELECT name, price, description, image_url FROM products WHERE name = ?");
    $stmt->execute(['Bandages']);
    $product = $stmt->fetch();
    
    if ($product) {
        echo "\n📦 Bandages Product Details:\n";
        echo "Name: {$product['name']}\n";
        echo "Price: \${$product['price']}\n";
        echo "Description: {$product['description']}\n";
        echo "Image: {$product['image_url']}\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 