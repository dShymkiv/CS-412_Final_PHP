<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$itemId = $_POST['item_id'] ?? null;
$quantity = $_POST['quantity'] ?? null;

if (!$itemId || !$quantity) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Quantity must be greater than 0']);
    exit;
}

try {
    $pdo = getDBConnection();
    
    // Verify the cart item belongs to the user
    $stmt = $pdo->prepare("SELECT sc.*, p.stock_quantity FROM shopping_cart sc 
                          JOIN products p ON sc.product_id = p.product_id 
                          WHERE sc.cart_id = ? AND sc.user_id = ?");
    $stmt->execute([$itemId, $_SESSION['user_id']]);
    $cartItem = $stmt->fetch();
    
    if (!$cartItem) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    // Check if requested quantity is available
    if ($quantity > $cartItem['stock_quantity']) {
        echo json_encode(['success' => false, 'message' => 'Requested quantity exceeds available stock']);
        exit;
    }
    
    // Update the cart item
    $stmt = $pdo->prepare("UPDATE shopping_cart SET quantity = ? WHERE cart_id = ? AND user_id = ?");
    $stmt->execute([$quantity, $itemId, $_SESSION['user_id']]);
    
    echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?> 