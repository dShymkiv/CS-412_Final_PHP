<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: ../login.php');
    exit();
}

$pdo = getDBConnection();

// Get statistics
$stats = [];

// Total users
$stmt = $pdo->query("SELECT COUNT(*) FROM `User`");
$stats['total_users'] = $stmt->fetchColumn();

// Total products
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$stats['total_products'] = $stmt->fetchColumn();

// Total orders
$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$stats['total_orders'] = $stmt->fetchColumn();

// Total revenue
$stmt = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE order_status = 'DELIVERED'");
$stats['total_revenue'] = $stmt->fetchColumn() ?: 0;

// Recent orders
$stmt = $pdo->query("
    SELECT o.*, u.name as customer_name
    FROM orders o
    JOIN `User` u ON o.customer_id = u.user_id
    ORDER BY o.order_date DESC
    LIMIT 5
");
$recentOrders = $stmt->fetchAll();

// Low stock products
$stmt = $pdo->query("SELECT * FROM products WHERE stock_quantity <= 10 ORDER BY stock_quantity ASC LIMIT 5");
$lowStockProducts = $stmt->fetchAll();

// Recent users
$stmt = $pdo->query("SELECT * FROM `User` ORDER BY created_at DESC LIMIT 5");
$recentUsers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 2rem;
        }
        .stat-card.users { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.products { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.orders { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.revenue { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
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
                <h1 class="mb-4">Admin Dashboard</h1>
                
                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card users text-center">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h3><?php echo $stats['total_users']; ?></h3>
                            <p class="mb-0">Total Users</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card products text-center">
                            <i class="fas fa-pills fa-2x mb-2"></i>
                            <h3><?php echo $stats['total_products']; ?></h3>
                            <p class="mb-0">Total Products</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card orders text-center">
                            <i class="fas fa-shopping-bag fa-2x mb-2"></i>
                            <h3><?php echo $stats['total_orders']; ?></h3>
                            <p class="mb-0">Total Orders</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card revenue text-center">
                            <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                            <h3>$<?php echo number_format($stats['total_revenue'], 2); ?></h3>
                            <p class="mb-0">Total Revenue</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-2 mb-2">
                                        <a href="products.php" class="btn btn-primary w-100">
                                            <i class="fas fa-pills me-2"></i>Manage Products
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <a href="users.php" class="btn btn-success w-100">
                                            <i class="fas fa-users me-2"></i>Manage Users
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <a href="orders.php" class="btn btn-info w-100">
                                            <i class="fas fa-shopping-cart me-2"></i>View Orders
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <a href="appointments.php" class="btn btn-warning w-100">
                                            <i class="fas fa-calendar me-2"></i>Appointments
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <a href="reports.php" class="btn btn-secondary w-100">
                                            <i class="fas fa-chart-bar me-2"></i>Reports
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <a href="settings.php" class="btn btn-dark w-100">
                                            <i class="fas fa-cog me-2"></i>Settings
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Recent Orders -->
                    <div class="col-md-6 mb-4">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i>Recent Orders</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentOrders)): ?>
                                    <p class="text-muted">No recent orders.</p>
                                <?php else: ?>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <h6 class="mb-1">Order #<?php echo $order['order_id']; ?></h6>
                                                <p class="text-muted mb-0">
                                                    <i class="fas fa-user me-1"></i>
                                                    <?php echo htmlspecialchars($order['customer_name']); ?>
                                                </p>
                                            </div>
                                            <div class="text-end">
                                                <span class="h6 text-primary">$<?php echo number_format($order['total_amount'], 2); ?></span>
                                                <br>
                                                <span class="badge bg-<?php 
                                                    echo $order['order_status'] === 'DELIVERED' ? 'success' : 
                                                        ($order['order_status'] === 'SHIPPED' ? 'info' : 
                                                        ($order['order_status'] === 'CONFIRMED' ? 'warning' : 'secondary')); 
                                                ?>">
                                                    <?php echo ucfirst($order['order_status']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <a href="orders.php" class="btn btn-outline-primary btn-sm">View All Orders</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Low Stock Products -->
                    <div class="col-md-6 mb-4">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Products</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($lowStockProducts)): ?>
                                    <p class="text-muted">All products have sufficient stock.</p>
                                <?php else: ?>
                                    <?php foreach ($lowStockProducts as $product): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($product['name']); ?></h6>
                                                <p class="text-muted mb-0">
                                                    <i class="fas fa-box me-1"></i>
                                                    <?php echo $product['stock_quantity']; ?> in stock
                                                </p>
                                            </div>
                                            <div class="text-end">
                                                <span class="h6 text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                                                <br>
                                                <a href="products.php?edit=<?php echo $product['product_id']; ?>" 
                                                   class="btn btn-warning btn-sm">Update Stock</a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <a href="products.php" class="btn btn-outline-warning btn-sm">Manage Products</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="row">
                    <div class="col-12">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Recent Users</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Joined</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentUsers as $user): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php 
                                                            echo $user['role'] === 'ADMIN' ? 'danger' : 
                                                                ($user['role'] === 'DOCTOR' ? 'primary' : 
                                                                ($user['role'] === 'PHARMACIST' ? 'warning' : 'success')); 
                                                        ?>">
                                                            <?php echo ucfirst($user['role']); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                                    <td>
                                                        <a href="users.php?edit=<?php echo $user['user_id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="users.php" class="btn btn-outline-primary btn-sm">View All Users</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 