<?php
/**
 * Update Medical Images
 * Update products with more specific medical-related images
 */

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getDBConnection();
    
    // Update with more specific medical images
    $products = [
        [
            'name' => 'Bandages',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop',
            'description' => 'Assorted adhesive bandages in various sizes for minor cuts and scrapes. Sterile and hypoallergenic.'
        ],
        [
            'name' => 'Thermometer',
            'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop',
            'description' => 'Digital oral thermometer with fast reading and easy-to-read display. Accurate temperature measurement.'
        ],
        [
            'name' => 'Aspirin 500mg',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop',
            'description' => 'Pain relief and fever reduction medication.'
        ],
        [
            'name' => 'Ibuprofen 400mg',
            'image_url' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop',
            'description' => 'Anti-inflammatory pain relief medication.'
        ],
        [
            'name' => 'Blood Pressure Monitor',
            'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=300&fit=crop',
            'description' => 'Digital automatic BP monitor for home use.'
        ],
        [
            'name' => 'Hand Sanitizer',
            'image_url' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=400&h=300&fit=crop',
            'description' => 'Alcohol-based hand sanitizer for hygiene.'
        ],
        [
            'name' => 'Insulin Syringes',
            'image_url' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop',
            'description' => 'Disposable insulin syringes for diabetes management.'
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
        ],
        [
            'name' => 'Vitamin D3 1000IU',
            'image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400&h=300&fit=crop',
            'description' => 'Daily vitamin D supplement for bone health.'
        ]
    ];
    
    $stmt = $pdo->prepare("UPDATE products SET image_url = ?, description = ? WHERE name = ?");
    $updated = 0;
    
    foreach ($products as $product) {
        $stmt->execute([$product['image_url'], $product['description'], $product['name']]);
        if ($stmt->rowCount() > 0) {
            echo "✅ Updated: {$product['name']}\n";
            $updated++;
        } else {
            echo "⚠️  Not found: {$product['name']}\n";
        }
    }
    
    echo "\n🎉 Successfully updated {$updated} products!\n";
    
    // Show specific products
    echo "\n🔍 Key products check:\n";
    $stmt = $pdo->prepare("SELECT name, price, image_url FROM products WHERE name IN ('Bandages', 'Thermometer') ORDER BY name");
    $stmt->execute();
    while ($row = $stmt->fetch()) {
        echo "- {$row['name']}: \${$row['price']}\n";
        echo "  Image: {$row['image_url']}\n";
    }
    
    echo "\n🌐 View at: http://localhost:8000/products.php\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?> 