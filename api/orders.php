<?php
// Cyclone Store - Orders API
// Handles order placement and order history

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
        case 'place':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }
            placeOrder($pdo);
            break;
            
        case 'history':
            viewOrderHistory($pdo);
            break;
            
        case 'details':
            viewOrderDetails($pdo);
            break;
            
        case 'cancel':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }
            cancelOrder($pdo);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function placeOrder($pdo) {
    // Check if user is logged in
    if (!isset($_SESSION['user'])) {
        throw new Exception('Please login to place an order');
    }
    
    // Check if cart is not empty
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        throw new Exception('Your cart is empty');
    }
    
    // Get order data from request
    $input = json_decode(file_get_contents('php://input'), true);
    $orderData = $input['order'] ?? [];
    
    // Validate required fields
    $requiredFields = ['firstName', 'lastName', 'email', 'phone', 'address', 'city', 'state', 'pincode', 'paymentMethod'];
    foreach ($requiredFields as $field) {
        if (empty($orderData[$field])) {
            throw new Exception(ucfirst(str_replace('_', ' ', $field)) . ' is required');
        }
    }
    
    // Validate email
    if (!filter_var($orderData['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address');
    }
    
    // Validate phone
    if (!preg_match('/^[6-9]\d{9}$/', $orderData['phone'])) {
        throw new Exception('Invalid phone number');
    }
    
    // Validate pincode
    if (!preg_match('/^\d{6}$/', $orderData['pincode'])) {
        throw new Exception('Invalid pincode');
    }
    
    // Validate payment method
    $validPaymentMethods = ['upi', 'card', 'cod'];
    if (!in_array($orderData['paymentMethod'], $validPaymentMethods)) {
        throw new Exception('Invalid payment method');
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Calculate order total
        $subtotal = 0;
        $orderItems = [];
        
        foreach ($_SESSION['cart'] as $productId => $item) {
            // Check product availability and current price
            $stmt = $pdo->prepare("
                SELECT name, brand, price, original_price, stock 
                FROM products 
                WHERE id = ?
            ");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            
            if (!$product) {
                throw new Exception('Product ' . $item['name'] . ' is no longer available');
            }
            
            if ($product['stock'] < $item['quantity']) {
                throw new Exception('Only ' . $product['stock'] . ' items of ' . $product['name'] . ' are available');
            }
            
            $itemTotal = $product['price'] * $item['quantity'];
            $subtotal += $itemTotal;
            
            $orderItems[] = [
                'product_id' => $productId,
                'name' => $product['name'],
                'brand' => $product['brand'],
                'quantity' => $item['quantity'],
                'price' => $product['price'],
                'original_price' => $product['original_price'],
                'total' => $itemTotal
            ];
        }
        
        // Calculate shipping and total
        $shipping = $subtotal >= 999 ? 0 : 99;
        $total = $subtotal + $shipping;
        
        // Create order
        $orderStmt = $pdo->prepare("
            INSERT INTO orders (
                user_id, total, status, payment_method, payment_status, 
                address, phone, notes, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $userId = $_SESSION['user']['id'];
        $status = 'pending';
        $paymentStatus = $orderData['paymentMethod'] === 'cod' ? 'pending' : 'pending';
        
        $address = json_encode([
            'firstName' => $orderData['firstName'],
            'lastName' => $orderData['lastName'],
            'email' => $orderData['email'],
            'address' => $orderData['address'],
            'city' => $orderData['city'],
            'state' => $orderData['state'],
            'pincode' => $orderData['pincode']
        ]);
        
        $orderStmt->execute([
            $userId, $total, $status, $orderData['paymentMethod'], $paymentStatus,
            $address, $orderData['phone'], $orderData['notes'] ?? null
        ]);
        
        $orderId = $pdo->lastInsertId();
        
        // Create order items
        $itemStmt = $pdo->prepare("
            INSERT INTO order_items (
                order_id, product_id, qty, price, product_snapshot
            ) VALUES (?, ?, ?, ?, ?)
        ");
        
        foreach ($orderItems as $item) {
            $productSnapshot = json_encode([
                'name' => $item['name'],
                'brand' => $item['brand'],
                'original_price' => $item['original_price']
            ]);
            
            $itemStmt->execute([
                $orderId, $item['product_id'], $item['quantity'], 
                $item['price'], $productSnapshot
            ]);
            
            // Update product stock
            $updateStockStmt = $pdo->prepare("
                UPDATE products 
                SET stock = stock - ? 
                WHERE id = ?
            ");
            $updateStockStmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Clear cart
        $_SESSION['cart'] = [];
        
        // Commit transaction
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully',
            'order_id' => $orderId,
            'total' => $total
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function viewOrderHistory($pdo) {
    // Check if user is logged in
    if (!isset($_SESSION['user'])) {
        throw new Exception('Please login to view order history');
    }
    
    $userId = $_SESSION['user']['id'];
    $page = max(1, intval($_GET['page'] ?? 1));
    $limit = min(20, max(1, intval($_GET['limit'] ?? 10)));
    $offset = ($page - 1) * $limit;
    
    // Get total count
    $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
    $countStmt->execute([$userId]);
    $total = $countStmt->fetch()['total'];
    
    // Get orders
    $stmt = $pdo->prepare("
        SELECT o.*, 
               COUNT(oi.id) as item_count
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$userId, $limit, $offset]);
    $orders = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'orders' => $orders,
        'pagination' => [
            'currentPage' => $page,
            'totalPages' => ceil($total / $limit),
            'total' => $total,
            'limit' => $limit
        ]
    ]);
}

function viewOrderDetails($pdo) {
    // Check if user is logged in
    if (!isset($_SESSION['user'])) {
        throw new Exception('Please login to view order details');
    }
    
    $orderId = intval($_GET['id'] ?? 0);
    $userId = $_SESSION['user']['id'];
    
    if ($orderId <= 0) {
        throw new Exception('Invalid order ID');
    }
    
    // Get order details
    $orderStmt = $pdo->prepare("
        SELECT * FROM orders 
        WHERE id = ? AND user_id = ?
    ");
    $orderStmt->execute([$orderId, $userId]);
    $order = $orderStmt->fetch();
    
    if (!$order) {
        throw new Exception('Order not found');
    }
    
    // Get order items
    $itemsStmt = $pdo->prepare("
        SELECT oi.*, p.name as current_name, p.image
        FROM order_items oi
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $itemsStmt->execute([$orderId]);
    $items = $itemsStmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'order' => $order,
        'items' => $items
    ]);
}

function cancelOrder($pdo) {
    // Check if user is logged in
    if (!isset($_SESSION['user'])) {
        throw new Exception('Please login to cancel an order');
    }
    
    $orderId = intval($_POST['order_id'] ?? 0);
    $userId = $_SESSION['user']['id'];
    
    if ($orderId <= 0) {
        throw new Exception('Invalid order ID');
    }
    
    // Check if order can be cancelled (only pending orders)
    $stmt = $pdo->prepare("
        SELECT status FROM orders 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$orderId, $userId]);
    $order = $stmt->fetch();
    
    if (!$order) {
        throw new Exception('Order not found');
    }
    
    if ($order['status'] !== 'pending') {
        throw new Exception('Order cannot be cancelled');
    }
    
    // Update order status
    $updateStmt = $pdo->prepare("
        UPDATE orders 
        SET status = 'cancelled', updated_at = NOW()
        WHERE id = ? AND user_id = ?
    ");
    $updateStmt->execute([$orderId, $userId]);
    
    // Restore product stock
    $itemsStmt = $pdo->prepare("
        SELECT product_id, qty FROM order_items WHERE order_id = ?
    ");
    $itemsStmt->execute([$orderId]);
    $items = $itemsStmt->fetchAll();
    
    foreach ($items as $item) {
        $restoreStockStmt = $pdo->prepare("
            UPDATE products 
            SET stock = stock + ? 
            WHERE id = ?
        ");
        $restoreStockStmt->execute([$item['qty'], $item['product_id']]);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Order cancelled successfully'
    ]);
}
?>
