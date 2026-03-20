<?php
// Cyclone Store - SPA Page Router
// This file routes page requests to appropriate PHP partials

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Allowed pages for security
$allowed_pages = [
    'home',
    'listing', 
    'product',
    'cart',
    'checkout',
    'auth'
];

// Get requested page
$page = $_GET['page'] ?? 'home';

// Validate page
if (!in_array($page, $allowed_pages)) {
    http_response_code(404);
    echo '<div class="container py-5"><h2>Page Not Found</h2><p>The page you are looking for does not exist.</p></div>';
    exit;
}

// Include the requested page
$page_file = __DIR__ . '/../pages/' . $page . '.php';

if (file_exists($page_file)) {
    include $page_file;
} else {
    http_response_code(404);
    echo '<div class="container py-5"><h2>Page Not Found</h2><p>The page you are looking for does not exist.</p></div>';
}
?>
