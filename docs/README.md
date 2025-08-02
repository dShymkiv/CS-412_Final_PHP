# MediCare E-commerce Platform

A comprehensive medical e-commerce platform with appointment booking system, built with PHP, MySQL, and modern web technologies.

## 🏗️ Project Structure

```
CS-415_JavaApplication/
├── 📁 public/                    # Public web files (web root)
│   ├── 📁 admin/                 # Admin dashboard
│   │   ├── dashboard.php
│   │   └── products.php
│   ├── 📁 customer/              # Customer portal
│   │   ├── dashboard.php
│   │   └── orders.php
│   ├── 📁 api/                   # API endpoints
│   │   ├── get_cart_count.php
│   │   ├── update_cart_item.php
│   │   └── remove_cart_item.php
│   ├── index.php                 # Homepage
│   ├── login.php                 # Login page
│   ├── register.php              # Registration page
│   ├── products.php              # Product catalog
│   ├── product.php               # Product details
│   ├── cart.php                  # Shopping cart
│   ├── appointments.php          # Appointment booking
│   ├── logout.php                # Logout handler
│   ├── add_to_cart.php           # Cart AJAX handler
│   └── .htaccess                 # URL rewriting & security
│
├── 📁 assets/                    # Static assets
│   ├── 📁 css/
│   │   └── style.css             # Main stylesheet
│   ├── 📁 js/
│   │   └── main.js               # Main JavaScript
│   └── 📁 images/                # Product images
│
├── 📁 config/                    # Configuration files
│   └── database.php              # Database connection
│
├── 📁 includes/                  # PHP includes
│   ├── 📁 auth/
│   │   └── auth_functions.php    # Authentication functions
│   └── 📁 helpers/
│       └── validation.php        # Validation helpers
│
├── 📁 controllers/               # Business logic
│   └── ProductController.php     # Product management
│
├── 📁 scripts/                   # Utility scripts
│   └── init_database.php         # Database initialization
│
├── 📁 docs/                      # Documentation
│   └── README.md                 # This file
│
├── 📁 src/                       # Legacy Java source code
├── 📁 mysql-connector-j-9.2.0/   # MySQL connector
├── .htaccess                     # Root URL rewriting
├── composer.json                 # PHP dependencies
└── .gitignore                    # Git ignore rules
```

## 🚀 Features

### E-commerce Features

- **Product Catalog**: Browse medical products with search and filtering
- **Shopping Cart**: Add, update, and remove items
- **Checkout Process**: Complete purchase with shipping calculation
- **Order Management**: Track order history and status
- **Stock Management**: Real-time inventory tracking

### Medical Features

- **Appointment Booking**: Schedule medical appointments
- **Patient Management**: Personal health records
- **Doctor Scheduling**: Manage doctor availability
- **Prescription Tracking**: Handle prescription medications

### User Management

- **Role-Based Access**: Admin, Customer, Doctor, Pharmacist roles
- **Secure Authentication**: Password hashing and session management
- **User Dashboards**: Role-specific interfaces

### Technical Features

- **Responsive Design**: Mobile-friendly interface
- **AJAX Integration**: Dynamic cart updates
- **Security**: SQL injection prevention, XSS protection
- **Performance**: Optimized database queries

## 🛠️ Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (for dependency management)

### Setup Instructions

1. **Clone the repository**

   ```bash
   git clone <repository-url>
   cd CS-415_JavaApplication
   ```

2. **Install dependencies**

   ```bash
   composer install
   ```

3. **Configure database**

   - Create a MySQL database
   - Update `config/database.php` with your credentials:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'medicare_db');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

4. **Initialize database**

   ```bash
   php scripts/init_database.php
   ```

5. **Configure web server**

   - Set document root to `public/` directory
   - Ensure mod_rewrite is enabled
   - Configure virtual host if needed

6. **Set permissions**
   ```bash
   chmod 755 public/
   chmod 644 public/.htaccess
   ```

## 🎯 Usage

### Demo Accounts

| Role       | Username    | Password    |
| ---------- | ----------- | ----------- |
| Admin      | admin       | admin123    |
| Customer   | customer    | customer123 |
| Doctor     | doctor1     | doctor123   |
| Pharmacist | pharmacist1 | pharma123   |

### Key Pages

- **Homepage**: `/public/index.php`
- **Product Catalog**: `/public/products.php`
- **Shopping Cart**: `/public/cart.php`
- **Appointments**: `/public/appointments.php`
- **Admin Dashboard**: `/public/admin/dashboard.php`
- **Customer Dashboard**: `/public/customer/dashboard.php`

## 🔧 Configuration

### Database Configuration

Edit `config/database.php` to set your database credentials and connection parameters.

### Security Settings

- Update CSRF tokens in authentication functions
- Configure session timeout in PHP settings
- Set up SSL certificates for production

### Email Configuration

Configure email settings for appointment notifications and order confirmations.

## 🧪 Testing

Run the test suite:

```bash
composer test
```

Run code analysis:

```bash
composer phpstan
```

Check code style:

```bash
composer cs
```

## 📊 Database Schema

### Core Tables

- `users` - User accounts and roles
- `products` - Product catalog
- `orders` - Customer orders
- `order_items` - Order line items
- `shopping_cart` - Shopping cart items
- `appointments` - Medical appointments
- `patients` - Patient records
- `payments` - Payment records

### Views

- `active_appointments` - Current appointments
- `payment_statistics` - Payment analytics
- `therapist_schedule` - Doctor schedules
- `patient_treatment_history` - Patient history

## 🔒 Security Features

- **Password Hashing**: bcrypt password encryption
- **SQL Injection Prevention**: Prepared statements
- **XSS Protection**: Input sanitization
- **CSRF Protection**: Token-based validation
- **Session Security**: Secure session management
- **File Upload Security**: Type and size validation

## 🚀 Deployment

### Production Checklist

- [ ] Enable HTTPS
- [ ] Configure error logging
- [ ] Set up database backups
- [ ] Optimize database queries
- [ ] Configure caching
- [ ] Set up monitoring
- [ ] Test all functionality

### Performance Optimization

- Enable OPcache
- Configure database connection pooling
- Implement CDN for static assets
- Optimize images
- Enable gzip compression

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:

- Create an issue in the repository
- Contact the development team
- Check the documentation

## 🔄 Version History

- **v1.0.0** - Initial release with basic e-commerce and medical features
- **v1.1.0** - Added role-based access control
- **v1.2.0** - Improved security and performance
- **v1.3.0** - Enhanced user interface and mobile responsiveness

---

**MediCare E-commerce Platform** - Providing quality healthcare products and services online.
