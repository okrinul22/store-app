-- KrinGo E-commerce Database Schema
-- Fresh Market E-commerce System

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `kringo_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE `kringo_db`;

-- Enable foreign key constraints
SET FOREIGN_KEY_CHECKS = 0;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- Enable foreign key constraints
SET FOREIGN_KEY_CHECKS = 1;

-- Create categories table
CREATE TABLE `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `image` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create users table with customer/seller support
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(50) NOT NULL,
    `last_name` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `phone` VARCHAR(20),
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('customer', 'seller', 'admin', 'staff') DEFAULT 'customer',
    `store_name` VARCHAR(100),
    `business_license` VARCHAR(50),
    `avatar` VARCHAR(255),
    `email_verified` BOOLEAN DEFAULT FALSE,
    `phone_verified` BOOLEAN DEFAULT FALSE,
    `newsletter` BOOLEAN DEFAULT FALSE,
    `last_login` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create products table with seller support
CREATE TABLE `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `seller_id` INT,
    `category_id` INT,
    `name` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `original_price` DECIMAL(10,2),
    `image` VARCHAR(255),
    `images` JSON,
    `sku` VARCHAR(100) UNIQUE,
    `stock_quantity` INT DEFAULT 0,
    `unit` VARCHAR(50) DEFAULT 'piece',
    `featured` BOOLEAN DEFAULT FALSE,
    `rating` DECIMAL(3,2) DEFAULT 0.00,
    `reviews_count` INT DEFAULT 0,
    `sales_count` INT DEFAULT 0,
    `status` ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`seller_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create orders table
CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT,
    `order_number` VARCHAR(50) UNIQUE NOT NULL,
    `subtotal` DECIMAL(10,2) NOT NULL,
    `tax` DECIMAL(10,2) DEFAULT 0.00,
    `shipping` DECIMAL(10,2) DEFAULT 0.00,
    `discount` DECIMAL(10,2) DEFAULT 0.00,
    `total` DECIMAL(10,2) NOT NULL,
    `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    `payment_method` VARCHAR(50),
    `shipping_address` JSON,
    `billing_address` JSON,
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create order_items table
CREATE TABLE `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `seller_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `total` DECIMAL(10,2) NOT NULL,
    `product_name` VARCHAR(200) NOT NULL,
    `product_image` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`seller_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create cart_items table
