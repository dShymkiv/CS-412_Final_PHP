# MediCare Database Schema Documentation

## 📊 Overview

The MediCare E-commerce Platform uses a comprehensive MySQL database schema that supports both e-commerce functionality and medical appointment booking. The database is designed with proper normalization, foreign key relationships, and performance optimization.

## 🏗️ Database Structure

### Core Tables

#### 1. **users** - User Management

```sql
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('ADMIN', 'CUSTOMER', 'DOCTOR', 'PHARMACIST') NOT NULL DEFAULT 'CUSTOMER',
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);
```

**Purpose**: Stores all user accounts with role-based access control.

**Key Features**:

- Role-based authentication (Admin, Customer, Doctor, Pharmacist)
- Secure password hashing
- Account status tracking
- Audit timestamps

#### 2. **patients** - Patient Records

```sql
CREATE TABLE patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    insurance_number VARCHAR(20),
    phone VARCHAR(20),
    email VARCHAR(100),
    date_of_birth DATE,
    gender ENUM('MALE', 'FEMALE', 'OTHER'),
    emergency_contact VARCHAR(100),
    emergency_phone VARCHAR(20),
    medical_history TEXT,
    allergies TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Purpose**: Stores patient medical information linked to user accounts.

**Key Features**:

- Links to user accounts
- Medical history tracking
- Insurance information
- Emergency contacts

#### 3. **products** - E-commerce Catalog

```sql
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    category ENUM('MEDICATION', 'MEDICAL_SUPPLIES', 'EQUIPMENT', 'VITAMINS') NOT NULL,
    requires_prescription BOOLEAN DEFAULT FALSE,
    image_url VARCHAR(255),
    sku VARCHAR(50) UNIQUE,
    manufacturer VARCHAR(100),
    expiry_date DATE,
    weight DECIMAL(8,2),
    dimensions VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE
);
```

**Purpose**: Product catalog for medical supplies and equipment.

**Key Features**:

- Product categorization
- Prescription requirement tracking
- Inventory management
- SKU tracking

#### 4. **orders** - Customer Orders

```sql
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0.00,
    shipping_amount DECIMAL(10,2) DEFAULT 0.00,
    order_status ENUM('PENDING', 'CONFIRMED', 'PROCESSING', 'SHIPPED', 'DELIVERED', 'CANCELLED') DEFAULT 'PENDING',
    shipping_address TEXT NOT NULL,
    billing_address TEXT,
    payment_status ENUM('PENDING', 'PAID', 'FAILED', 'REFUNDED') DEFAULT 'PENDING',
    payment_method VARCHAR(50),
    notes TEXT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    shipped_date TIMESTAMP NULL,
    delivered_date TIMESTAMP NULL
);
```

**Purpose**: Tracks customer orders and their status.

**Key Features**:

- Order status tracking
- Payment status management
- Shipping information
- Order history

#### 5. **order_items** - Order Line Items

```sql
CREATE TABLE order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    product_name VARCHAR(100) NOT NULL
);
```

**Purpose**: Individual items within orders.

**Key Features**:

- Links orders to products
- Price tracking at time of purchase
- Quantity management

#### 6. **shopping_cart** - Shopping Cart

```sql
CREATE TABLE shopping_cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Purpose**: User shopping cart items.

**Key Features**:

- Session-based cart management
- Quantity tracking
- User-specific carts

#### 7. **appointments** - Medical Appointments

```sql
CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_date DATETIME NOT NULL,
    patient_id INT,
    doctor_id INT,
    created_by INT NOT NULL,
    status ENUM('SCHEDULED', 'CONFIRMED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED', 'NO_SHOW') DEFAULT 'SCHEDULED',
    appointment_type ENUM('CONSULTATION', 'FOLLOW_UP', 'EMERGENCY', 'ROUTINE') DEFAULT 'CONSULTATION',
    notes TEXT,
    symptoms TEXT,
    diagnosis TEXT,
    treatment_plan TEXT,
    duration_minutes INT DEFAULT 30,
    room_number VARCHAR(10)
);
```

