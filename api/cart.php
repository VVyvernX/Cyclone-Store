<?php
// Cyclone Store - Cart API
// Handles shopping cart operations using PHP sessions

// Include database connection
require_once '../database/connection.php';

// Set response header
header('Content-Type: application/json');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }
            addToCart($pdo);
            break;
            
        case 'remove':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }
            removeFromCart();
            break;
            
        case 'update':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }
            updateCart($pdo);
            break;
            
        case 'clear':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }
            clearCart();
            break;
            
        case 'view':
        default:
            viewCart($pdo);
            break;
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function initializeCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

function addToCart($pdo) {
    initializeCart();
    
    $productId = intval($_POST['product_id'] ?? 0);
    $quantity = max(1, intval($_POST['quantity'] ?? 1));
    
    if ($productId <= 0) {
        throw new Exception('Invalid product ID');
    }
    
    // Get product details from database
    $stmt = $pdo->prepare("
        SELECT id, name, brand, price, original_price, image, stock, category_id
        FROM products 
        WHERE id = ? AND stock > 0
    ");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    if (!$product) {
        throw new Exception('Product not found or out of stock');
    }
    
    // Check if requested quantity is available
    if ($quantity > $product['stock']) {
        throw new Exception('Only ' . $product['stock'] . ' items available in stock');
    }
    
    // Check if product already in cart
    if (isset($_SESSION['cart'][$productId])) {
        $newQuantity = $_SESSION['cart'][$productId]['quantity'] + $quantity;
        
        if ($newQuantity > $product['stock']) {
            throw new Exception('Cannot add more than ' . $product['stock'] . ' items to cart');
        }
        
        $_SESSION['cart'][$productId]['quantity'] = $newQuantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'brand' => $product['brand'],
            'price' => $product['price'],
            'original_price' => $product['original_price'],
            'image' => $product['image'],
            'quantity' => $quantity,
            'stock' => $product['stock'],
            'category_id' => $product['category_id'],
            'added_at' => date('Y-m-d H:i:s')
        ];
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart',
        'cart' => getCartSummary()
    ]);
}

function removeFromCart() {
    initializeCart();
    
    $productId = intval($_POST['product_id'] ?? 0);
    
    if ($productId <= 0) {
        throw new Exception('Invalid product ID');
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        echo json_encode([
            'success' => true,
            'message' => 'Product removed from cart',
            'cart' => getCartSummary()
        ]);
    } else {
        throw new Exception('Product not found in cart');
    }
}

function updateCart($pdo) {
    initializeCart();
    
    $productId = intval($_POST['product_id'] ?? 0);
    $quantity = max(1, intval($_POST['quantity'] ?? 1));
    
    if ($productId <= 0) {
        throw new Exception('Invalid product ID');
    }
    
    if (!isset($_SESSION['cart'][$productId])) {
        throw new Exception('Product not found in cart');
    }
    
    // Check stock availability
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    if (!$product) {
        throw new Exception('Product not found');
    }
    
    if ($quantity > $product['stock']) {
        throw new Exception('Only ' . $product['stock'] . ' items available in stock');
    }
    
    $_SESSION['cart'][$productId]['quantity'] = $quantity;
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart updated',
        'cart' => getCartSummary()
    ]);
}

function clearCart() {
    initializeCart();
    $_SESSION['cart'] = [];
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart cleared',
        'cart' => getCartSummary()
    ]);
}

function viewCart($pdo) {
    initializeCart();
    
    $cartItems = [];
    $subtotal = 0;
    $totalItems = 0;
    
    foreach ($_SESSION['cart'] as $productId => $item) {
        // Check if product is still available and has stock
        $stmt = $pdo->prepare("
            SELECT stock, price, original_price 
            FROM products 
            WHERE id = ?
        ");
        $stmt->execute([$productId]);
        $currentProduct = $stmt->fetch();
        
        if (!$currentProduct || $currentProduct['stock'] <= 0) {
            // Remove out of stock items from cart
            unset($_SESSION['cart'][$productId]);
            continue;
        }
        
        // Update price and stock in cart (in case they changed)
        $item['price'] = $currentProduct['price'];
        $item['original_price'] = $currentProduct['original_price'];
        $item['stock'] = $currentProduct['stock'];
        
        // Adjust quantity if stock decreased
        if ($item['quantity'] > $currentProduct['stock']) {
            $item['quantity'] = $currentProduct['stock'];
            $_SESSION['cart'][$productId]['quantity'] = $currentProduct['stock'];
        }
        
        $itemTotal = $item['price'] * $item['quantity'];
        $subtotal += $itemTotal;
        $totalItems += $item['quantity'];
        
        $cartItems[] = array_merge($item, ['item_total' => $itemTotal]);
    }
    
    // Calculate shipping (free above ₹999)
    $shipping = $subtotal >= 999 ? 0 : 99;
    
    // Calculate discount (you can implement promo logic here)
    $discount = 0;
    
    $total = $subtotal - $discount + $shipping;
    
    echo json_encode([
        'success' => true,
        'items' => $cartItems,
        'count' => $totalItems,
        'subtotal' => $subtotal,
        'discount' => $discount,
        'shipping' => $shipping,
        'total' => $total
    ]);
}

function getCartSummary() {
    initializeCart();
    
    $count = 0;
    $subtotal = 0;
    
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    return [
        'count' => $count,
        'subtotal' => $subtotal
    ];
}
?>
