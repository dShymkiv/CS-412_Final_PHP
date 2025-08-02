<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$pdo = getDBConnection();

// Get product ID from URL
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($productId <= 0) {
    header('Location: products.php');
    exit();
}

// Get product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit();
}

// Get related products
$stmt = $pdo->prepare("
    SELECT * FROM products 
    WHERE category = ? AND product_id != ? AND stock_quantity > 0 
    ORDER BY RAND() 
    LIMIT 4
");
$stmt->execute([$product['category'], $productId]);
$relatedProducts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .product-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .product-details {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
        }
        .related-product {
            transition: transform 0.3s ease;
        }
        .related-product:hover {
            transform: translateY(-5px);
        }
        .stock-indicator {
            font-size: 0.9rem;
        }
        .prescription-badge {
            position: absolute;
            top: 10px;
            right: 10px;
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
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="nav-link" href="customer/dashboard.php">Dashboard</a>
                    <a class="nav-link" href="cart.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge bg-danger">0</span>
                    </a>
                    <a class="nav-link" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="nav-link" href="login.php">Login</a>
                    <a class="nav-link" href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                        <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
                    </ol>
                </nav>

                <div class="row">
                    <!-- Product Image -->
                    <div class="col-md-6 mb-4">
                        <div class="position-relative">
                            <img src="<?php echo $product['image_url'] ?: 'https://via.placeholder.com/500x400?text=Product'; ?>" 
                                 class="product-image w-100" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                            
                            <!-- Category Badge -->
                            <span class="badge bg-primary position-absolute top-0 start-0 m-3">
                                <?php echo ucfirst(str_replace('_', ' ', $product['category'])); ?>
                            </span>
                            
                            <!-- Prescription Badge -->
                            <?php if ($product['requires_prescription']): ?>
                                <span class="badge bg-warning prescription-badge">
                                    <i class="fas fa-prescription-bottle"></i> Rx Required
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-md-6">
                        <div class="product-details">
                            <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                            
                            <div class="mb-3">
                                <span class="h2 text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                            
                            <div class="mb-3">
                                <span class="stock-indicator">
                                    <i class="fas fa-box me-1"></i>
                                    <?php if ($product['stock_quantity'] > 0): ?>
                                        <span class="text-success">
                                            <?php echo $product['stock_quantity']; ?> in stock
                                        </span>
                                    <?php else: ?>
                                        <span class="text-danger">Out of stock</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="mb-4">
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                            </div>
                            
                            <?php if ($product['stock_quantity'] > 0): ?>
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity:</label>
                                    <select class="form-select w-auto" id="quantity">
                                        <?php for ($i = 1; $i <= min(10, $product['stock_quantity']); $i++): ?>
                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <button class="btn btn-success btn-lg me-2 add-to-cart" 
                                            data-product-id="<?php echo $product['product_id']; ?>"
                                            data-product-name="<?php echo htmlspecialchars($product['name']); ?>">
                                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                    </button>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-success btn-lg me-2">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Buy
                                    </a>
                                <?php endif; ?>
                                
                                <a href="products.php" class="btn btn-outline-primary btn-lg">
                                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                </a>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    This product is currently out of stock.
                                </div>
                                <a href="products.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-arrow-left me-2"></i>Browse Other Products
                                </a>
                            <?php endif; ?>
                            
                            <!-- Product Features -->
                            <div class="mt-4">
                                <h5>Product Features:</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success me-2"></i>Quality guaranteed</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Fast shipping</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Secure payment</li>
                                    <?php if ($product['requires_prescription']): ?>
                                        <li><i class="fas fa-check text-success me-2"></i>Prescription verification</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Products -->
                <?php if (!empty($relatedProducts)): ?>
                    <div class="row mt-5">
                        <div class="col-12">
                            <h3 class="mb-4">Related Products</h3>
                            <div class="row">
                                <?php foreach ($relatedProducts as $related): ?>
                                    <div class="col-md-3 mb-4">
                                        <div class="card related-product h-100">
                                            <div class="position-relative">
                                                <img src="<?php echo $related['image_url'] ?: 'https://via.placeholder.com/300x200?text=Product'; ?>" 
                                                     class="card-img-top" 
                                                     alt="<?php echo htmlspecialchars($related['name']); ?>">
                                                
                                                <?php if ($related['requires_prescription']): ?>
                                                    <span class="badge bg-warning prescription-badge">
                                                        <i class="fas fa-prescription-bottle"></i> Rx
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title"><?php echo htmlspecialchars($related['name']); ?></h6>
                                                <p class="card-text text-muted flex-grow-1">
                                                    <?php echo htmlspecialchars(substr($related['description'], 0, 60)) . '...'; ?>
                                                </p>
                                                
                                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                                    <span class="h6 text-primary">$<?php echo number_format($related['price'], 2); ?></span>
                                                    <a href="product.php?id=<?php echo $related['product_id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary">View</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add to cart functionality
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const productName = this.dataset.productName;
                const quantity = document.getElementById('quantity').value;
                
                // Send AJAX request to add to cart
                fetch('add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'product_id=' + productId + '&quantity=' + quantity
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        const originalText = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
                        this.classList.remove('btn-success');
                        this.classList.add('btn-secondary');
                        this.disabled = true;
                        
                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.classList.remove('btn-secondary');
                            this.classList.add('btn-success');
                            this.disabled = false;
                        }, 2000);
                        
                        // Update cart count
                        const cartBadge = document.querySelector('.badge');
                        if (cartBadge) {
                            const currentCount = parseInt(cartBadge.textContent) || 0;
                            cartBadge.textContent = currentCount + parseInt(quantity);
                        }
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error adding product to cart');
                });
            });
        });
    </script>
</body>
</html> 