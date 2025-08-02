<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .test-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .test-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .login-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-8">
                <div class="test-container">
                    <div class="test-header">
                        <h2><i class="fas fa-heartbeat me-2"></i>MediCare</h2>
                        <p class="mb-0">Test Login Accounts</p>
                    </div>
                    
                    <div class="p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="login-card p-3">
                                    <h5 class="text-primary">
                                        <i class="fas fa-user-shield me-2"></i>Administrator
                                    </h5>
                                    <p class="text-muted mb-2">
                                        <strong>Email:</strong> admin@medicare.com<br>
                                        <strong>Password:</strong> admin123
                                    </p>
                                    <p class="small text-muted">
                                        Full access to all features including user management, 
                                        product management, and system administration.
                                    </p>
                                    <a href="login.php?demo=admin" class="btn btn-login w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login as Admin
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="login-card p-3">
                                    <h5 class="text-success">
                                        <i class="fas fa-user me-2"></i>Customer
                                    </h5>
                                    <p class="text-muted mb-2">
                                        <strong>Email:</strong> customer@example.com<br>
                                        <strong>Password:</strong> customer123
                                    </p>
                                    <p class="small text-muted">
                                        Access to book appointments, order products, 
                                        and view personal health records.
                                    </p>
                                    <a href="login.php?demo=customer" class="btn btn-login w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login as Customer
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i>Quick Access Links:</h6>
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <a href="index.php" class="btn btn-outline-primary btn-sm w-100">
                                                <i class="fas fa-home me-1"></i>Homepage
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="products.php" class="btn btn-outline-success btn-sm w-100">
                                                <i class="fas fa-pills me-1"></i>Products
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="register.php" class="btn btn-outline-warning btn-sm w-100">
                                                <i class="fas fa-user-plus me-1"></i>Register
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="login.php" class="btn btn-outline-info btn-sm w-100">
                                                <i class="fas fa-sign-in-alt me-1"></i>Login
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Homepage
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 