**Purpose**: Medical appointment scheduling and management.

**Key Features**:

- Appointment scheduling
- Status tracking
- Medical notes
- Room assignment

#### 8. **payments** - Payment Records

```sql
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10,2) NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_status ENUM('PENDING', 'COMPLETED', 'FAILED', 'REFUNDED') DEFAULT 'PENDING',
    payment_method ENUM('CREDIT_CARD', 'DEBIT_CARD', 'CASH', 'INSURANCE', 'ONLINE') NOT NULL,
    transaction_id VARCHAR(100),
    appointment_id INT,
    order_id INT,
    patient_id INT,
    customer_id INT,
    notes TEXT
);
```

**Purpose**: Tracks all payments for orders and appointments.

**Key Features**:

- Multiple payment methods
- Transaction tracking
- Links to orders and appointments

#### 9. **treatment_records** - Medical Treatment History

```sql
CREATE TABLE treatment_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT,
    patient_id INT,
    doctor_id INT,
    treatment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    treatment_type VARCHAR(100),
    treatment_details TEXT,
    medications_prescribed TEXT,
    dosage_instructions TEXT,
    follow_up_date DATE,
    next_appointment_date DATETIME,
    notes TEXT
);
```

**Purpose**: Medical treatment documentation and history.

**Key Features**:

- Treatment documentation
- Medication tracking
- Follow-up scheduling

### Extended Tables

#### E-commerce Extensions

- **product_reviews** - Product reviews and ratings
- **wishlist** - User wishlist items
- **shipping_methods** - Available shipping options
- **discount_coupons** - Promotional codes and discounts

#### Medical Extensions

- **prescription_requests** - Prescription medication requests
- **insurance_providers** - Insurance company information
- **patient_insurance** - Patient insurance coverage
- **medical_certificates** - Medical certificates and documents

#### System Extensions

- **notifications** - User notification system
- **audit_log** - System audit trail

## 🔗 Relationships

### Primary Relationships

1. **users** ↔ **patients** (One-to-One)

   - A user can have one patient record
   - Patient records are optional

2. **users** ↔ **orders** (One-to-Many)

   - A user can have multiple orders
   - Each order belongs to one user

3. **orders** ↔ **order_items** (One-to-Many)

   - An order can have multiple items
   - Each item belongs to one order

4. **products** ↔ **order_items** (One-to-Many)

   - A product can be in multiple orders
   - Each order item references one product

5. **users** ↔ **appointments** (One-to-Many)

   - A user can have multiple appointments
   - Each appointment has a patient and doctor

6. **patients** ↔ **treatment_records** (One-to-Many)
   - A patient can have multiple treatment records
   - Each treatment record belongs to one patient

### Foreign Key Constraints

All relationships are enforced with foreign key constraints to maintain data integrity:

```sql
FOREIGN KEY (customer_id) REFERENCES users(user_id) ON DELETE CASCADE
FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE SET NULL
FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT
```

## 📈 Views for Reporting

### 1. **active_appointments**

Shows all scheduled, confirmed, and in-progress appointments.

### 2. **payment_statistics**

Aggregates payment data by date and method.

### 3. **therapist_schedule**

Shows doctor schedules and appointments.

### 4. **patient_treatment_history**

Complete treatment history for patients.

### 5. **product_reviews_summary**

Aggregated product review statistics.

### 6. **patient_insurance_summary**

Patient insurance coverage information.

### 7. **prescription_requests_summary**

Prescription request status and details.

## ⚡ Performance Optimization

### Indexes

The database includes comprehensive indexing for optimal performance:

