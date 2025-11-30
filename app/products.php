<?php
require_once 'config/database.php';

// Get all products with category information
function getAllProducts($db, $category_id = null, $featured = null, $limit = null) {
    $sql = "SELECT p.*, c.name as category_name, c.image as category_image
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'active'";

    $params = [];

    if ($category_id) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category_id;
    }

    if ($featured !== null) {
        $sql .= " AND p.featured = ?";
        $params[] = $featured ? 1 : 0;
    }

    $sql .= " ORDER BY p.created_at DESC";

    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get product by ID
function getProductById($db, $id) {
    $stmt = $db->prepare("SELECT p.*, c.name as category_name
                          FROM products p
                          LEFT JOIN categories c ON p.category_id = c.id
                          WHERE p.id = ? AND p.status = 'active'");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get categories
function getCategories($db) {
    $stmt = $db->prepare("SELECT * FROM categories ORDER BY name ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get featured products
function getFeaturedProducts($db, $limit = 8) {
    return getAllProducts($db, null, true, $limit);
}

// Get products by category
function getProductsByCategory($db, $category_id, $limit = null) {
    return getAllProducts($db, $category_id, null, $limit);
}

// Search products
function searchProducts($db, $query, $limit = null) {
    $sql = "SELECT p.*, c.name as category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'active' AND (p.name LIKE ? OR p.description LIKE ?)";

    $searchTerm = '%' . $query . '%';
    $params = [$searchTerm, $searchTerm];

    $sql .= " ORDER BY p.name ASC";

    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle API requests
if (isset($_GET['action'])) {
    header('Content-Type: application/json');

    try {
        switch ($_GET['action']) {
            case 'get_products':
                $category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;
                $featured = isset($_GET['featured']) ? $_GET['featured'] === 'true' : null;
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : null;

                $products = getAllProducts($db, $category_id, $featured, $limit);
                echo json_encode(['success' => true, 'data' => $products]);
                break;

            case 'get_product':
                $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                $product = getProductById($db, $id);

                if ($product) {
                    echo json_encode(['success' => true, 'data' => $product]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Product not found']);
                }
                break;

            case 'get_categories':
                $categories = getCategories($db);
                echo json_encode(['success' => true, 'data' => $categories]);
                break;

            case 'search':
                $query = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : null;

                if (empty($query)) {
                    echo json_encode(['success' => false, 'message' => 'Search query is required']);
                } else {
                    $products = searchProducts($db, $query, $limit);
                    echo json_encode(['success' => true, 'data' => $products]);
                }
                break;

            default:
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
    }
    exit;
}

// If no action specified, return error
echo json_encode(['success' => false, 'message' => 'No action specified']);
?>