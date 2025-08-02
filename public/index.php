<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Initialize database on first visit
if (!isset($_SESSION['db_initialized'])) {
    initializeDatabase();
    $_SESSION['db_initialized'] = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare - Your Health, Our Priority</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .logo {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand logo" href="index.php">
                <i class="fas fa-heartbeat text-danger me-2"></i>MediCare
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#products">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="customer/dashboard.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="customer/appointments.php">My Appointments</a></li>
                                <li><a class="dropdown-item" href="customer/orders.php">My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="badge bg-danger">0</span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Your Health, Our Priority</h1>
            <p class="lead mb-4">Comprehensive medical care and pharmaceutical services in one place</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="video-container mb-4">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" 
                                title="Medical Care Introduction" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>
                </div>
            </div>
                                        <div class="mt-4">
                                <a href="register.php" class="btn btn-light btn-lg me-3">Get Started</a>
                                <a href="test_login.php" class="btn btn-warning btn-lg me-3">Test Login</a>
                                <a href="#services" class="btn btn-outline-light btn-lg">Learn More</a>
                            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Services</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Medical Appointments</h5>
                            <p class="card-text">Schedule appointments with our experienced doctors and specialists.</p>
                            <a href="appointments.php" class="btn btn-primary">Book Appointment</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-pills fa-3x text-success mb-3"></i>
                            <h5 class="card-title">Pharmacy</h5>
                            <p class="card-text">Purchase medications, vitamins, and medical supplies online.</p>
                            <a href="products.php" class="btn btn-success">Shop Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                            <h5 class="card-title">Health Monitoring</h5>
                            <p class="card-text">Track your health records and treatment progress online.</p>
                            <a href="customer/dashboard.php" class="btn btn-danger">View Records</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Preview Section -->
    <section id="products" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Featured Products</h2>
            <div class="row">
                <?php
                $pdo = getDBConnection();
                $stmt = $pdo->query("SELECT * FROM products WHERE stock_quantity > 0 ORDER BY created_at DESC LIMIT 4");
                $products = $stmt->fetchAll();
                
                foreach ($products as $product):
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="<?php echo $product['image_url'] ?: 'https://via.placeholder.com/300x200?text=Product'; ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                            <p class="card-text text-muted"><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . '...'; ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                                <a href="product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-primary btn-lg">View All Products</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2>About MediCare</h2>
                    <p class="lead">We are committed to providing comprehensive healthcare solutions to our community.</p>
                    <p>Our mission is to make quality healthcare accessible to everyone through innovative technology and compassionate care. We offer a wide range of medical services, from consultations to pharmaceutical products.</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Licensed medical professionals</li>
                        <li><i class="fas fa-check text-success me-2"></i>Secure online platform</li>
                        <li><i class="fas fa-check text-success me-2"></i>24/7 customer support</li>
                        <li><i class="fas fa-check text-success me-2"></i>Quality guaranteed products</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <img src="https://via.placeholder.com/600x400?text=Medical+Clinic" class="img-fluid rounded" alt="Medical Clinic">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Contact Us</h2>
            <div class="row">
                <div class="col-md-6">
                    <h5>Get in Touch</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i>123 Medical Center Dr, Healthcare City</p>
                    <p><i class="fas fa-phone me-2"></i>(555) 123-4567</p>
                    <p><i class="fas fa-envelope me-2"></i>info@medicare.com</p>
                    <p><i class="fas fa-clock me-2"></i>Mon-Fri: 8AM-8PM, Sat: 9AM-5PM</p>
                </div>
                <div class="col-md-6">
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="4" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>MediCare</h5>
                    <p>Your trusted partner in health and wellness.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2024 MediCare. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html> 