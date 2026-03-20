<?php
// Cyclone Store - Products API
// Handles product listing, search, filtering, and single product details

// Include database connection
require_once '../database/connection.php';

// Set response header
header('Content-Type: application/json');

// Get request parameters
$action = $_GET['action'] ?? 'list';
$productId = $_GET['id'] ?? null;
$category = $_GET['cat'] ?? null;
$search = $_GET['search'] ?? null;
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = min(50, max(1, intval($_GET['limit'] ?? 12)));
$offset = ($page - 1) * $limit;
$featured = $_GET['featured'] ?? null;
$categoryId = $_GET['category_id'] ?? null;
$exclude = $_GET['exclude'] ?? null;
$brands = $_GET['brands'] ?? null;
$priceRange = $_GET['price'] ?? null;

try {
    switch ($action) {
        case 'single':
            if (!$productId) {
                throw new Exception('Product ID is required');
            }
            echo json_encode(getSingleProduct($pdo, $productId));
            break;
            
        case 'list':
        default:
            echo json_encode(getProductsList($pdo, [
                'category' => $category,
                'search' => $search,
                'sort' => $sort,
                'page' => $page,
                'limit' => $limit,
                'offset' => $offset,
                'featured' => $featured,
                'category_id' => $categoryId,
                'exclude' => $exclude,
                'brands' => $brands,
                'priceRange' => $priceRange
            ]));
            break;
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function getSingleProduct($pdo, $productId) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = ? AND p.stock > 0
    ");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    if (!$product) {
        throw new Exception('Product not found');
    }
    
    return [
        'success' => true,
        'product' => $product
    ];
}

function getProductsList($pdo, $params) {
    $where = ['p.stock > 0'];
    $bindings = [];
    
    // Build WHERE clauses
    if (!empty($params['category'])) {
        $where[] = 'c.slug = ?';
        $bindings[] = $params['category'];
    }
    
    if (!empty($params['categoryId'])) {
        $where[] = 'p.category_id = ?';
        $bindings[] = $params['categoryId'];
    }
    
    if (!empty($params['exclude'])) {
        $where[] = 'p.id != ?';
        $bindings[] = $params['exclude'];
    }
    
    if (!empty($params['search'])) {
        $where[] = '(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)';
        $searchTerm = '%' . $params['search'] . '%';
        $bindings[] = $searchTerm;
        $bindings[] = $searchTerm;
        $bindings[] = $searchTerm;
    }
    
    if (!empty($params['brands'])) {
        $brandList = explode(',', $params['brands']);
        $placeholders = str_repeat('?,', count($brandList) - 1) . '?';
        $where[] = "p.brand IN ($placeholders)";
        $bindings = array_merge($bindings, $brandList);
    }
    
    if (!empty($params['priceRange'])) {
        switch ($params['priceRange']) {
            case '0-2000':
                $where[] = 'p.price <= 2000';
                break;
            case '2000-5000':
                $where[] = 'p.price BETWEEN 2000 AND 5000';
                break;
            case '5000-10000':
                $where[] = 'p.price BETWEEN 5000 AND 10000';
                break;
            case '10000+':
                $where[] = 'p.price > 10000';
                break;
        }
    }
    
    if ($params['featured']) {
        $where[] = 'p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)';
    }
    
    $whereClause = implode(' AND ', $where);
    
    // Build ORDER BY clause
    $orderBy = match ($params['sort']) {
        'price_asc' => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'name_asc' => 'p.name ASC',
        'name_desc' => 'p.name DESC',
        default => 'p.created_at DESC'
    };
    
    // Get total count for pagination
    $countSql = "
        SELECT COUNT(*) as total
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $whereClause
    ";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($bindings);
    $total = $countStmt->fetch()['total'];
    
    // Get products
    $sql = "
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $whereClause
        ORDER BY $orderBy
        LIMIT ? OFFSET ?
    ";
    $bindings[] = $params['limit'];
    $bindings[] = $params['offset'];
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($bindings);
    $products = $stmt->fetchAll();
    
    // Calculate pagination info
    $totalPages = ceil($total / $params['limit']);
    
    return [
        'success' => true,
        'products' => $products,
        'pagination' => [
            'currentPage' => $params['page'],
            'totalPages' => $totalPages,
            'total' => $total,
            'limit' => $params['limit'],
            'hasNext' => $params['page'] < $totalPages,
            'hasPrev' => $params['page'] > 1
        ]
    ];
}
?>