CREATE TABLE `cart_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT,
    `session_id` VARCHAR(100),
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert initial categories
INSERT INTO `categories` (`name`, `description`, `image`) VALUES
('Fresh Fruits', 'Fresh and delicious fruits from local farms', 'fruits.jpg'),
('Food Items', 'Ready-to-eat meals and ingredients', 'food.jpg'),
('Beverages', 'Refreshing drinks and beverages', 'drinks.jpg'),
('Meat & Seafood', 'Fresh meat and seafood products', 'meat.jpg'),
('Dairy & Eggs', 'Dairy products and fresh eggs', 'dairy.jpg'),
('Snacks & Sweets', 'Snacks, candies, and sweet treats', 'snacks.jpg');

-- Insert admin user
INSERT INTO `users` (`first_name`, `last_name`, `email`, `phone`, `password`, `role`, `email_verified`, `phone_verified`) VALUES
('Admin', 'User', 'admin@kringo.com', '+6282385218649', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', TRUE, TRUE);

-- Insert sample products with Indonesian items
INSERT INTO `products` (`category_id`, `seller_id`, `name`, `description`, `price`, `original_price`, `image`, `sku`, `stock_quantity`, `unit`, `featured`, `rating`, `reviews_count`) VALUES
-- Fruits
(1, 1, 'Apel Merah Segar', 'Apel segar berkualitas tinggi dari perkebunan lokal', 25000.00, 35000.00, 'apple.jpg', 'APL001', 50, 'kg', TRUE, 4.8, 12),
(1, 1, 'Pisang Kepok', 'Pisang kepok manis dan bergizi', 15000.00, 20000.00, 'banana.jpg', 'PIS001', 100, 'ikat', FALSE, 4.5, 8),

-- Food Items
(2, 1, 'Sate Ayam Madura', 'Sate ayam khas Madura dengan bumbu kacang', 5000.00, 6000.00, 'sate.jpg', 'SAT001', 20, 'porsi', TRUE, 4.9, 25),
(2, 1, 'Nasi Goreng Spesial', 'Nasi goreng dengan telur dan ayam', 25000.00, 30000.00, 'nasi_goreng.jpg', 'NG001', 15, 'porsi', FALSE, 4.7, 18),
(2, 1, 'Mie Ayam', 'Mie ayam dengan kuah kaldu gurih', 20000.00, 25000.00, 'mie_ayam.jpg', 'MA001', 25, 'porsi', TRUE, 4.6, 14),

-- Meat & Seafood
(4, 1, 'Daging Sapi Segar', 'Daging sapi segar berkualitas premium', 120000.00, 150000.00, 'daging_sapi.jpg', 'DS001', 10, 'kg', TRUE, 4.8, 9),
(4, 1, 'Ikan Salmon', 'Ikan salmon segar impor', 80000.00, 100000.00, 'salmon.jpg', 'SAL001', 8, 'kg', FALSE, 4.9, 7),
(4, 1, 'Ayam Kampung', 'Ayam kampung segar dan organik', 45000.00, 55000.00, 'ayam_kampung.jpg', 'AK001', 30, 'ekor', TRUE, 4.7, 15),

-- Beverages
(3, 1, 'Es Teh Manis', 'Teh manis dingin yang menyegarkan', 5000.00, 7000.00, 'es_teh.jpg', 'ET001', 100, 'gelas', FALSE, 4.3, 20),
(3, 1, 'Jus Jeruk Segar', 'Jus jeruk tanpa pemanis', 15000.00, 20000.00, 'jus_jeruk.jpg', 'JJ001', 30, 'gelas', TRUE, 4.8, 12),
(3, 1, 'Kopi Susu', 'Kopi lokal dengan susu segar', 12000.00, 15000.00, 'kopi_susu.jpg', 'KS001', 50, 'cangkir', FALSE, 4.6, 16);

-- Create indexes for better performance
CREATE INDEX `idx_products_seller` ON `products`(`seller_id`);
CREATE INDEX `idx_products_category` ON `products`(`category_id`);
CREATE INDEX `idx_products_status` ON `products`(`status`);
CREATE INDEX `idx_orders_user` ON `orders`(`user_id`);
CREATE INDEX `idx_cart_user` ON `cart_items`(`user_id`);
CREATE INDEX `idx_cart_session` ON `cart_items`(`session_id`);
CREATE INDEX `idx_users_email` ON `users`(`email`);
CREATE INDEX `idx_users_role` ON `users`(`role`);

-- Create view for products with seller info
CREATE VIEW `products_with_seller` AS
SELECT
    p.*,
    u.first_name,
    u.last_name,
    u.store_name,
    c.name as category_name
FROM products p
LEFT JOIN users u ON p.seller_id = u.id
LEFT JOIN categories c ON p.category_id = c.id;

-- Create view for cart with product details
CREATE VIEW `cart_details` AS
SELECT
    ci.*,
    p.name as product_name,
    p.price as product_price,
    p.image as product_image,
    p.stock_quantity,
    p.unit,
    u.store_name as seller_name
FROM cart_items ci
JOIN products p ON ci.product_id = p.id
LEFT JOIN users u ON p.seller_id = u.id;

-- Insert sample sate products with different quantities
INSERT INTO `products` (`category_id`, `seller_id`, `name`, `description`, `price`, `image`, `sku`, `stock_quantity`, `unit`, `featured`) VALUES
(2, 1, 'Sate Kambing 10 Tusuk', 'Sate kambing khas dengan bumbu kacang', 45000.00, 'sate_kambing_10.jpg', 'SK010', 15, 'porsi', TRUE),
(2, 1, 'Sate Ayam 5 Tusuk', 'Sate ayam pedas manis', 25000.00, 'sate_ayam_5.jpg', 'SA005', 25, 'porsi', TRUE),
(2, 1, 'Sate Sapi 8 Tusuk', 'Sate sapi empuk dengan bumbu rahasia', 35000.00, 'sate_sapi_8.jpg', 'SS008', 20, 'porsi', TRUE);

COMMIT;