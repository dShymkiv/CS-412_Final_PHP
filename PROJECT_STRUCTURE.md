# MediCare E-commerce Platform - Project Structure

## 📁 Complete Directory Structure

```
CS-415_JavaApplication/
├── 📁 public/                           # 🌐 Public web files (web root)
│   ├── 📁 admin/                        # 👨‍💼 Admin dashboard
│   │   ├── dashboard.php                # Admin main dashboard
│   │   └── products.php                 # Product management interface
│   ├── 📁 customer/                     # 👤 Customer portal
│   │   ├── dashboard.php                # Customer main dashboard
│   │   └── orders.php                   # Order history and details
│   ├── 📁 api/                          # 🔌 API endpoints
│   │   ├── get_cart_count.php           # Get cart item count
│   │   ├── update_cart_item.php         # Update cart item quantity
│   │   └── remove_cart_item.php         # Remove item from cart
│   ├── index.php                        # 🏠 Homepage
│   ├── login.php                        # 🔐 Login page
│   ├── register.php                     # 📝 Registration page
│   ├── products.php                     # 🛍️ Product catalog
│   ├── product.php                      # 📦 Product details
│   ├── cart.php                         # 🛒 Shopping cart
│   ├── appointments.php                 # 📅 Appointment booking
│   ├── logout.php                       # 🚪 Logout handler
│   ├── add_to_cart.php                  # ➕ Cart AJAX handler
│   ├── 404.php                          # ❌ Error page
│   └── .htaccess                        # 🔧 URL rewriting & security
│
├── 📁 assets/                           # 🎨 Static assets
│   ├── 📁 css/
│   │   └── style.css                    # Main stylesheet with custom design
│   ├── 📁 js/
│   │   └── main.js                      # Main JavaScript with all interactions
│   └── 📁 images/                       # 🖼️ Product images (to be added)
│
├── 📁 config/                           # ⚙️ Configuration files
│   └── database.php                     # Database connection and setup
│
├── 📁 includes/                         # 📚 PHP includes
│   ├── 📁 auth/
│   │   └── auth_functions.php           # Authentication and authorization
│   └── 📁 helpers/
│       └── validation.php               # Input validation helpers
│
├── 📁 controllers/                      # 🎮 Business logic
│   └── ProductController.php            # Product management controller
│
├── 📁 scripts/                          # 🔧 Utility scripts
│   └── init_database.php                # Database initialization
│
├── 📁 docs/                             # 📖 Documentation
│   └── README.md                        # Main project documentation
│
├── 📁 src/                              # ☕ Legacy Java source code
├── 📁 mysql-connector-j-9.2.0/          # 🗄️ MySQL connector library
├── .htaccess                            # 🔧 Root URL rewriting
├── composer.json                        # 📦 PHP dependencies
├── .gitignore                           # 🚫 Git ignore rules
└── PROJECT_STRUCTURE.md                 # 📋 This file
```

## 🏗️ Architecture Overview

### Frontend Structure (`public/`)

- **User-facing pages**: All HTML/PHP files that users interact with
- **Role-based dashboards**: Separate interfaces for different user types
- **API endpoints**: AJAX handlers for dynamic functionality
- **Security**: .htaccess for URL rewriting and access control

### Backend Structure

- **Configuration**: Database and application settings
- **Includes**: Reusable PHP functions and helpers
- **Controllers**: Business logic and data processing
- **Assets**: CSS, JavaScript, and images

### Security Features

- **Public directory**: Only web-accessible files in `public/`
- **Includes protection**: Backend files outside web root
- **URL rewriting**: Clean URLs and security headers
- **Input validation**: Comprehensive validation system

## 📋 File Descriptions

### Core Application Files

#### Public Pages (`public/`)

| File               | Purpose              | Features                                  |
| ------------------ | -------------------- | ----------------------------------------- |
| `index.php`        | Homepage             | Hero section, featured products, services |
| `login.php`        | User authentication  | Role-based login, session management      |
| `register.php`     | User registration    | Multi-role registration, validation       |
| `products.php`     | Product catalog      | Search, filter, sort, pagination          |
| `product.php`      | Product details      | Detailed view, related products           |
| `cart.php`         | Shopping cart        | Add/remove items, checkout process        |
| `appointments.php` | Medical appointments | Booking system, doctor selection          |
| `404.php`          | Error handling       | Custom 404 page with navigation           |

#### Admin Interface (`public/admin/`)

