<?php
/**
 * Database Setup Script
 * Creates tables and inserts initial data for KrinGo
 */

require_once 'config/database.php';

echo "<h2>KrinGo Database Setup</h2>";
echo "<p>Setting up database: kringo_db</p>";

// Create database first
$database = new Database();
if ($database->createDatabase()) {
    echo "<p style='color: green;'>✅ Database 'kringo_db' created or already exists!</p>";
}

// Get connection
$db = $database->getConnection();

if (!$db) {
    echo "<p style='color: red;'>❌ Failed to connect to database!</p>";
    exit();
}

try {
    // Enable foreign key constraints
    $db->exec("SET FOREIGN_KEY_CHECKS=0");

    // Drop existing tables if they exist
    $tables = [
        'cart_items',
        'orders',
        'order_items',
        'products',
        'categories',
        'users'
    ];

    foreach ($tables as $table) {
        $db->exec("DROP TABLE IF EXISTS $table");
        echo "Dropped table: $table<br>";
    }

    // Enable foreign key constraints
    $db->exec("SET FOREIGN_KEY_CHECKS=1");

    // Create categories table
    $sql = "CREATE TABLE categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $db->exec($sql);
    echo "Created table: categories<br>";

    // Create users table
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        role ENUM('customer', 'seller', 'admin', 'staff') DEFAULT 'customer',
        store_name VARCHAR(100),
        business_license VARCHAR(50),
        avatar VARCHAR(255),
        email_verified BOOLEAN DEFAULT FALSE,
        phone_verified BOOLEAN DEFAULT FALSE,
        newsletter BOOLEAN DEFAULT FALSE,
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $db->exec($sql);
    echo "Created table: users<br>";

    // Create products table
    $sql = "CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        original_price DECIMAL(10,2),
        image VARCHAR(255),
        images JSON,
        sku VARCHAR(100) UNIQUE,
        stock_quantity INT DEFAULT 0,
        unit VARCHAR(50) DEFAULT 'piece',
        featured BOOLEAN DEFAULT FALSE,
        rating DECIMAL(3,2) DEFAULT 0.00,
        reviews_count INT DEFAULT 0,
        status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
    )";
    $db->exec($sql);
    echo "Created table: products<br>";

    // Create orders table
    $sql = "CREATE TABLE orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        order_number VARCHAR(50) UNIQUE NOT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        tax DECIMAL(10,2) DEFAULT 0.00,
        shipping DECIMAL(10,2) DEFAULT 0.00,
        discount DECIMAL(10,2) DEFAULT 0.00,
        total DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
        payment_method VARCHAR(50),
        shipping_address JSON,
        billing_address JSON,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $db->exec($sql);
    echo "Created table: orders<br>";

    // Create order_items table
    $sql = "CREATE TABLE order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        total DECIMAL(10,2) NOT NULL,
        product_name VARCHAR(200) NOT NULL,
        product_image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
    )";
    $db->exec($sql);
    echo "Created table: order_items<br>";

    // Create cart_items table
    $sql = "CREATE TABLE cart_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        session_id VARCHAR(100),
        product_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )";
    $db->exec($sql);
    echo "Created table: cart_items<br>";

    // Insert initial categories
    $categories = [
        ['Fresh Fruits', 'Fresh and delicious fruits from local farms', 'fruits.jpg'],
        ['Food Items', 'Ready-to-eat meals and ingredients', 'food.jpg'],
        ['Beverages', 'Refreshing drinks and beverages', 'drinks.jpg']
    ];

    $stmt = $db->prepare("INSERT INTO categories (name, description, image) VALUES (?, ?, ?)");
    foreach ($categories as $category) {
        $stmt->execute($category);
    }
    echo "Inserted initial categories<br>";

    // Insert sample products
    $products = [
        // Fruits
        [1, 'Fresh Red Apples', 'Crisp and sweet red apples', 3.99, 4.99, 'apples.jpg', null, 'APP001', 100, 'kg', true, 4.8, 156],
        [1, 'Yellow Bananas', 'Sweet and creamy bananas', 2.49, 3.49, 'bananas.jpg', null, 'BAN001', 150, 'kg', true, 4.5, 89],
        [1, 'Fresh Oranges', 'Juicy and vitamin-rich oranges', 4.99, 6.99, 'oranges.jpg', null, 'ORG001', 80, 'kg', true, 4.7, 120],
        [1, 'Purple Grapes', 'Sweet and seedless grapes', 6.99, 8.99, 'grapes.jpg', null, 'GRA001', 60, 'kg', false, 4.6, 45],

        // Food
        [2, 'Artisan Bread', 'Freshly baked whole grain bread', 4.99, 6.99, 'bread.jpg', null, 'BRD001', 30, 'loaf', true, 4.9, 78],
        [2, 'Club Sandwich', 'Triple decker with ham, turkey, and bacon', 8.99, 10.99, 'sandwich.jpg', null, 'SND001', 25, 'piece', false, 4.6, 34],
        [2, 'Fresh Pasta', 'Handmade Italian pasta', 5.99, 7.99, 'pasta.jpg', null, 'PST001', 40, 'pack', false, 4.4, 56],
        [2, 'Garden Salad', 'Mixed greens with fresh vegetables', 7.99, 9.99, 'salad.jpg', null, 'SLD001', 20, 'bowl', true, 4.7, 67],

        // Drinks
        [3, 'Fresh Orange Juice', '100% pure orange juice', 4.99, 6.99, 'orange_juice.jpg', null, 'JOC001', 50, 'liter', true, 4.8, 145],
        [3, 'Mineral Water', 'Pure spring water', 1.99, 2.99, 'water.jpg', null, 'WTR001', 200, 'bottle', false, 4.3, 89],
        [3, 'Fruit Smoothie', 'Mixed berry smoothie', 6.99, 8.99, 'smoothie.jpg', null, 'SMO001', 30, 'bottle', true, 4.5, 78],
        [3, 'Fresh Coffee', 'Premium arabica coffee beans', 3.99, 5.99, 'coffee.jpg', null, 'COF001', 60, 'pack', false, 4.9, 234]
    ];

    $stmt = $db->prepare("INSERT INTO products (category_id, name, description, price, original_price, image, sku, stock_quantity, unit, featured, rating, reviews_count) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $product) {
        $stmt->execute($product);
    }
    echo "Inserted sample products<br>";

    // Create admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (first_name, last_name, email, phone, password, role, email_verified, phone_verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(['Admin', 'KrinGo', 'admin@kringo.com', '+6282385218649', $admin_password, 'admin', true, true]);
    echo "<p style='color: green;'>✅ Created admin user (admin@kringo.com / admin123)</p>";

    // Create uploads directory
    if (!file_exists('../../uploads')) {
        mkdir('../../uploads', 0777, true);
        mkdir('../../uploads/products', 0777, true);
        mkdir('../../uploads/users', 0777, true);
        mkdir('../../uploads/categories', 0777, true);
        echo "<p style='color: green;'>✅ Created upload directories</p>";
    }

    echo "<h3 style='color: green;'>✅ Database setup completed successfully!</h3>";
    echo "<p><a href='../../index.php'>🏠 Go to Homepage</a></p>";
    echo "<p><a href='../../login.php'>🔐 Go to Login Page</a></p>";
    echo "<p><a href='../../shop.php'>🛒 Go to Shop Page</a></p>";

} catch(PDOException $exception) {
    echo "<p style='color: red;'>❌ Database setup error: " . $exception->getMessage() . "</p>";
    error_log("Database setup error: " . $exception->getMessage());
}
?>