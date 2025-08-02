<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: ../login.php');
    exit();
}

$pdo = getDBConnection();

// Handle order actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                if (isset($_POST['order_id']) && isset($_POST['status'])) {
                    $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
                    $stmt->execute([$_POST['status'], $_POST['order_id']]);
                }
                break;
            case 'delete':
                if (isset($_POST['order_id'])) {
                    // Delete order items first
                    $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
                    $stmt->execute([$_POST['order_id']]);
                    
                    // Then delete the order
                    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
                    $stmt->execute([$_POST['order_id']]);
                }
                break;
        }
    }
}

// Get all orders with customer information
$stmt = $pdo->query("
    SELECT o.*, u.name as customer_name, u.email as customer_email
    FROM orders o
    JOIN `User` u ON o.customer_id = u.user_id
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll();

// Get order statistics
$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$totalOrders = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE order_status = 'DELIVERED'");
$totalRevenue = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'PENDING'");
$pendingOrders = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'DELIVERED'");
$completedOrders = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - MediCare Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .order-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .order-card:hover {
            transform: translateY(-2px);
        }
        .status-badge {
            font-size: 0.8rem;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-heartbeat text-danger me-2"></i>MediCare Admin
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="users.php">Users</a>
                <a class="nav-link active" href="orders.php">Orders</a>
                <a class="nav-link" href="products.php">Products</a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['name']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4"><i class="fas fa-shopping-cart me-2"></i>Order Management</h1>
                
                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $totalOrders; ?></h3>
                            <p class="mb-0">Total Orders</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3>$<?php echo number_format($totalRevenue, 2); ?></h3>
                            <p class="mb-0">Total Revenue</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $pendingOrders; ?></h3>
                            <p class="mb-0">Pending Orders</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $completedOrders; ?></h3>
                            <p class="mb-0">Completed Orders</p>
                        </div>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="card order-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Orders</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($orders)): ?>
                            <p class="text-muted">No orders found.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                            <tr>
                                                <td>
                                                    <strong>#<?php echo $order['order_id']; ?></strong>
                                                </td>
                                                <td>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                                                        <br>
                                                        <small class="text-muted"><?php echo htmlspecialchars($order['customer_email']); ?></small>
                                                    </div>
                                                </td>
                                                <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
                                                <td>
                                                    <strong>$<?php echo number_format($order['total_amount'], 2); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo match($order['order_status']) {
                                                            'PENDING' => 'warning',
                                                            'CONFIRMED' => 'info',
                                                            'PROCESSING' => 'info',
                                                            'SHIPPED' => 'primary',
                                                            'DELIVERED' => 'success',
                                                            'CANCELLED' => 'danger',
                                                            default => 'secondary'
                                                        };
                                                    ?> status-badge">
                                                        <?php echo htmlspecialchars($order['order_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#orderDetailsModal<?php echo $order['order_id']; ?>">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-success" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#updateStatusModal<?php echo $order['order_id']; ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="deleteOrder(<?php echo $order['order_id']; ?>)">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Order Details Modal -->
                                            <div class="modal fade" id="orderDetailsModal<?php echo $order['order_id']; ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Order Details #<?php echo $order['order_id']; ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <?php
                                                            // Get order items
                                                            $stmt = $pdo->prepare("
                                                                SELECT oi.*, p.name as product_name, p.price as product_price
                                                                FROM order_items oi
                                                                JOIN products p ON oi.product_id = p.product_id
                                                                WHERE oi.order_id = ?
                                                            ");
                                                            $stmt->execute([$order['order_id']]);
                                                            $orderItems = $stmt->fetchAll();
                                                            ?>
                                                            
                                                            <div class="row mb-3">
                                                                <div class="col-md-6">
                                                                    <h6>Customer Information:</h6>
                                                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                                                                    <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></p>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <h6>Order Information:</h6>
                                                                    <p><strong>Status:</strong> 
                                                                        <span class="badge bg-<?php 
                                                                            echo match($order['order_status']) {
                                                                                'PENDING' => 'warning',
                                                                                'CONFIRMED' => 'info',
                                                                                'PROCESSING' => 'info',
                                                                                'SHIPPED' => 'primary',
                                                                                'DELIVERED' => 'success',
                                                                                'CANCELLED' => 'danger',
                                                                                default => 'secondary'
                                                                            };
                                                                        ?>">
                                                                            <?php echo htmlspecialchars($order['order_status']); ?>
                                                                        </span>
                                                                    </p>
                                                                    <p><strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
                                                                </div>
                                                            </div>

                                                            <h6>Order Items:</h6>
                                                            <div class="table-responsive">
                                                                <table class="table table-sm">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Product</th>
                                                                            <th>Price</th>
                                                                            <th>Quantity</th>
                                                                            <th>Total</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php foreach ($orderItems as $item): ?>
                                                                            <tr>
                                                                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                                                                <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                                                                                <td><?php echo $item['quantity']; ?></td>
                                                                                <td>$<?php echo number_format($item['total_price'], 2); ?></td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Update Status Modal -->
                                            <div class="modal fade" id="updateStatusModal<?php echo $order['order_id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Update Order Status #<?php echo $order['order_id']; ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form method="POST">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="action" value="update_status">
                                                                <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                                
                                                                <div class="mb-3">
                                                                    <label class="form-label">Current Status</label>
                                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($order['order_status']); ?>" readonly>
                                                                </div>
                                                                
                                                                <div class="mb-3">
                                                                    <label class="form-label">New Status</label>
                                                                    <select name="status" class="form-select" required>
                                                                        <option value="PENDING" <?php echo $order['order_status'] === 'PENDING' ? 'selected' : ''; ?>>Pending</option>
                                                                        <option value="CONFIRMED" <?php echo $order['order_status'] === 'CONFIRMED' ? 'selected' : ''; ?>>Confirmed</option>
                                                                        <option value="PROCESSING" <?php echo $order['order_status'] === 'PROCESSING' ? 'selected' : ''; ?>>Processing</option>
                                                                        <option value="SHIPPED" <?php echo $order['order_status'] === 'SHIPPED' ? 'selected' : ''; ?>>Shipped</option>
                                                                        <option value="DELIVERED" <?php echo $order['order_status'] === 'DELIVERED' ? 'selected' : ''; ?>>Delivered</option>
                                                                        <option value="CANCELLED" <?php echo $order['order_status'] === 'CANCELLED' ? 'selected' : ''; ?>>Cancelled</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Update Status</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteOrder(orderId) {
            if (confirm(`Are you sure you want to delete order #${orderId}?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="order_id" value="${orderId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html> 