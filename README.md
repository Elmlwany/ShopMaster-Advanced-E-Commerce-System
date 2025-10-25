# ShopMaster - Advanced E-Commerce System

A complete e-commerce solution built with PHP native, featuring a modern responsive design and comprehensive functionality.

## Features

### Frontend (Client-Facing)
- **Homepage** - Featured products showcase
- **Product Catalog** - Search, filter, and sort products
- **Product Details** - Detailed product pages with add to cart
- **Shopping Cart** - Session-based cart with coupon and shipping integration
- **Checkout** - Secure checkout process
- **User Authentication** - Login/Register with JWT tokens
- **User Dashboard** - Profile management and order history
- **Order Tracking** - View order details and status

### Backend (Admin & API)
- **JWT Authentication** - Secure token-based authentication
- **RESTful API** - Complete API for all operations
- **Admin Dashboard** - Comprehensive admin panel
- **Product Management** - CRUD operations for products
- **Order Management** - Process and track orders
- **Coupon System** - Discount code management
- **Shipping Management** - Multiple shipping options
- **User Management** - Customer account management

### Key Features
- **Responsive Design** - Mobile-first Bootstrap 5 design
- **Real-time Cart** - AJAX-powered cart management
- **Coupon System** - Percentage and fixed amount discounts
- **Shipping Integration** - Multiple shipping methods with cost calculation
- **Session Management** - Guest cart syncs after login
- **Professional UI** - Modern, clean, and user-friendly interface

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone or Download** the project to your web server directory

2. **Database Setup**
   ```sql
   -- Import the database schema
   mysql -u root -p < database/schema.sql
   ```

3. **Configure Database**
   - Edit `config/database.php`
   - Update database credentials:
     ```php
     private $host = 'localhost';
     private $db_name = 'shopmaster';
     private $username = 'root';
     private $password = '';
     ```

4. **Set Permissions**
   ```bash
   chmod 755 assets/
   chmod 755 assets/images/
   ```

5. **Access the Application**
   - Open your browser and navigate to the project directory
   - Default admin credentials:
     - Email: admin@shopmaster.com
     - Password: admin123

## Project Structure

```
ShopMaster/
├── api/                    # API endpoints
│   ├── auth/              # Authentication endpoints
│   ├── products/          # Product management
│   ├── cart/              # Cart operations
│   └── ...
├── assets/                # Static assets
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── images/            # Product images
├── config/                # Configuration files
│   ├── database.php       # Database configuration
│   └── jwt.php           # JWT configuration
├── database/              # Database files
│   └── schema.sql         # Database schema
├── includes/              # Shared includes
│   ├── functions.php      # Helper functions
│   └── layout.php         # Main layout template
├── pages/                 # Frontend pages
│   ├── admin/             # Admin pages
│   ├── home.php           # Homepage
│   ├── products.php       # Product listing
│   ├── cart.php           # Shopping cart
│   └── ...
└── index.php              # Main entry point
```

## API Endpoints

### Authentication
- `POST /api/login` - User login
- `POST /api/register` - User registration
- `POST /api/logout` - User logout

### Products
- `GET /api/products` - List products (with pagination, search, filters)
- `GET /api/products/{id}` - Get product details
- `POST /api/products` - Create product (admin)
- `PUT /api/products/{id}` - Update product (admin)
- `DELETE /api/products/{id}` - Delete product (admin)

### Cart
- `GET /api/cart` - Get cart contents
- `POST /api/cart/add` - Add item to cart
- `DELETE /api/cart/remove` - Remove item from cart
- `POST /api/cart/apply-coupon` - Apply coupon code
- `POST /api/cart/set-shipping` - Set shipping method

### Orders
- `GET /api/orders` - Get user orders
- `POST /api/orders` - Create new order

### Admin
- `GET /api/users` - List users (admin)
- `GET /api/categories` - List categories
- `GET /api/coupons` - List coupons
- `GET /api/shipping` - List shipping methods

## Database Schema

### Core Tables
- **users** - User accounts and authentication
- **products** - Product catalog
- **categories** - Product categories
- **orders** - Customer orders
- **order_items** - Order line items
- **carts** - Shopping carts
- **cart_items** - Cart line items
- **coupons** - Discount coupons
- **shipping_methods** - Shipping options

## Customization

### Adding New Features
1. Create API endpoints in the `api/` directory
2. Add frontend pages in the `pages/` directory
3. Update the main router in `index.php`
4. Add new database tables as needed

### Styling
- Main stylesheet: `assets/css/style.css`
- Uses Bootstrap 5 with custom CSS variables
- Responsive design with mobile-first approach

### Configuration
- Database settings: `config/database.php`
- JWT settings: `config/jwt.php`
- Application functions: `includes/functions.php`

## Security Features

- **JWT Authentication** - Secure token-based authentication
- **Password Hashing** - Bcrypt password hashing
- **Input Sanitization** - XSS protection
- **SQL Injection Prevention** - Prepared statements
- **CSRF Protection** - Form token validation

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+



---
ShopMaster - Your complete e-commerce solution! 🛒

