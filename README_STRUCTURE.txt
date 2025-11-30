KrinGo Store - Current Folder Structure
=======================================

store/                          # Root directory
├── 📄 index.php               # Main shopping page (moved from public/)
├── 📄 login.html              # User login page (moved from public/)
├── 📄 register.html            # User registration page (moved from public/)
├── 📄 README.md               # Project documentation
├── 📄 README_STRUCTURE.txt     # This structure file
│
├── 📁 public/                  # Web-accessible assets
│   ├── 📁 css/                  # Stylesheets
│   │   ├── 📄 styles.css         # Main styles
│   │   ├── 📄 home.css          # Homepage specific styles
│   │   └── 📄 auth.css          # Authentication page styles
│   ├── 📁 js/                   # JavaScript files
│   │   ├── 📄 script.js          # Main scripts
│   │   ├── 📄 home.js           # Homepage scripts
│   │   └── 📄 auth.js           # Authentication scripts
│   ├── 📁 images/               # Image assets
│   │   └── 📄 image_icon.png     # KrinGo logo
│   ├── 📁 uploads/              # User uploaded content
│   │   └── 📁 products/         # Product images
│   └── 📄 home.php              # Homepage with database integration
│
├── 📁 app/                     # PHP application logic
│   ├── 📁 config/               # Configuration files
│   │   ├── 📄 database.php       # Database connection (kringo_db)
│   │   ├── 📄 setup_database.php # Database setup script
│   │   ├── 📄 kringo_database.sql # SQL schema
│   │   └── 📄 create_placeholders.php # Placeholder image creator
│   ├── 📄 login.php             # Login processing
│   ├── 📄 register.php          # Registration processing
│   ├── 📄 logout.php            # User logout
│   ├── 📄 cart.php              # Shopping cart functionality
│   ├── 📄 products.php          # Product management API
│   ├── 📄 profile.php           # User profile management
│   ├── 📄 seller_dashboard.php  # Seller dashboard
│   └── 📄 test_connections.php  # Connection testing utility
│
└── 📁 (Possible other files)   # .htaccess, etc.

🔗 Current File Path Configuration:
- Database: kringo_db (updated from fresh_market)
- CSS paths: public/css/filename.css (from root files)
- JS paths: public/js/filename.js (from root files)
- Image paths: public/images/ (from root files)
- Upload paths: public/uploads/products/
- PHP includes: app/config/database.php

🌐 Main Access Points:
- Homepage: http://localhost/store/public/home.php
- Shop: http://localhost/store/index.php
- Login: http://localhost/store/login.html
- Register: http://localhost/store/register.html
- Connection Test: http://localhost/store/app/test_connections.php

🔑 Database Configuration:
- Database Name: kringo_db
- Site Name: KrinGo
- Admin Email: okri.nul22@gmail.com
- Default Admin: admin / admin123

✅ All file paths have been updated to work with the current structure!