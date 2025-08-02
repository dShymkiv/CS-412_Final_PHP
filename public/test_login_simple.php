<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .test-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6">
                <div class="test-card p-4">
                    <h2 class="text-center mb-4">🔐 Test Login</h2>
                    
                    <div class="alert alert-info">
                        <h5>✅ Login Fixed!</h5>
                        <p>All passwords have been updated and should work now.</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">👨‍💼 Admin</h5>
                                    <p class="card-text">
                                        <strong>Email:</strong> admin@medicare.com<br>
                                        <strong>Password:</strong> admin123
                                    </p>
                                    <a href="login.php" class="btn btn-primary">Login as Admin</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-success">
                                <div class="card-body">
                                    <h5 class="card-title text-success">👤 Customer</h5>
                                    <p class="card-text">
                                        <strong>Email:</strong> customer@example.com<br>
                                        <strong>Password:</strong> customer123
                                    </p>
                                    <a href="login.php" class="btn btn-success">Login as Customer</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <h6>Other Test Accounts:</h6>
                        <ul class="list-unstyled">
                            <li>👨‍⚕️ <strong>Doctor:</strong> doctor1@medicare.com / doctor123</li>
                            <li>💊 <strong>Pharmacist:</strong> pharmacist1@medicare.com / pharmacist123</li>
                            <li>🧘 <strong>Therapist:</strong> therapist1@medicare.com / therapist123</li>
                        </ul>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="login.php" class="btn btn-outline-primary me-2">Go to Login</a>
                        <a href="index.php" class="btn btn-outline-secondary">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 