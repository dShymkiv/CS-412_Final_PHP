<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Check if user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'CUSTOMER') {
    header('Location: ../login.php');
    exit();
}

$pdo = getDBConnection();
$userId = $_SESSION['user_id'];

// Get specific order if requested
$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : null;
$orderDetails = null;

if ($orderId) {
    $stmt = $pdo->prepare("
        SELECT o.*, oi.*, p.name as product_name, p.description, p.image_url
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN products p ON oi.product_id = p.product_id
        WHERE o.order_id = ? AND o.customer_id = ?
    ");
    $stmt->execute([$orderId, $userId]);
    $orderDetails = $stmt->fetchAll();
}

// Get all user orders
$stmt = $pdo->prepare("
    SELECT o.*, COUNT(oi.item_id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    WHERE o.customer_id = ?
    GROUP BY o.order_id
    ORDER BY o.order_date DESC
");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .order-card {
            border-left: 4px solid #28a745;
            transition: transform 0.3s ease;
        }
        .order-card:hover {
            transform: translateY(-2px);
        }
        .order-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
        }
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-heartbeat text-danger me-2"></i>MediCare
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../products.php">Products</a>
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="../cart.php">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-danger">0</span>
                </a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>My Orders</h1>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>

                <?php if ($orderDetails): ?>
                    <!-- Order Details -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-box me-2"></i>Order #<?php echo $orderId; ?> Details
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Order Information</h6>
                                    <p><strong>Order Date:</strong> <?php echo date('M j, Y g:i A', strtotime($orderDetails[0]['order_date'])); ?></p>
                                    <p><strong>Status:</strong> 
                                        <span class="badge bg-<?php 
                                            echo $orderDetails[0]['order_status'] === 'DELIVERED' ? 'success' : 
                                                ($orderDetails[0]['order_status'] === 'SHIPPED' ? 'info' : 
                                                ($orderDetails[0]['order_status'] === 'CONFIRMED' ? 'warning' : 'secondary')); 
                                        ?>">
                                            <?php echo ucfirst($orderDetails[0]['order_status']); ?>
                                        </span>
                                    </p>
                                    <p><strong>Total Amount:</strong> $<?php echo number_format($orderDetails[0]['total_amount'], 2); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Shipping Address</h6>
                                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($orderDetails[0]['shipping_address'])); ?></p>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <h6>Order Items</h6>
                            <?php foreach ($orderDetails as $item): ?>
                                <div class="order-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <img src="<?php echo $item['image_url'] ?: 'https://via.placeholder.com/60x60?text=Product'; ?>" 
                                                 class="product-image" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                            <p class="text-muted small mb-0"><?php echo htmlspecialchars(substr($item['description'], 0, 50)) . '...'; ?></p>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="text-muted">Qty: <?php echo $item['quantity']; ?></span>
                                        </div>
                                        <div class="col-md-2 text-end">
                                            <span class="h6">$<?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Orders List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Order History</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($orders)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                                <h5>No orders yet</h5>
                                <p class="text-muted">Start shopping to see your orders here!</p>
                                <a href="../products.php" class="btn btn-primary">
                                    <i class="fas fa-shopping-cart me-2"></i>Start Shopping
                                </a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <div class="card order-card mb-3">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-3">
                                                <h6 class="mb-1">Order #<?php echo $order['order_id']; ?></h6>
                                                <p class="text-muted small mb-0">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo date('M j, Y', strtotime($order['order_date'])); ?>
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="mb-1">
                                                    <i class="fas fa-box me-1"></i>
                                                    <?php echo $order['item_count']; ?> items
                                                </p>
                                            </div>
                                            <div class="col-md-3">
                                                <span class="badge bg-<?php 
                                                    echo $order['order_status'] === 'DELIVERED' ? 'success' : 
                                                        ($order['order_status'] === 'SHIPPED' ? 'info' : 
                                                        ($order['order_status'] === 'CONFIRMED' ? 'warning' : 'secondary')); 
                                                ?>">
                                                    <?php echo ucfirst($order['order_status']); ?>
                                                </span>
                                            </div>
                                            <div class="col-md-2">
                                                <span class="h6 text-primary">$<?php echo number_format($order['total_amount'], 2); ?></span>
                                            </div>
                                            <div class="col-md-1">
                                                <a href="?order_id=<?php echo $order['order_id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 