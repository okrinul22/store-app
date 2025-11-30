<?php
require_once 'config/database.php';

// Get user or session ID
function getCartIdentifier() {
    if (is_logged_in()) {
        return ['user_id' => $_SESSION['user_data']['id']];
    } else {
        if (!isset($_SESSION['session_id'])) {
            $_SESSION['session_id'] = session_id() . '_' . time();
        }
        return ['session_id' => $_SESSION['session_id']];
    }
}

// Get cart items
function getCartItems($db) {
    $identifier = getCartIdentifier();

    if (isset($identifier['user_id'])) {
        $sql = "SELECT ci.*, p.name, p.price, p.image, p.stock_quantity
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                WHERE ci.user_id = ? AND p.status = 'active'
                ORDER BY ci.created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$identifier['user_id']]);
    } else {
        $sql = "SELECT ci.*, p.name, p.price, p.image, p.stock_quantity
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                WHERE ci.session_id = ? AND p.status = 'active'
                ORDER BY ci.created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$identifier['session_id']]);
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Add item to cart
function addToCart($db, $product_id, $quantity = 1) {
    $identifier = getCartIdentifier();

    // Check if product exists and is in stock
    $stmt = $db->prepare("SELECT id, stock_quantity, status FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product || $product['status'] !== 'active') {
        return ['success' => false, 'message' => 'Product not available'];
    }

    if ($product['stock_quantity'] < $quantity) {
        return ['success' => false, 'message' => 'Insufficient stock'];
    }

    // Check if item already exists in cart
    if (isset($identifier['user_id'])) {
        $stmt = $db->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$identifier['user_id'], $product_id]);
    } else {
        $stmt = $db->prepare("SELECT id, quantity FROM cart_items WHERE session_id = ? AND product_id = ?");
        $stmt->execute([$identifier['session_id'], $product_id]);
    }

    $existing_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing_item) {
        // Update quantity
        $new_quantity = $existing_item['quantity'] + $quantity;

        if ($product['stock_quantity'] < $new_quantity) {
            return ['success' => false, 'message' => 'Insufficient stock for requested quantity'];
        }

        $stmt = $db->prepare("UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$new_quantity, $existing_item['id']]);
    } else {
        // Insert new item
        if (isset($identifier['user_id'])) {
            $stmt = $db->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$identifier['user_id'], $product_id, $quantity]);
        } else {
            $stmt = $db->prepare("INSERT INTO cart_items (session_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$identifier['session_id'], $product_id, $quantity]);
        }
    }

    return ['success' => true, 'message' => 'Item added to cart'];
}

// Update cart item quantity
function updateCartItem($db, $item_id, $quantity) {
    if ($quantity <= 0) {
        return removeFromCart($db, $item_id);
    }

    // Check stock availability
    $stmt = $db->prepare("SELECT ci.product_id, p.stock_quantity
                          FROM cart_items ci
                          JOIN products p ON ci.product_id = p.id
                          WHERE ci.id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        return ['success' => false, 'message' => 'Cart item not found'];
    }

    if ($item['stock_quantity'] < $quantity) {
        return ['success' => false, 'message' => 'Insufficient stock'];
    }

    $stmt = $db->prepare("UPDATE cart_items SET quantity = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$quantity, $item_id]);

    return ['success' => true, 'message' => 'Cart updated'];
}

// Remove item from cart
function removeFromCart($db, $item_id) {
    $stmt = $db->prepare("DELETE FROM cart_items WHERE id = ?");
    $result = $stmt->execute([$item_id]);

    if ($result) {
        return ['success' => true, 'message' => 'Item removed from cart'];
    } else {
        return ['success' => false, 'message' => 'Failed to remove item'];
    }
}

// Clear cart
function clearCart($db) {
    $identifier = getCartIdentifier();

    if (isset($identifier['user_id'])) {
        $stmt = $db->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $stmt->execute([$identifier['user_id']]);
    } else {
        $stmt = $db->prepare("DELETE FROM cart_items WHERE session_id = ?");
        $stmt->execute([$identifier['session_id']]);
    }

    return ['success' => true, 'message' => 'Cart cleared'];
}

// Get cart summary
function getCartSummary($db) {
    $cart_items = getCartItems($db);

    $total_items = 0;
    $subtotal = 0;

    foreach ($cart_items as $item) {
        $total_items += $item['quantity'];
        $subtotal += ($item['price'] * $item['quantity']);
    }

    // Calculate tax (8% for example)
    $tax = $subtotal * 0.08;
    $total = $subtotal + $tax;

    return [
        'total_items' => $total_items,
        'subtotal' => number_format($subtotal, 2),
        'tax' => number_format($tax, 2),
        'total' => number_format($total, 2),
        'items' => $cart_items
    ];
}

// Handle API requests
if (isset($_GET['action'])) {
    header('Content-Type: application/json');

    try {
        switch ($_GET['action']) {
            case 'get_cart':
                $cart_summary = getCartSummary($db);
                echo json_encode(['success' => true, 'data' => $cart_summary]);
                break;

            case 'add_to_cart':
                $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
                $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

                if ($product_id <= 0) {
                    echo json_encode(['success' => false, 'message' => 'Invalid product']);
                } else {
                    $result = addToCart($db, $product_id, $quantity);
                    echo json_encode($result);
                }
                break;

            case 'update_cart':
                $item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
                $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

                if ($item_id <= 0) {
                    echo json_encode(['success' => false, 'message' => 'Invalid item']);
                } else {
                    $result = updateCartItem($db, $item_id, $quantity);
                    echo json_encode($result);
                }
                break;

            case 'remove_from_cart':
                $item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;

                if ($item_id <= 0) {
                    echo json_encode(['success' => false, 'message' => 'Invalid item']);
                } else {
                    $result = removeFromCart($db, $item_id);
                    echo json_encode($result);
                }
                break;

            case 'clear_cart':
                $result = clearCart($db);
                echo json_encode($result);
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