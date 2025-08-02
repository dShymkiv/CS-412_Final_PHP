<?php
/**
 * Add Bandages Product
 * Adds the Bandages product with proper image
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Check if Bandages product already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name = ?");
    $stmt->execute(['Bandages']);
    
    if ($stmt->fetchColumn() > 0) {
        echo "Bandages product already exists! Updating image...\n";
        
        // Update existing product with new image
        $stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
        $stmt->execute([
            'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop',
            'Bandages'
        ]);
        
        echo "✅ Bandages product image updated successfully!\n";
    } else {
        // Insert new Bandages product
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock_quantity, category, image_url, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            'Bandages',
            'Assorted adhesive bandages in various sizes for minor cuts and scrapes. Sterile and hypoallergenic.',
            7.99,
            150,
            'First Aid',
            'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop'
        ]);
        
        echo "✅ Bandages product added successfully!\n";
    }
    
    // Also add Thermometer if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name = ?");
    $stmt->execute(['Thermometer']);
    
    if ($stmt->fetchColumn() == 0) {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock_quantity, category, image_url, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            'Thermometer',
            'Digital oral thermometer with fast reading and easy-to-read display. Accurate temperature measurement.',
            29.99,
            75,
            'Medical Devices',
            'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop'
        ]);
        
        echo "✅ Thermometer product added successfully!\n";
    }
    
    // Show all products
    echo "\n📋 Current products in database:\n";
    $stmt = $pdo->query("SELECT name, price, category FROM products ORDER BY name");
    while ($row = $stmt->fetch()) {
        echo "- {$row['name']}: \${$row['price']} ({$row['category']})\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 