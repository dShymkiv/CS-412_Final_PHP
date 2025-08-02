<?php
/**
 * Validation Helper Functions
 * Provides various validation utilities for form inputs and data
 */

/**
 * Validate email address
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (basic validation)
 */
function validatePhone($phone) {
    // Remove all non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Check if it's a valid length (7-15 digits)
    return strlen($phone) >= 7 && strlen($phone) <= 15;
}

/**
 * Validate date format
 */
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate future date
 */
function validateFutureDate($date, $format = 'Y-m-d') {
    if (!validateDate($date, $format)) {
        return false;
    }
    
    $inputDate = DateTime::createFromFormat($format, $date);
    $today = new DateTime();
    
    return $inputDate > $today;
}

/**
 * Validate price (positive number with up to 2 decimal places)
 */
function validatePrice($price) {
    return is_numeric($price) && $price >= 0 && preg_match('/^\d+(\.\d{1,2})?$/', $price);
}

/**
 * Validate quantity (positive integer)
 */
function validateQuantity($quantity) {
    return is_numeric($quantity) && $quantity > 0 && floor($quantity) == $quantity;
}

/**
 * Validate username (alphanumeric, 3-20 characters)
 */
function validateUsername($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

/**
 * Validate insurance number (alphanumeric, 8-15 characters)
 */
function validateInsuranceNumber($insuranceNumber) {
    return preg_match('/^[A-Z0-9]{8,15}$/', strtoupper($insuranceNumber));
}

/**
 * Validate required field
 */
function validateRequired($value) {
    return !empty(trim($value));
}

/**
 * Validate minimum length
 */
function validateMinLength($value, $minLength) {
    return strlen(trim($value)) >= $minLength;
}

/**
 * Validate maximum length
 */
function validateMaxLength($value, $maxLength) {
    return strlen(trim($value)) <= $maxLength;
}

/**
 * Validate string length range
 */
function validateLength($value, $minLength, $maxLength) {
    $length = strlen(trim($value));
    return $length >= $minLength && $length <= $maxLength;
}

/**
 * Validate numeric range
 */
function validateRange($value, $min, $max) {
    return is_numeric($value) && $value >= $min && $value <= $max;
}

/**
 * Validate file upload
 */
function validateFileUpload($file, $allowedTypes = [], $maxSize = 5242880) {
    $errors = [];
    
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload failed';
        return $errors;
    }
    
    if ($file['size'] > $maxSize) {
        $errors[] = 'File size exceeds maximum allowed size';
    }
    
    if (!empty($allowedTypes)) {
        $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = 'File type not allowed';
        }
    }
    
    return $errors;
}

/**
 * Validate appointment time (not in the past)
 */
function validateAppointmentTime($dateTime) {
    $appointmentTime = new DateTime($dateTime);
    $now = new DateTime();
    
    return $appointmentTime > $now;
}

/**
 * Validate appointment availability
 */
function validateAppointmentAvailability($dateTime, $doctorId, $pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments 
                          WHERE appointment_date = ? AND doctor_id = ? AND status != 'CANCELLED'");
    $stmt->execute([$dateTime, $doctorId]);
    $count = $stmt->fetchColumn();
    
    // Assume maximum 1 appointment per hour per doctor
    return $count < 1;
}

/**
 * Validate stock availability
 */
function validateStockAvailability($productId, $quantity, $pdo) {
    $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE product_id = ?");
    $stmt->execute([$productId]);
    $stock = $stmt->fetchColumn();
    
    return $stock >= $quantity;
}

/**
 * Sanitize and validate form data
 */
function sanitizeAndValidate($data, $rules) {
    $sanitized = [];
    $errors = [];
    
    foreach ($rules as $field => $rule) {
        $value = $data[$field] ?? '';
        
        // Sanitize input
        $sanitized[$field] = sanitizeInput($value);
        
        // Apply validation rules
        foreach ($rule as $validation => $params) {
            $isValid = true;
            
            switch ($validation) {
                case 'required':
                    if (!validateRequired($sanitized[$field])) {
                        $errors[$field][] = ucfirst($field) . ' is required';
                        $isValid = false;
                    }
                    break;
                    
                case 'email':
                    if (!empty($sanitized[$field]) && !validateEmail($sanitized[$field])) {
                        $errors[$field][] = 'Invalid email format';
                        $isValid = false;
                    }
                    break;
                    
                case 'phone':
                    if (!empty($sanitized[$field]) && !validatePhone($sanitized[$field])) {
                        $errors[$field][] = 'Invalid phone number';
                        $isValid = false;
                    }
                    break;
                    
                case 'min_length':
                    if (!validateMinLength($sanitized[$field], $params)) {
                        $errors[$field][] = ucfirst($field) . ' must be at least ' . $params . ' characters';
                        $isValid = false;
                    }
                    break;
                    
                case 'max_length':
                    if (!validateMaxLength($sanitized[$field], $params)) {
                        $errors[$field][] = ucfirst($field) . ' must not exceed ' . $params . ' characters';
                        $isValid = false;
                    }
                    break;
                    
                case 'price':
                    if (!empty($sanitized[$field]) && !validatePrice($sanitized[$field])) {
                        $errors[$field][] = 'Invalid price format';
                        $isValid = false;
                    }
                    break;
                    
                case 'quantity':
                    if (!empty($sanitized[$field]) && !validateQuantity($sanitized[$field])) {
                        $errors[$field][] = 'Quantity must be a positive integer';
                        $isValid = false;
                    }
                    break;
            }
            
            if (!$isValid) {
                break; // Stop validation for this field if one rule fails
            }
        }
    }
    
    return [
        'sanitized' => $sanitized,
        'errors' => $errors
    ];
}

/**
 * Format validation errors for display
 */
function formatValidationErrors($errors) {
    $formatted = [];
    
    foreach ($errors as $field => $fieldErrors) {
        $formatted[$field] = implode(', ', $fieldErrors);
    }
    
    return $formatted;
}
?> 