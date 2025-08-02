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

// Get customer's patient record
$stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->execute([$userId]);
$patient = $stmt->fetch();

// Get upcoming appointments
$stmt = $pdo->prepare("
    SELECT a.*, u.name as doctor_name, u.email as doctor_email
    FROM appointments a
    JOIN `User` u ON a.doctor_id = u.user_id
    WHERE a.patient_id = ? AND a.appointment_date >= NOW() AND a.status = 'SCHEDULED'
    ORDER BY a.appointment_date ASC
    LIMIT 5
");
$stmt->execute([$patient['patient_id']]);
$upcomingAppointments = $stmt->fetchAll();

// Get recent orders
$stmt = $pdo->prepare("
    SELECT o.*, COUNT(oi.item_id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    WHERE o.customer_id = ?
    GROUP BY o.order_id
    ORDER BY o.order_date DESC
    LIMIT 5
");
$stmt->execute([$userId]);
$recentOrders = $stmt->fetchAll();

// Get cart count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM shopping_cart WHERE user_id = ?");
$stmt->execute([$userId]);
$cartCount = $stmt->fetchColumn();

// Get total spent
$stmt = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE customer_id = ? AND order_status = 'DELIVERED'");
$stmt->execute([$userId]);
$totalSpent = $stmt->fetchColumn() ?: 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - MediCare</title>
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
        .appointment-card {
            border-left: 4px solid #667eea;
        }
        .order-card {
            border-left: 4px solid #28a745;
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
                <a class="nav-link" href="../appointments.php">Book Appointment</a>
                <a class="nav-link" href="../cart.php">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-danger"><?php echo $cartCount; ?></span>
                </a>
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['name']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="appointments.php">My Appointments</a></li>
                        <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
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
                <h1 class="mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
                
                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-calendar-check fa-2x mb-2"></i>
                            <h3><?php echo count($upcomingAppointments); ?></h3>
                            <p class="mb-0">Upcoming Appointments</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-shopping-bag fa-2x mb-2"></i>
                            <h3><?php echo count($recentOrders); ?></h3>
                            <p class="mb-0">Recent Orders</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                            <h3><?php echo $cartCount; ?></h3>
                            <p class="mb-0">Items in Cart</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                            <h3>$<?php echo number_format($totalSpent, 2); ?></h3>
                            <p class="mb-0">Total Spent</p>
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
                                    <div class="col-md-3 mb-2">
                                        <a href="../appointments.php" class="btn btn-primary w-100">
                                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="../products.php" class="btn btn-success w-100">
                                            <i class="fas fa-shopping-cart me-2"></i>Shop Products
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="appointments.php" class="btn btn-info w-100">
                                            <i class="fas fa-list me-2"></i>View Appointments
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="orders.php" class="btn btn-warning w-100">
                                            <i class="fas fa-box me-2"></i>View Orders
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Upcoming Appointments -->
                    <div class="col-md-6 mb-4">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Upcoming Appointments</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($upcomingAppointments)): ?>
                                    <p class="text-muted">No upcoming appointments.</p>
                                    <a href="../appointments.php" class="btn btn-primary btn-sm">Book an Appointment</a>
                                <?php else: ?>
                                    <?php foreach ($upcomingAppointments as $appointment): ?>
                                        <div class="card appointment-card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="card-title">Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></h6>
                                                        <p class="card-text text-muted mb-1">
                                                            <i class="fas fa-clock me-1"></i>
                                                            <?php echo date('M j, Y g:i A', strtotime($appointment['appointment_date'])); ?>
                                                        </p>
                                                        <p class="card-text text-muted mb-0">
                                                            <i class="fas fa-envelope me-1"></i>
                                                            <?php echo htmlspecialchars($appointment['doctor_email']); ?>
                                                        </p>
                                                    </div>
                                                    <span class="badge bg-primary">
                                                        <?php echo date('M j', strtotime($appointment['appointment_date'])); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <a href="appointments.php" class="btn btn-outline-primary btn-sm">View All Appointments</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="col-md-6 mb-4">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i>Recent Orders</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentOrders)): ?>
                                    <p class="text-muted">No recent orders.</p>
                                    <a href="../products.php" class="btn btn-success btn-sm">Start Shopping</a>
                                <?php else: ?>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <div class="card order-card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="card-title">Order #<?php echo $order['order_id']; ?></h6>
                                                        <p class="card-text text-muted mb-1">
                                                            <i class="fas fa-calendar me-1"></i>
                                                            <?php echo date('M j, Y', strtotime($order['order_date'])); ?>
                                                        </p>
                                                        <p class="card-text text-muted mb-0">
                                                            <i class="fas fa-box me-1"></i>
                                                            <?php echo $order['item_count']; ?> items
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
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <a href="orders.php" class="btn btn-outline-success btn-sm">View All Orders</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Health Summary -->
                <div class="row">
                    <div class="col-12">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-heart me-2"></i>Health Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Patient Information</h6>
                                        <p><strong>Name:</strong> <?php echo htmlspecialchars($patient['name']); ?></p>
                                        <p><strong>Insurance:</strong> <?php echo htmlspecialchars($patient['insurance_number'] ?: 'Not provided'); ?></p>
                                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($patient['phone'] ?: 'Not provided'); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($patient['email'] ?: 'Not provided'); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Quick Links</h6>
                                        <ul class="list-unstyled">
                                            <li><a href="profile.php" class="text-decoration-none"><i class="fas fa-user-edit me-2"></i>Update Profile</a></li>
                                            <li><a href="medical_records.php" class="text-decoration-none"><i class="fas fa-file-medical me-2"></i>Medical Records</a></li>
                                            <li><a href="prescriptions.php" class="text-decoration-none"><i class="fas fa-prescription me-2"></i>Prescriptions</a></li>
                                            <li><a href="billing.php" class="text-decoration-none"><i class="fas fa-credit-card me-2"></i>Billing & Payments</a></li>
                                        </ul>
                                    </div>
                                </div>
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