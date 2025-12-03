<?php
/**
 * Database Configuration and Connection
 * Fresh Market E-commerce System
 */

class Database {
    private $host = "localhost";
    private $db_name = "kringo_db";
    private $username = "root";
    private $password = "";
    private $conn;

    // Get database connection
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");

            // Log successful connection
            error_log("Database connected successfully to: " . $this->db_name);

        } catch(PDOException $exception) {
            // Log connection error
            error_log("Database connection failed: " . $exception->getMessage());
            echo "Connection error: " . $exception->getMessage();

            // Try to create database if it doesn't exist
            $this->createDatabase();

            // Try connection again after creating database
            try {
                $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->exec("set names utf8");
                error_log("Database created and connected successfully to: " . $this->db_name);
            } catch(PDOException $e) {
                error_log("Failed to connect even after creating database: " . $e->getMessage());
            }
        }

        return $this->conn;
    }

    // Create database if it doesn't exist
    public function createDatabase() {
        try {
            $conn = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Create database
            $sql = "CREATE DATABASE IF NOT EXISTS " . $this->db_name . " DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            $conn->exec($sql);

            error_log("Database created or already exists: " . $this->db_name);
            return true;
        } catch(PDOException $exception) {
            error_log("Database creation error: " . $exception->getMessage());
            echo "Database creation error: " . $exception->getMessage();
            return false;
        }
      }

    // Check and create tables if they don't exist
    public function setupTables($conn) {
        try {
            $tables = [
                "CREATE TABLE IF NOT EXISTS users (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                "CREATE TABLE IF NOT EXISTS categories (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    description TEXT,
                    image VARCHAR(255),
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                "CREATE TABLE IF NOT EXISTS products (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(200) NOT NULL,
                    description TEXT,
                    price DECIMAL(10,2) NOT NULL,
                    stock INT DEFAULT 0,
                    image_url VARCHAR(255),
                    category_id INT,
                    seller_id INT,
                    status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (category_id) REFERENCES categories(id),
                    FOREIGN KEY (seller_id) REFERENCES users(id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                "CREATE TABLE IF NOT EXISTS cart_items (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT,
                    session_id VARCHAR(100),
                    product_id INT NOT NULL,
                    quantity INT NOT NULL DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            ];

            foreach ($tables as $sql) {
                $conn->exec($sql);
            }

            error_log("Database tables checked/created successfully");
            return true;

        } catch(PDOException $e) {
            error_log("Error creating tables: " . $e->getMessage());
            return false;
        }
    }

    // Insert default data
    public function insertDefaultData($conn) {
        try {
            // Check if categories exist
            $stmt = $conn->query("SELECT COUNT(*) FROM categories");
            $categoryCount = $stmt->fetchColumn();

            if ($categoryCount == 0) {
                // Insert default categories
                $categories = [
                    ['Buah Segar', 'Buah-buah segar dan berkualitas tinggi'],
                    ['Makanan', 'Berbagai jenis makanan siap saji dan bahan makanan'],
                    ['Minuman', 'Minuman segar dan menyehatkan']
                ];

                $stmt = $conn->prepare("INSERT INTO categories (name, description, status) VALUES (?, ?, 'active')");
                foreach ($categories as $category) {
                    $stmt->execute($category);
                }

                error_log("Default categories inserted");
            }

            // Check if admin user exists
            $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = 'admin@kringo.com'");
            $stmt->execute();
            $adminCount = $stmt->fetchColumn();

            if ($adminCount == 0) {
                // Insert admin user
                $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role, email_verified, phone_verified) VALUES (?, ?, ?, ?, 'admin', TRUE, TRUE)");
                $stmt->execute([
                    'Admin',
                    'KrinGo',
                    'admin@kringo.com',
                    password_hash('admin123', PASSWORD_DEFAULT)
                ]);

                error_log("Default admin user created: admin@kringo.com / admin123");
            }

            return true;

        } catch(PDOException $e) {
            error_log("Error inserting default data: " . $e->getMessage());
            return false;
        }
    }
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'kringo_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_URL', 'http://localhost/store');
define('SITE_NAME', 'KrinGo');
define('ADMIN_EMAIL', 'okri.nul22@gmail.com');

// Security
define('HASH_ALGO', 'sha256');
define('SESSION_LIFETIME', 86400); // 24 hours

// File upload settings
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session (only if not already started)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function generate_token() {
    return bin2hex(random_bytes(32));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_user_data() {
    if (is_logged_in()) {
        return $_SESSION['user_data'];
    }
    return null;
}

// Get all categories
function getCategories($db) {
    try {
        $stmt = $db->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        error_log("Error getting categories: " . $e->getMessage());
        return [];
    }
}

// Get cart summary for logged-in user
function getCartSummary($db) {
    if (!is_logged_in()) {
        return ['total_items' => 0, 'total_price' => 0];
    }

    try {
        $user_id = $_SESSION['user_id'];
        $stmt = $db->prepare("SELECT COUNT(*) as total_items, SUM(ci.quantity * p.price) as total_price
                             FROM cart_items ci
                             JOIN products p ON ci.product_id = p.id
                             WHERE ci.user_id = ? AND p.status = 'active'");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'total_items' => (int)$result['total_items'],
            'total_price' => (float)$result['total_price']
        ];
    } catch(PDOException $e) {
        error_log("Error getting cart summary: " . $e->getMessage());
        return ['total_items' => 0, 'total_price' => 0];
    }
}

// Create database connection instance
$database = new Database();
$db = $database->getConnection();

// Auto-setup tables and default data if connection successful
if ($db) {
    $database->setupTables($db);
    $database->insertDefaultData($db);
}
?>