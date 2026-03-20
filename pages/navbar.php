<?php
// Cyclone Store - Navigation Bar
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand fw-bold text-white" href="#home" data-page="home">
            <i class="bi bi-lightning-charge-fill me-2"></i>
            Cyclone Store
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="#home" data-page="home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="#listing" data-page="listing">Products</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        Categories
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#listing?cat=analog" data-page="listing" data-category="analog">Analog Watches</a></li>
                        <li><a class="dropdown-item" href="#listing?cat=digital" data-page="listing" data-category="digital">Digital Watches</a></li>
                        <li><a class="dropdown-item" href="#listing?cat=smart" data-page="listing" data-category="smart">Smart Watches</a></li>
                        <li><a class="dropdown-item" href="#listing?cat=sports" data-page="listing" data-category="sports">Sports Watches</a></li>
                        <li><a class="dropdown-item" href="#listing?cat=luxury" data-page="listing" data-category="luxury">Luxury Watches</a></li>
                    </ul>
                </li>
            </ul>

            <!-- Search Bar -->
            <form class="d-flex me-3" role="search" id="searchForm">
                <input class="form-control me-2" type="search" placeholder="Search watches..." aria-label="Search" id="searchInput">
                <button class="btn btn-outline-light" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <!-- User Actions -->
            <ul class="navbar-nav">
                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link text-white position-relative" href="#cart" data-page="cart">
                        <i class="bi bi-cart3"></i>
                        Cart
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartBadge">
                            0
                        </span>
                    </a>
                </li>
                
                <!-- User Account -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (isset($_SESSION['user'])): ?>
                            <li><a class="dropdown-item" href="#profile">
                                <i class="bi bi-person me-2"></i><?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                            </a></li>
                            <li><a class="dropdown-item" href="#orders">
                                <i class="bi bi-box-seam me-2"></i>My Orders
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" id="logoutBtn">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="#auth" data-page="auth">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login / Register
                            </a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
