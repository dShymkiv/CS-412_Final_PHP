<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pdo = getDBConnection();
$userId = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_quantity':
                $cartId = intval($_POST['cart_id']);
                $quantity = intval($_POST['quantity']);
                
                if ($quantity > 0) {
                    $stmt = $pdo->prepare("UPDATE shopping_cart SET quantity = ? WHERE cart_id = ? AND user_id = ?");
                    $stmt->execute([$quantity, $cartId, $userId]);
                } else {
                    $stmt = $pdo->prepare("DELETE FROM shopping_cart WHERE cart_id = ? AND user_id = ?");
                    $stmt->execute([$cartId, $userId]);
                }
                $message = 'Cart updated successfully!';
                break;
                
            case 'remove_item':
                $cartId = intval($_POST['cart_id']);
                $stmt = $pdo->prepare("DELETE FROM shopping_cart WHERE cart_id = ? AND user_id = ?");
                $stmt->execute([$cartId, $userId]);
                $message = 'Item removed from cart!';
                break;
                
            case 'checkout':
                // Get cart items
                $stmt = $pdo->prepare("
                    SELECT sc.*, p.name, p.price, p.stock_quantity, p.requires_prescription
                    FROM shopping_cart sc
                    JOIN products p ON sc.product_id = p.product_id
                    WHERE sc.user_id = ?
                ");
                $stmt->execute([$userId]);
                $cartItems = $stmt->fetchAll();
                
                if (empty($cartItems)) {
                    $error = 'Your cart is empty.';
                } else {
                    // Check stock availability
                    $insufficientStock = [];
                    foreach ($cartItems as $item) {
                        if ($item['quantity'] > $item['stock_quantity']) {
                            $insufficientStock[] = $item['name'];
                        }
                    }
                    
                    if (!empty($insufficientStock)) {
                        $error = 'Insufficient stock for: ' . implode(', ', $insufficientStock);
                    } else {
                        // Calculate total
                        $total = 0;
                        foreach ($cartItems as $item) {
                            $total += $item['price'] * $item['quantity'];
                        }
                        
                        // Create order
                        try {
                            $pdo->beginTransaction();
                            
                            // Insert order
                            $stmt = $pdo->prepare("INSERT INTO orders (customer_id, total_amount, shipping_address, order_status) VALUES (?, ?, ?, 'PENDING')");
                            $stmt->execute([$userId, $total, $_POST['shipping_address']]);
                            $orderId = $pdo->lastInsertId();
                            
                            // Insert order items and update stock
                            foreach ($cartItems as $item) {
                                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
                                $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
                                
                                // Update stock
                                $newStock = $item['stock_quantity'] - $item['quantity'];
                                $stmt = $pdo->prepare("UPDATE products SET stock_quantity = ? WHERE product_id = ?");
                                $stmt->execute([$newStock, $item['product_id']]);
                            }
                            
                            // Clear cart
                            $stmt = $pdo->prepare("DELETE FROM shopping_cart WHERE user_id = ?");
                            $stmt->execute([$userId]);
                            
                            $pdo->commit();
                            $message = 'Order placed successfully! Order #' . $orderId;
                            
                            // Redirect to order confirmation
                            header('Location: customer/orders.php?order_id=' . $orderId);
                            exit();
                            
                        } catch (Exception $e) {
                            $pdo->rollBack();
                            $error = 'Error placing order: ' . $e->getMessage();
                        }
                    }
                }
                break;
        }
    }
}

// Get cart items
$stmt = $pdo->prepare("
    SELECT sc.*, p.name, p.description, p.price, p.stock_quantity, p.requires_prescription, p.image_url
    FROM shopping_cart sc
    JOIN products p ON sc.product_id = p.product_id
    WHERE sc.user_id = ?
    ORDER BY sc.added_at DESC
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
$totalItems = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $totalItems += $item['quantity'];
}
$tax = $subtotal * 0.08; // 8% tax
$shipping = $subtotal > 50 ? 0 : 5.99; // Free shipping over $50
$total = $subtotal + $tax + $shipping;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .cart-item {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            transition: box-shadow 0.3s ease;
        }
        .cart-item:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .quantity-control {
            width: 120px;
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            position: sticky;
            top: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-heartbeat text-danger me-2"></i>MediCare
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="products.php">Products</a>
                <a class="nav-link" href="customer/dashboard.php">Dashboard</a>
                <a class="nav-link active" href="cart.php">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-danger"><?php echo $totalItems; ?></span>
                </a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Shopping Cart</h1>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if (empty($cartItems)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h3>Your cart is empty</h3>
                        <p class="text-muted">Add some products to get started!</p>
                        <a href="products.php" class="btn btn-primary">
                            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                        </a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <!-- Cart Items -->
                        <div class="col-lg-8">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="cart-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <img src="<?php echo $item['image_url'] ?: 'https://via.placeholder.com/80x80?text=Product'; ?>" 
                                                 class="product-image" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <p class="text-muted small mb-1"><?php echo htmlspecialchars(substr($item['description'], 0, 50)) . '...'; ?></p>
                                            <?php if ($item['requires_prescription']): ?>
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-prescription-bottle"></i> Rx Required
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="h6 text-primary">$<?php echo number_format($item['price'], 2); ?></span>
                                        </div>
                                        <div class="col-md-2">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="update_quantity">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <select name="quantity" class="form-select form-select-sm quantity-control" onchange="this.form.submit()">
                                                    <?php for ($i = 1; $i <= min(10, $item['stock_quantity']); $i++): ?>
                                                        <option value="<?php echo $i; ?>" <?php echo $item['quantity'] == $i ? 'selected' : ''; ?>>
                                                            <?php echo $i; ?>
                                                        </option>
                                                    <?php endfor; ?>
                                                </select>
                                            </form>
                                        </div>
                                        <div class="col-md-2 text-end">
                                            <span class="h6">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                            <form method="POST" class="d-inline ms-2">
                                                <input type="hidden" name="action" value="remove_item">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Remove this item from cart?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Order Summary -->
                        <div class="col-lg-4">
                            <div class="order-summary">
                                <h5 class="mb-3">Order Summary</h5>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal (<?php echo $totalItems; ?> items):</span>
                                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax (8%):</span>
                                    <span>$<?php echo number_format($tax, 2); ?></span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping:</span>
                                    <span><?php echo $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2); ?></span>
                                </div>
                                
                                <hr>
                                
                                <div class="d-flex justify-content-between mb-3">
                                    <strong>Total:</strong>
                                    <strong class="h5 text-primary">$<?php echo number_format($total, 2); ?></strong>
                                </div>
                                
                                <?php if ($shipping > 0): ?>
                                    <div class="alert alert-info small">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Add $<?php echo number_format(50 - $subtotal, 2); ?> more for free shipping!
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Checkout Form -->
                                <form method="POST" id="checkoutForm">
                                    <input type="hidden" name="action" value="checkout">
                                    
                                    <div class="mb-3">
                                        <label for="shipping_address" class="form-label">Shipping Address</label>
                                        <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                                  rows="3" required placeholder="Enter your shipping address..."></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-success w-100 mb-2">
                                        <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                                    </button>
                                    
                                    <a href="products.php" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-submit quantity changes
        document.querySelectorAll('select[name="quantity"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
        
        // Form validation
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            const address = document.getElementById('shipping_address').value.trim();
            if (!address) {
                e.preventDefault();
                alert('Please enter your shipping address.');
                return false;
            }
        });
    </script>
</body>
</html> 