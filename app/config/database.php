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
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }

    // Create database if it doesn't exist
    public function createDatabase() {
        try {
            $conn = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Create database
            $sql = "CREATE DATABASE IF NOT EXISTS " . $this->db_name;
            $conn->exec($sql);

            // Select the database
            $conn->exec("USE " . $this->db_name);

            return true;
        } catch(PDOException $exception) {
            echo "Database creation error: " . $exception->getMessage();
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
?>