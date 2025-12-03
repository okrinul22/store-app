/*
 Navicat Premium Data Transfer

 Source Server         : laragon
 Source Server Type    : MySQL
 Source Server Version : 50733
 Source Host           : localhost:3306
 Source Schema         : kringo_db

 Target Server Type    : MySQL
 Target Server Version : 50733
 File Encoding         : 65001

 Date: 03/12/2025 18:08:27
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for cart_items
-- ----------------------------
DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NULL DEFAULT NULL,
  `session_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `product_id`(`product_id`) USING BTREE,
  INDEX `idx_cart_user`(`user_id`) USING BTREE,
  INDEX `idx_cart_session`(`session_id`) USING BTREE,
  CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cart_items
-- ----------------------------

-- ----------------------------
-- Table structure for categories
-- ----------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of categories
-- ----------------------------
INSERT INTO `categories` VALUES (1, 'Fresh Fruits', 'Fresh and delicious fruits from local farms', 'fruits.jpg', 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `categories` VALUES (2, 'Food Items', 'Ready-to-eat meals and ingredients', 'food.jpg', 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `categories` VALUES (3, 'Beverages', 'Refreshing drinks and beverages', 'drinks.jpg', 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `categories` VALUES (4, 'Meat & Seafood', 'Fresh meat and seafood products', 'meat.jpg', 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `categories` VALUES (5, 'Dairy & Eggs', 'Dairy products and fresh eggs', 'dairy.jpg', 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `categories` VALUES (6, 'Snacks & Sweets', 'Snacks, candies, and sweet treats', 'snacks.jpg', 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');

-- ----------------------------
-- Table structure for order_items
-- ----------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10, 2) NOT NULL,
  `total` decimal(10, 2) NOT NULL,
  `product_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `order_id`(`order_id`) USING BTREE,
  INDEX `product_id`(`product_id`) USING BTREE,
  INDEX `seller_id`(`seller_id`) USING BTREE,
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of order_items
-- ----------------------------

-- ----------------------------
-- Table structure for orders
-- ----------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NULL DEFAULT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` decimal(10, 2) NOT NULL,
  `tax` decimal(10, 2) NULL DEFAULT 0.00,
  `shipping` decimal(10, 2) NULL DEFAULT 0.00,
  `discount` decimal(10, 2) NULL DEFAULT 0.00,
  `total` decimal(10, 2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed','refunded') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'pending',
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `shipping_address` json NULL,
  `billing_address` json NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `order_number`(`order_number`) USING BTREE,
  INDEX `idx_orders_user`(`user_id`) USING BTREE,
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of orders
-- ----------------------------

-- ----------------------------
-- Table structure for products
-- ----------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NULL DEFAULT NULL,
  `category_id` int(11) NULL DEFAULT NULL,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `price` decimal(10, 2) NOT NULL,
  `original_price` decimal(10, 2) NULL DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `images` json NULL,
  `sku` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `stock_quantity` int(11) NULL DEFAULT 0,
  `unit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'piece',
  `featured` tinyint(1) NULL DEFAULT 0,
  `rating` decimal(3, 2) NULL DEFAULT 0.00,
  `reviews_count` int(11) NULL DEFAULT 0,
  `sales_count` int(11) NULL DEFAULT 0,
  `status` enum('active','inactive','out_of_stock') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `sku`(`sku`) USING BTREE,
  INDEX `idx_products_seller`(`seller_id`) USING BTREE,
  INDEX `idx_products_category`(`category_id`) USING BTREE,
  INDEX `idx_products_status`(`status`) USING BTREE,
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT,
  CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 15 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of products
-- ----------------------------
INSERT INTO `products` VALUES (1, 1, 1, 'Apel Merah Segar', 'Apel segar berkualitas tinggi dari perkebunan lokal', 25000.00, 35000.00, 'apple.jpg', NULL, 'APL001', 50, 'kg', 1, 4.80, 12, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (2, 1, 1, 'Pisang Kepok', 'Pisang kepok manis dan bergizi', 15000.00, 20000.00, 'banana.jpg', NULL, 'PIS001', 100, 'ikat', 0, 4.50, 8, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (3, 1, 2, 'Sate Ayam Madura', 'Sate ayam khas Madura dengan bumbu kacang', 5000.00, 6000.00, 'sate.jpg', NULL, 'SAT001', 20, 'porsi', 1, 4.90, 25, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (4, 1, 2, 'Nasi Goreng Spesial', 'Nasi goreng dengan telur dan ayam', 25000.00, 30000.00, 'nasi_goreng.jpg', NULL, 'NG001', 15, 'porsi', 0, 4.70, 18, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (5, 1, 2, 'Mie Ayam', 'Mie ayam dengan kuah kaldu gurih', 20000.00, 25000.00, 'mie_ayam.jpg', NULL, 'MA001', 25, 'porsi', 1, 4.60, 14, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (6, 1, 4, 'Daging Sapi Segar', 'Daging sapi segar berkualitas premium', 120000.00, 150000.00, 'daging_sapi.jpg', NULL, 'DS001', 10, 'kg', 1, 4.80, 9, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (7, 1, 4, 'Ikan Salmon', 'Ikan salmon segar impor', 80000.00, 100000.00, 'salmon.jpg', NULL, 'SAL001', 8, 'kg', 0, 4.90, 7, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (8, 1, 4, 'Ayam Kampung', 'Ayam kampung segar dan organik', 45000.00, 55000.00, 'ayam_kampung.jpg', NULL, 'AK001', 30, 'ekor', 1, 4.70, 15, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (9, 1, 3, 'Es Teh Manis', 'Teh manis dingin yang menyegarkan', 5000.00, 7000.00, 'es_teh.jpg', NULL, 'ET001', 100, 'gelas', 0, 4.30, 20, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (10, 1, 3, 'Jus Jeruk Segar', 'Jus jeruk tanpa pemanis', 15000.00, 20000.00, 'jus_jeruk.jpg', NULL, 'JJ001', 30, 'gelas', 1, 4.80, 12, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (11, 1, 3, 'Kopi Susu', 'Kopi lokal dengan susu segar', 12000.00, 15000.00, 'kopi_susu.jpg', NULL, 'KS001', 50, 'cangkir', 0, 4.60, 16, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (12, 1, 2, 'Sate Kambing 10 Tusuk', 'Sate kambing khas dengan bumbu kacang', 45000.00, NULL, 'sate_kambing_10.jpg', NULL, 'SK010', 15, 'porsi', 1, 0.00, 0, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (13, 1, 2, 'Sate Ayam 5 Tusuk', 'Sate ayam pedas manis', 25000.00, NULL, 'sate_ayam_5.jpg', NULL, 'SA005', 25, 'porsi', 1, 0.00, 0, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');
INSERT INTO `products` VALUES (14, 1, 2, 'Sate Sapi 8 Tusuk', 'Sate sapi empuk dengan bumbu rahasia', 35000.00, NULL, 'sate_sapi_8.jpg', NULL, 'SS008', 20, 'porsi', 1, 0.00, 0, 0, 'active', '2025-11-29 11:28:31', '2025-11-29 11:28:31');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('customer','seller','admin','staff') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'customer',
  `store_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `business_license` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email_verified` tinyint(1) NULL DEFAULT 0,
  `phone_verified` tinyint(1) NULL DEFAULT 0,
  `newsletter` tinyint(1) NULL DEFAULT 0,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `email`(`email`) USING BTREE,
  INDEX `idx_users_email`(`email`) USING BTREE,
  INDEX `idx_users_role`(`role`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'Admin', 'KrinGo', 'admin@kringo.com', '+6282385218649', '$2y$10$4FQ7WbJHjKXqE5qX2pYI.eO2jY7gK8QgP9rH6LmUqN5fG4sT3yV2', 'admin', NULL, NULL, NULL, 1, 1, 0, NULL, '2025-11-29 11:28:31', '2025-11-29 11:28:31');

-- ----------------------------
-- View structure for cart_details
-- ----------------------------
DROP VIEW IF EXISTS `cart_details`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `cart_details` AS SELECT
    ci.*,
    p.name as product_name,
    p.price as product_price,
    p.image as product_image,
    p.stock_quantity,
    p.unit,
    u.store_name as seller_name
FROM cart_items ci
JOIN products p ON ci.product_id = p.id
LEFT JOIN users u ON p.seller_id = u.id ;

-- ----------------------------
-- View structure for products_with_seller
-- ----------------------------
DROP VIEW IF EXISTS `products_with_seller`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `products_with_seller` AS SELECT
    p.*,
    u.first_name,
    u.last_name,
    u.store_name,
    c.name as category_name
FROM products p
LEFT JOIN users u ON p.seller_id = u.id
LEFT JOIN categories c ON p.category_id = c.id ;

SET FOREIGN_KEY_CHECKS = 1;
