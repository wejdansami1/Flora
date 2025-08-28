<?php
// Include session handler
require_once 'session_handler.php';

function start_session_if_not_started() {
    if (session_status() == PHP_SESSION_NONE) {
        // Use our secure session handler instead of basic session_start()
        start_secure_session();
    }
    
    // Start output buffering if not already started
    if (ob_get_level() == 0) {
        ob_start();
    }
}

// Get all products from the database
function getAllProducts($conn, $limit = null) {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            ORDER BY p.id DESC";
    
    if ($limit !== null) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $result = $conn->query($sql);
    $products = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get products by category
function getProductsByCategory($conn, $category_id) {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            WHERE p.category_id = ?
            ORDER BY p.id DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get product by ID
function getProductById($conn, $product_id) {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Get all categories
function getAllCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY name";
    $result = $conn->query($sql);
    $categories = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    return $categories;
}

// Format price with currency symbol
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Add item to cart
function addToCart($product_id, $quantity) {
    start_session_if_not_started();
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // If product already in cart, update quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Update cart item quantity
function updateCartItemQuantity($product_id, $quantity) {
    start_session_if_not_started();
    
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            removeCartItem($product_id);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
}

// Remove item from cart
function removeCartItem($product_id) {
    start_session_if_not_started();
    
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Empty the cart
function emptyCart() {
    start_session_if_not_started();
    $_SESSION['cart'] = [];
}

// Get cart items count
function getCartItemsCount() {
    start_session_if_not_started();
    
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $quantity) {
        $count += $quantity;
    }
    
    return $count;
}

// Calculate cart total
function getCartTotal($conn) {
    start_session_if_not_started();
    
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $total = 0;
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $product = getProductById($conn, $product_id);
        if ($product) {
            $total += $product['price'] * $quantity;
        }
    }
    
    return $total;
}

// Get cart items with product details
function getCartItems($conn) {
    start_session_if_not_started();
    
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }
    
    $cart_items = [];
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $product = getProductById($conn, $product_id);
        if ($product) {
            $product['quantity'] = $quantity;
            $product['subtotal'] = $product['price'] * $quantity;
            $cart_items[] = $product;
        }
    }
    
    return $cart_items;
}

// Sanitize input data
function sanitize($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = $conn->real_escape_string($data);
    return $data;
}

// Check if user is logged in as admin
function isAdminLoggedIn() {
    start_session_if_not_started();
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Set flash message
function setFlashMessage($type, $message) {
    start_session_if_not_started();
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Get and clear flash message
function getFlashMessage() {
    start_session_if_not_started();
    
    // First check for session expiration message
    $expiration_message = check_session_expiration();
    if ($expiration_message) {
        return [
            'type' => 'warning',
            'message' => $expiration_message
        ];
    }
    
    // Then check for regular flash messages
    if (isset($_SESSION['flash_message'])) {
        $flash_message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash_message;
    }
    
    return null;
}