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

if (!$itemId) {
    echo json_encode(['success' => false, 'message' => 'Missing item ID']);
    exit;
}

try {
    $pdo = getDBConnection();
    
    // Delete the cart item (only if it belongs to the user)
    $stmt = $pdo->prepare("DELETE FROM shopping_cart WHERE cart_id = ? AND user_id = ?");
    $result = $stmt->execute([$itemId, $_SESSION['user_id']]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?> 