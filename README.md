# 🛒 KrinGo - E-Commerce Platform

**A comprehensive e-commerce platform for selling fresh fruits, quality food, and refreshing drinks with Indonesian localization.**

## 📋 Table of Contents
- [📖 About](#about)
- [🚀 Features](#features)
- [📁 Structure](#structure)
- [🔑 Admin Access](#admin-access)
- [🛠️ Installation](#installation)
- [🔐 Security](#security)
- [📞 Contact](#contact)

## 📖 About KrinGo

KrinGo is a modern e-commerce solution designed to connect Indonesian farmers and food sellers with customers seeking fresh, quality products. The platform combines traditional market values with modern technology to create a seamless shopping experience.

**Target Audience:**
- 🥭 Farmers selling fresh produce
- 🍴 Food vendors with quality products
- 🥤 Beverage makers with refreshing drinks
- 👥 Customers seeking authentic Indonesian products

**Technology Stack:**
- **Backend:** PHP with PDO/MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Database:** MySQL with comprehensive e-commerce schema
- **Features:** Session management, AJAX-powered cart, user roles (Customer/Seller)

## 🚀 Key Features

### For Customers 👥
- **Product Discovery:** Browse by category or search
- **Shopping Cart:** Add/remove items with real-time updates
- **User Profiles:** Manage orders and personal information
- **Secure Checkout:** Safe payment processing integration
- **Order Tracking:** Monitor order status and delivery

### For Sellers 🏪
- **Product Management:** Add/edit products with images
- **Inventory Control:** Track stock levels in real-time
- **Sales Analytics:** Monitor performance and revenue
- **Customer Management:** View and manage customer relationships
- **Dashboard Overview:** Complete seller control panel

### Platform Benefits 🌟
- **Indonesian Localization:** Full Rupiah currency support
- **Multi-User System:** Separate customer and seller accounts
- **Mobile Responsive:** Works on all devices
- **Secure Authentication:** Password-protected accounts
- **Real-Time Updates:** Live cart and inventory management

## 📁 Project Structure

```
store/
├── 📄 index.php              # Main shopping page
├── 📄 home.php              # Homepage with featured products
├── 📄 login.html             # User login page
├── 📄 register.html           # User registration page
├── 📄 .htaccess            # Server configuration
├── 📄 README.md             # This documentation
│
├── 📁 public/               # Web-accessible files
│   ├── 📁 css/               # Stylesheets
│   │   ├── 📄 styles.css      # Main styles
│   │   ├── 📄 home.css       # Homepage styles
│   │   └── 📄 auth.css       # Authentication styles
│   ├── 📁 js/                # JavaScript files
│   │   ├── 📄 script.js       # Main scripts
│   │   ├── 📄 home.js        # Homepage scripts
│   │   └── 📄 auth.js        # Authentication scripts
│   ├── 📁 images/            # Image assets
│   │   └── 📄 image_icon.png   # KrinGo logo
│   ├── 📄 uploads/           # User uploads
│   │   └── 📁 products/      # Product images
│   └── 📄 home.php           # Homepage with database integration
│
├── 📁 app/                  # PHP application logic
│   ├── 📁 config/             # Configuration files
│   │   ├── 📄 database.php     # Database connection
│   │   ├── 📄 setup_database.php # Database setup script
│   │   └── 📄 kringo_database.sql # SQL schema
│   ├── 📄 login.php           # Login processing
│   ├── 📄 register.php        # Registration processing
│   ├── 📄 logout.php          # User logout
│   ├── 📄 cart.php            # Shopping cart functionality
│   ├── 📄 products.php        # Product management API
│   ├── 📄 profile.php         # User profile management
│   └── 📄 seller_dashboard.php # Seller dashboard
│
└── 📁 README_STRUCTURE.txt      # Legacy structure documentation
```

## 🔑 Admin Access

### Default Credentials
- **Username:** `admin`
- **Password:** `admin123`

<details>
<summary>🔒 Click to reveal admin credentials</summary>

```php
// Default Admin Login
Username: admin
Password: admin123
```

</details>

### Admin Features
- **User Management:** View all registered users
- **Product Oversight:** Monitor all marketplace listings
- **Sales Analytics:** Comprehensive platform statistics
- **System Configuration:** Manage platform settings
- **Security Oversight:** Monitor user activities

### Security Note
**⚠️ Important:** Change default admin credentials immediately after first login for security purposes.

## 🛠️ Installation Guide

### Prerequisites
- 🐧 **Web Server:** Apache or Nginx
- 🐘 **PHP:** Version 7.4 or higher
- 🗄️ **Database:** MySQL 5.7 or higher
- 📁 **File Permissions:** Write access to uploads directory

### Setup Steps

1. **Download & Extract**
   ```bash
   # Extract to your web directory
   unzip kringo-ecommerce.zip -d /var/www/html/kringo
   ```

2. **Database Setup**
   ```bash
   # Import database schema
   mysql -u root -p kringo < app/config/kringo_database.sql

   # Or run setup script
   # Visit: http://your-domain.com/app/config/setup_database.php
   ```

3. **Configure Database**
   ```php
   // Edit app/config/database.php
   private $host = "localhost";
   private $db_name = "kringo_db";
   private $username = "root";
   private $password = "your_password";
   ```

4. **Set Permissions**
   ```bash
   chmod 755 -R /var/www/html/kringo
   chmod 777 -R /var/www/html/kringo/public/uploads
   ```

5. **Access Application**
   - **Homepage:** `http://your-domain.com/`
   - **Admin Login:** `http://your-domain.com/login.html`

## 🔐 Security Features

- **Password Protection:** Bcrypt password hashing
- **Session Management:** Secure user sessions
- **SQL Injection Prevention:** Prepared statements throughout
- **XSS Protection:** Input sanitization and output escaping
- **CSRF Protection:** Form token validation
- **File Upload Security:** Type and size restrictions
- **User Role Separation:** Customer vs Seller access control

## 💰 Payment Integration

The platform is designed to integrate with popular Indonesian payment gateways:
- **Midtrans:** Leading Indonesian payment processor
- **DOKU:** Digital payment solutions
- **OVO:** Electronic money transfers
- **Bank Transfer:** Traditional banking options

## 🌐 API Endpoints

### Customer APIs
- `POST /app/login.php` - User authentication
- `POST /app/register.php` - User registration
- `GET /app/products.php` - Product listing
- `POST /app/cart.php` - Cart management

### Seller APIs
- `GET /app/seller_dashboard.php` - Dashboard data
- `POST /app/products.php` - Product CRUD operations
- `GET /app/profile.php` - Profile management

## 📊 User Roles

### 👥 Customer
- Browse and search products
- Add items to shopping cart
- Complete purchases
- View order history
- Manage profile information

### 🏪 Seller
- List and manage products
- Track inventory levels
- Process orders
- View sales analytics
- Manage store information

### 👤 Administrator
- User account management
- Platform oversight
- System configuration
- Security monitoring
- Comprehensive reporting

## 🎨 Customization Options

### Branding
- **Logo:** Replace `public/images/image_icon.png`
- **Colors:** Modify CSS variables in `public/css/styles.css`
- **Typography:** Update font family in main stylesheet

### Features
- **Categories:** Add custom product categories via database
- **Payment:** Integrate preferred payment gateways
- **Shipping:** Configure delivery zones and rates
- **Notifications:** Set up email notifications

## 📞 Support

### Technical Support
- **Email:** okri.nul22@gmail.com
- **Phone:** +62 823-8521-8649
- **GitHub:** https://github.com/okrinul22

### Business Inquiries
- **Partnerships:** For seller partnerships
- **Customization:** For platform modifications
- **Training:** For staff and user training

## 📄 License

This project is open-source and available under the [MIT License](LICENSE). Feel free to modify and distribute according to your needs.

## 🚀 Getting Started

1. **Explore Products:** Browse the marketplace to discover quality Indonesian products
2. **Create Account:** Register as customer or seller
3. **Start Selling:** List your products for the Indonesian market
4. **Grow Business:** Use analytics to optimize your sales strategy

---

**🌟 Welcome to KrinGo - Where Fresh Meets Technology!**
*Connecting Indonesian producers with customers who value quality.*