```sql
-- User lookups
INDEX idx_username (username)
INDEX idx_email (email)
INDEX idx_role (role)

-- Product searches
INDEX idx_category (category)
INDEX idx_price (price)
INDEX idx_stock (stock_quantity)

-- Order tracking
INDEX idx_customer_id (customer_id)
INDEX idx_order_number (order_number)
INDEX idx_status (order_status)

-- Appointment scheduling
INDEX idx_appointment_date (appointment_date)
INDEX idx_doctor_id (doctor_id)
INDEX idx_patient_id (patient_id)
```

### Composite Indexes

```sql
-- Multi-column indexes for complex queries
CREATE INDEX idx_orders_customer_date ON orders(customer_id, order_date);
CREATE INDEX idx_appointments_doctor_date ON appointments(doctor_id, appointment_date);
CREATE INDEX idx_products_category_price ON products(category, price);
```

## 🔄 Triggers

### Order Total Calculation

Automatically updates order totals when items are added, modified, or removed:

```sql
CREATE TRIGGER update_order_total_insert
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    UPDATE orders
    SET total_amount = (SELECT SUM(total_price) FROM order_items WHERE order_id = NEW.order_id)
    WHERE order_id = NEW.order_id;
END
```

### Notification Triggers

Automatically creates notifications for:

- Order status changes
- Appointment scheduling
- Payment completion

## 🔒 Security Features

### Data Integrity

- **Foreign Key Constraints**: Ensures referential integrity
- **Check Constraints**: Validates data ranges (e.g., ratings 1-5)
- **Unique Constraints**: Prevents duplicate entries
- **NOT NULL Constraints**: Ensures required data

### Audit Trail

- **audit_log table**: Tracks all important system changes
- **Timestamps**: All tables include created_at/updated_at
- **User tracking**: All actions are linked to user accounts

## 📊 Sample Data

The database includes comprehensive sample data:

### Users

- Admin account (admin/admin123)
- Customer accounts
- Doctor accounts
- Pharmacist accounts

### Products

- Medications (Aspirin, Ibuprofen)
- Medical equipment (Blood pressure monitor, Thermometer)
- Medical supplies (Bandages, Masks)
- Vitamins and supplements

### Appointments

- Sample appointments with different statuses
- Various appointment types

### Orders

- Sample orders with different statuses
- Order items with pricing

## 🚀 Usage Instructions

### 1. Initial Setup

```bash
# Run the main database creation script
mysql -u username -p database_name < scripts/create_tables.sql

# Run additional tables script
mysql -u username -p database_name < scripts/additional_tables.sql
```

### 2. PHP Integration

```php
// Use the database connection from config/database.php
require_once 'config/database.php';
$pdo = getDBConnection();

// Example query
$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ?");
$stmt->execute(['MEDICATION']);
$products = $stmt->fetchAll();
```

### 3. Database Updates

Use the update script for existing databases:

```bash
php scripts/update_database.php
```

## 🔧 Maintenance

### Regular Tasks

1. **Backup**: Daily database backups
2. **Index Maintenance**: Regular index optimization
3. **Data Archiving**: Archive old records
4. **Performance Monitoring**: Monitor query performance

### Monitoring Queries

```sql
-- Check table sizes
SELECT
    table_name,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.tables
WHERE table_schema = 'your_database_name';

-- Check slow queries
SHOW PROCESSLIST;

-- Check table statistics
SHOW TABLE STATUS;
```

## 📝 Schema Evolution

### Version History

- **v1.0**: Initial schema with core tables
- **v1.1**: Added e-commerce extensions
- **v1.2**: Added medical extensions
- **v1.3**: Added system extensions and audit logging

### Migration Strategy

1. **Backup**: Always backup before schema changes
2. **Test**: Test migrations in development environment
3. **Rollback**: Maintain rollback scripts
4. **Documentation**: Update documentation with changes

---

This database schema provides a robust foundation for the MediCare E-commerce Platform, supporting both commercial and medical functionality with proper data integrity, performance optimization, and security measures.
