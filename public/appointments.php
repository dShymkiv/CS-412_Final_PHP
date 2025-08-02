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

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'];
    $doctorId = intval($_POST['doctor_id']);
    $notes = trim($_POST['notes']);
    
    // Combine date and time
    $appointmentDateTime = $appointmentDate . ' ' . $appointmentTime;
    
    // Validate appointment time (not in the past)
    if (strtotime($appointmentDateTime) <= time()) {
        $error = 'Appointment time must be in the future.';
    } else {
        try {
            // Get patient record
            $stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
            $stmt->execute([$userId]);
            $patient = $stmt->fetch();
            
            if (!$patient) {
                // Create patient record if doesn't exist
                $stmt = $pdo->prepare("INSERT INTO patients (name, user_id) VALUES (?, ?)");
                $stmt->execute([$_SESSION['name'], $userId]);
                $patientId = $pdo->lastInsertId();
            } else {
                $patientId = $patient['patient_id'];
            }
            
            // Check if doctor is available at that time
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM appointments 
                WHERE doctor_id = ? AND appointment_date = ? AND status = 'SCHEDULED'
            ");
            $stmt->execute([$doctorId, $appointmentDateTime]);
            $conflictingAppointments = $stmt->fetchColumn();
            
            if ($conflictingAppointments > 0) {
                $error = 'Doctor is not available at this time. Please select another time.';
            } else {
                // Book appointment
                $stmt = $pdo->prepare("
                    INSERT INTO appointments (appointment_date, patient_id, doctor_id, created_by, notes) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$appointmentDateTime, $patientId, $doctorId, $userId, $notes]);
                
                $message = 'Appointment booked successfully!';
            }
        } catch (PDOException $e) {
            $error = 'Error booking appointment: ' . $e->getMessage();
        }
    }
}

// Get available doctors
$stmt = $pdo->query("SELECT u.* FROM `User` u JOIN Role r ON u.role_id = r.role_id WHERE r.role_name = 'DOCTOR' ORDER BY u.name");
$doctors = $stmt->fetchAll();

// Get user's existing appointments
$stmt = $pdo->prepare("
    SELECT a.*, u.name as doctor_name, u.email as doctor_email
    FROM appointments a
    JOIN `User` u ON a.doctor_id = u.user_id
    JOIN patients p ON a.patient_id = p.patient_id
    WHERE p.user_id = ? AND a.appointment_date >= NOW()
    ORDER BY a.appointment_date ASC
");
$stmt->execute([$userId]);
$userAppointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - MediCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .booking-form {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .appointment-card {
            border-left: 4px solid #667eea;
            transition: transform 0.3s ease;
        }
        .appointment-card:hover {
            transform: translateY(-2px);
        }
        .time-slot {
            background: #e9ecef;
            border-radius: 8px;
            padding: 10px;
            margin: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .time-slot:hover {
            background: #667eea;
            color: white;
        }
        .time-slot.selected {
            background: #667eea;
            color: white;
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
                <a class="nav-link" href="cart.php">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-danger">0</span>
                </a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Book an Appointment</h1>
                
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="row">
                    <!-- Booking Form -->
                    <div class="col-lg-8">
                        <div class="booking-form">
                            <h4 class="mb-4"><i class="fas fa-calendar-plus me-2"></i>Schedule Your Appointment</h4>
                            
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="appointment_date" class="form-label">Date *</label>
                                            <input type="date" class="form-control" id="appointment_date" name="appointment_date" 
                                                   min="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="appointment_time" class="form-label">Time *</label>
                                            <select class="form-select" id="appointment_time" name="appointment_time" required>
                                                <option value="">Select Time</option>
                                                <option value="09:00">9:00 AM</option>
                                                <option value="10:00">10:00 AM</option>
                                                <option value="11:00">11:00 AM</option>
                                                <option value="14:00">2:00 PM</option>
                                                <option value="15:00">3:00 PM</option>
                                                <option value="16:00">4:00 PM</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="doctor_id" class="form-label">Select Doctor *</label>
                                    <select class="form-select" id="doctor_id" name="doctor_id" required>
                                        <option value="">Choose a Doctor</option>
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?php echo $doctor['user_id']; ?>">
                                                Dr. <?php echo htmlspecialchars($doctor['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes (Optional)</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" 
                                              placeholder="Any specific concerns or symptoms you'd like to discuss..."></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-calendar-check me-2"></i>Book Appointment
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Your Appointments -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Your Appointments</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($userAppointments)): ?>
                                    <p class="text-muted">No upcoming appointments.</p>
                                <?php else: ?>
                                    <?php foreach ($userAppointments as $appointment): ?>
                                        <div class="card appointment-card mb-3">
                                            <div class="card-body">
                                                <h6 class="card-title">Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></h6>
                                                <p class="card-text text-muted mb-1">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <?php echo date('M j, Y g:i A', strtotime($appointment['appointment_date'])); ?>
                                                </p>
                                                <p class="card-text text-muted mb-0">
                                                    <i class="fas fa-envelope me-1"></i>
                                                    <?php echo htmlspecialchars($appointment['doctor_email']); ?>
                                                </p>
                                                <?php if ($appointment['notes']): ?>
                                                    <p class="card-text small mt-2">
                                                        <strong>Notes:</strong> <?php echo htmlspecialchars($appointment['notes']); ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <a href="customer/appointments.php" class="btn btn-outline-primary btn-sm">View All Appointments</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Available Doctors -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-user-md me-2"></i>Our Medical Team</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php foreach ($doctors as $doctor): ?>
                                        <div class="col-md-4 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                                                    <h6 class="card-title">Dr. <?php echo htmlspecialchars($doctor['name']); ?></h6>
                                                    <p class="card-text text-muted">General Practitioner</p>
                                                    <p class="card-text small">
                                                        <i class="fas fa-envelope me-1"></i>
                                                        <?php echo htmlspecialchars($doctor['email']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum date to today
        document.getElementById('appointment_date').min = new Date().toISOString().split('T')[0];
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const date = document.getElementById('appointment_date').value;
            const time = document.getElementById('appointment_time').value;
            const doctor = document.getElementById('doctor_id').value;
            
            if (!date || !time || !doctor) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            const selectedDateTime = new Date(date + ' ' + time);
            if (selectedDateTime <= new Date()) {
                e.preventDefault();
                alert('Please select a future date and time.');
                return false;
            }
        });
    </script>
</body>
</html> 