| File            | Purpose            | Features                            |
| --------------- | ------------------ | ----------------------------------- |
| `dashboard.php` | Admin dashboard    | Statistics, quick actions, overview |
| `products.php`  | Product management | CRUD operations, inventory tracking |

#### Customer Interface (`public/customer/`)

| File            | Purpose            | Features                         |
| --------------- | ------------------ | -------------------------------- |
| `dashboard.php` | Customer dashboard | Personal stats, quick actions    |
| `orders.php`    | Order management   | Order history, details, tracking |

#### API Endpoints (`public/api/`)

| File                   | Purpose      | Features                     |
| ---------------------- | ------------ | ---------------------------- |
| `get_cart_count.php`   | Cart count   | Real-time cart updates       |
| `update_cart_item.php` | Update cart  | Quantity changes, validation |
| `remove_cart_item.php` | Remove items | Cart item deletion           |

### Backend Files

#### Configuration (`config/`)

| File           | Purpose        | Features                           |
| -------------- | -------------- | ---------------------------------- |
| `database.php` | Database setup | Connection, initialization, tables |

#### Includes (`includes/`)

| File                      | Purpose          | Features                      |
| ------------------------- | ---------------- | ----------------------------- |
| `auth/auth_functions.php` | Authentication   | Login, roles, security        |
| `helpers/validation.php`  | Input validation | Form validation, sanitization |

#### Controllers (`controllers/`)

| File                    | Purpose       | Features                        |
| ----------------------- | ------------- | ------------------------------- |
| `ProductController.php` | Product logic | CRUD operations, business rules |

#### Assets (`assets/`)

| File            | Purpose       | Features                         |
| --------------- | ------------- | -------------------------------- |
| `css/style.css` | Styling       | Custom design, responsive layout |
| `js/main.js`    | Interactivity | AJAX, forms, animations          |

#### Scripts (`scripts/`)

| File                | Purpose        | Features                    |
| ------------------- | -------------- | --------------------------- |
| `init_database.php` | Database setup | Table creation, sample data |

## 🔧 Configuration Files

### Web Server Configuration

- **`.htaccess` (root)**: Redirects to public directory, security headers
- **`.htaccess` (public)**: URL rewriting, compression, caching

### Dependency Management

- **`composer.json`**: PHP dependencies, autoloading, scripts

### Version Control

- **`.gitignore`**: Excludes sensitive and generated files

## 🚀 Deployment Structure

### Production Setup

```
Web Server Root/
├── public/              # Document root
│   ├── index.php        # Entry point
│   ├── .htaccess        # URL rewriting
│   └── ...              # All public files
├── config/              # Configuration (outside web root)
├── includes/            # PHP includes (outside web root)
├── controllers/         # Business logic (outside web root)
├── assets/              # Static files (outside web root)
└── scripts/             # Utilities (outside web root)
```

### Security Benefits

- **Separation of concerns**: Public vs. private files
- **Access control**: Sensitive files outside web root
- **Clean URLs**: User-friendly URLs via rewriting
- **Performance**: Optimized asset delivery

## 📊 Database Structure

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

## 🎯 Key Features by Directory

### E-commerce Features

- **Product Management**: `controllers/ProductController.php`
- **Shopping Cart**: `public/cart.php`, `public/api/`
- **Order Processing**: `public/customer/orders.php`
- **Admin Interface**: `public/admin/`

### Medical Features

- **Appointment Booking**: `public/appointments.php`
- **Patient Management**: Integrated with user system
- **Role-based Access**: `includes/auth/auth_functions.php`

### Technical Features

- **Security**: Multiple layers of protection
- **Validation**: Comprehensive input validation
- **Responsive Design**: Mobile-friendly interface
- **Performance**: Optimized assets and caching

## 🔄 Development Workflow

### Adding New Features

1. **Backend Logic**: Add to `controllers/` or `includes/`
2. **Frontend Interface**: Add to `public/` directory
3. **API Endpoints**: Add to `public/api/` for AJAX
4. **Styling**: Update `assets/css/style.css`
5. **Interactivity**: Update `assets/js/main.js`

### File Organization Principles

- **Separation of concerns**: Logic, presentation, data
- **Security first**: Sensitive files outside web root
- **Maintainability**: Clear structure and naming
- **Scalability**: Modular design for easy expansion

---

This structure provides a professional, secure, and maintainable foundation for the MediCare e-commerce platform.
