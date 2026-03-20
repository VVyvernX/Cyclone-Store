<?php
// Cyclone Store - Home Page
?>
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content fade-in">
                    <h1 class="text-white">Timeless Watches for Every Style</h1>
                    <p class="lead">Discover our collection of affordable and trendy watches. From classic analog to smart watches, find your perfect timepiece.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#listing" class="btn btn-light btn-lg" data-page="listing">
                            <i class="bi bi-bag-heart me-2"></i>Shop Now
                        </a>
                        <a href="#listing?cat=smart" class="btn btn-outline-light btn-lg" data-page="listing" data-category="smart">
                            <i class="bi bi-cpu me-2"></i>Smart Watches
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="assets/images/hero-watch.jpg" alt="Featured Watch" class="img-fluid rounded-4 shadow-lg" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section section-sm">
    <div class="container">
        <div class="section-header">
            <h2>Shop by Category</h2>
            <p>Find the perfect watch for your lifestyle and budget</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4 col-6">
                <div class="category-card" onclick="SPA.loadPage('listing?cat=analog', true)">
                    <i class="bi bi-clock-history"></i>
                    <h4>Analog Watches</h4>
                    <p>Classic timepieces with elegant designs</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="category-card" onclick="SPA.loadPage('listing?cat=digital', true)">
                    <i class="bi bi-display"></i>
                    <h4>Digital Watches</h4>
                    <p>Modern functionality with digital displays</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="category-card" onclick="SPA.loadPage('listing?cat=smart', true)">
                    <i class="bi bi-smartwatch"></i>
                    <h4>Smart Watches</h4>
                    <p>Connected devices with health tracking</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="category-card" onclick="SPA.loadPage('listing?cat=sports', true)">
                    <i class="bi bi-trophy"></i>
                    <h4>Sports Watches</h4>
                    <p>Durable watches for active lifestyles</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="category-card" onclick="SPA.loadPage('listing?cat=luxury', true)">
                    <i class="bi bi-gem"></i>
                    <h4>Luxury Watches</h4>
                    <p>Premium timepieces for special occasions</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="category-card" onclick="SPA.loadPage('listing', true)">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <h4>All Watches</h4>
                    <p>Browse our complete collection</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Featured Products</h2>
            <p>Handpicked watches from our collection</p>
        </div>
        
        <div class="row g-4" id="featuredProducts">
            <div class="col-md-4">
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="#listing" class="btn btn-primary btn-lg" data-page="listing">
                View All Products <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section section-sm bg-light">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="bi bi-truck fs-1 text-primary"></i>
                    </div>
                    <h5>Free Shipping</h5>
                    <p class="text-muted">On orders above ₹999</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="bi bi-shield-check fs-1 text-success"></i>
                    </div>
                    <h5>Secure Payment</h5>
                    <p class="text-muted">UPI, Card & COD available</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="bi bi-arrow-repeat fs-1 text-warning"></i>
                    </div>
                    <h5>Easy Returns</h5>
                    <p class="text-muted">7-day return policy</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-item">
                    <div class="feature-icon mb-3">
                        <i class="bi bi-headset fs-1 text-info"></i>
                    </div>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">Dedicated customer service</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center">
                    <h2 class="mb-3">Stay Updated</h2>
                    <p class="text-muted mb-4">Subscribe to get special offers and new product updates</p>
                    <form class="row g-3 justify-content-center">
                        <div class="col-md-6">
                            <input type="email" class="form-control form-control-lg" placeholder="Enter your email" required>
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-primary btn-lg">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Load featured products when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadFeaturedProducts();
});

async function loadFeaturedProducts() {
    try {
        const response = await fetch('api/products.php?featured=1&limit=6');
        const products = await response.json();
        
        const container = document.getElementById('featuredProducts');
        if (products && products.length > 0) {
            container.innerHTML = products.map(product => createProductCard(product)).join('');
        } else {
            container.innerHTML = '<div class="col-12"><div class="empty-state"><h3>No featured products</h3><p>Check back later for new arrivals!</p></div></div>';
        }
    } catch (error) {
        console.error('Error loading featured products:', error);
        document.getElementById('featuredProducts').innerHTML = '<div class="col-12"><div class="alert alert-danger">Failed to load featured products</div></div>';
    }
}

function createProductCard(product) {
    const discount = product.original_price && product.original_price > product.price 
        ? Math.round(((product.original_price - product.price) / product.original_price) * 100)
        : 0;
    
    return `
        <div class="col-md-4">
            <div class="card product-card h-100" onclick="SPA.loadPage('product?id=${product.id}', true)">
                <div class="position-relative">
                    <img src="${product.image || 'assets/images/placeholder-watch.jpg'}" class="card-img-top" alt="${product.name}">
                    ${discount > 0 ? `<span class="badge-sale">${discount}% OFF</span>` : ''}
                </div>
                <div class="card-body">
                    <h5 class="card-title">${product.name}</h5>
                    <p class="text-muted small mb-2">${product.brand}</p>
                    <div class="mb-3">
                        <span class="price">₹${parseFloat(product.price).toLocaleString('en-IN')}</span>
                        ${product.original_price && product.original_price > product.price 
                            ? `<span class="price-strike">₹${parseFloat(product.original_price).toLocaleString('en-IN')}</span>`
                            : ''}
                    </div>
                    <button class="btn btn-primary w-100" data-action="add-to-cart" data-product-id="${product.id}">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                </div>
            </div>
        </div>
    `;
}
</script>
