<?php
// Cyclone Store - SPA Shell
// Start session for cart and user data
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cyclone Store - Affordable and trendy watches for everyone">
    <title>Cyclone Store - Watches for Every Style</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/utility.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
</head>
<body>
    <!-- Navigation -->
    <?php include 'pages/navbar.php'; ?>
    
    <!-- Main Content Area - SPA Container -->
    <main id="app" class="min-vh-100">
        <!-- Loading state -->
        <div class="d-flex justify-content-center align-items-center" style="height: 60vh;">
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Loading Cyclone Store...</p>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <?php include 'pages/footer.php'; ?>
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/validation.js" defer></script>
    <script src="assets/js/enhancements.js" defer></script>
    <script src="assets/js/app.js" defer></script>
    
    <!-- Initialize App -->
    <script>
        // Initialize SPA when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof SPA !== 'undefined') {
                SPA.init();
            }
        });
    </script>
</body>
</html>
