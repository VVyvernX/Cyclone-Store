<?php
// Cyclone Store - Product Detail Page
?>
<div class="container section">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#home" data-page="home">Home</a></li>
            <li class="breadcrumb-item"><a href="#listing" data-page="listing">Products</a></li>
            <li class="breadcrumb-item active">Product Details</li>
        </ol>
    </nav>

    <!-- Product Container -->
    <div class="row" id="productContainer">
        <div class="col-12">
            <div class="loading-spinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading product...</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Related Products</h3>
            <div class="row g-4" id="relatedProducts">
                <div class="col-md-4">
                    <div class="loading-spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Product Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<script>
let currentProduct = null;

// Load product when page initializes
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.hash.split('?')[1] || '');
    const productId = urlParams.get('id');
    
    if (productId) {
        loadProduct(productId);
    } else {
        showError('Product ID not found');
    }
});

async function loadProduct(productId) {
    try {
        const response = await fetch(`api/products.php?id=${productId}`);
        const result = await response.json();
        
        if (result.success && result.product) {
            currentProduct = result.product;
            displayProduct(result.product);
            loadRelatedProducts(result.product.category_id, productId);
        } else {
            showError(result.message || 'Product not found');
        }
    } catch (error) {
        console.error('Error loading product:', error);
        showError('Failed to load product');
    }
}

function displayProduct(product) {
    const container = document.getElementById('productContainer');
    
    const discount = product.original_price && product.original_price > product.price 
        ? Math.round(((product.original_price - product.price) / product.original_price) * 100)
        : 0;
    
    container.innerHTML = `
        <div class="col-lg-6 mb-4">
            <!-- Product Images -->
            <div class="product-gallery">
                <div class="main-image mb-3">
                    <img src="${product.image || 'assets/images/placeholder-watch.jpg'}" 
                         alt="${product.name}" 
                         class="img-fluid rounded cursor-pointer"
                         onclick="openImageModal('${product.image || 'assets/images/placeholder-watch.jpg'}')"
                         id="mainImage">
                </div>
                <div class="thumbnail-images d-flex gap-2">
                    <img src="${product.image || 'assets/images/placeholder-watch.jpg'}" 
                         alt="${product.name}" 
                         class="img-thumbnail cursor-pointer"
                         style="width: 80px; height: 80px; object-fit: cover;"
                         onclick="changeMainImage('${product.image || 'assets/images/placeholder-watch.jpg'}')">
                    <!-- Additional thumbnail images would go here -->
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <!-- Product Info -->
            <div class="product-info">
                <h1 class="mb-2">${product.name}</h1>
                <p class="text-muted mb-3">${product.brand}</p>
                
                <!-- Price Section -->
                <div class="price-section mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="price fs-2">₹${parseFloat(product.price).toLocaleString('en-IN')}</span>
                        ${product.original_price && product.original_price > product.price 
                            ? `
                                <span class="price-strike fs-4">₹${parseFloat(product.original_price).toLocaleString('en-IN')}</span>
                                <span class="badge bg-danger fs-6">${discount}% OFF</span>
                            `
                            : ''}
                    </div>
                    <small class="text-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Inclusive of all taxes
                    </small>
                </div>
                
                <!-- Stock Status -->
                <div class="stock-status mb-4">
                    ${product.stock > 10 
                        ? '<span class="text-success"><i class="bi bi-check-circle me-1"></i>In Stock</span>'
                        : product.stock > 0 
                            ? '<span class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Only ' + product.stock + ' left</span>'
                            : '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>Out of Stock</span>'
                    }
                </div>
                
                <!-- Product Description -->
                <div class="product-description mb-4">
                    <h5>Description</h5>
                    <p>${product.description || 'A premium quality timepiece that combines style and functionality. Perfect for any occasion.'}</p>
                </div>
                
                <!-- Product Features -->
                <div class="product-features mb-4">
                    <h5>Features</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Premium Quality Materials</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Water Resistant</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>1 Year Warranty</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Free Shipping</li>
                    </ul>
                </div>
                
                <!-- Action Buttons -->
                <div class="product-actions mb-4">
                    <div class="row g-2">
                        <div class="col-12">
                            <button class="btn btn-primary btn-lg w-100" 
                                    data-action="add-to-cart" 
                                    data-product-id="${product.id}"
                                    ${product.stock <= 0 ? 'disabled' : ''}>
                                <i class="bi bi-cart-plus me-2"></i>
                                ${product.stock <= 0 ? 'Out of Stock' : 'Add to Cart'}
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-secondary w-100" onclick="addToWishlist(${product.id})">
                                <i class="bi bi-heart me-2"></i>Wishlist
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-secondary w-100" onclick="shareProduct(${product.id})">
                                <i class="bi bi-share me-2"></i>Share
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product Meta -->
                <div class="product-meta">
                    <hr>
                    <div class="row text-muted small">
                        <div class="col-6">
                            <strong>SKU:</strong> ${product.sku || 'WTCH' + String(product.id).padStart(6, '0')}
                        </div>
                        <div class="col-6">
                            <strong>Category:</strong> ${product.category_name || 'Watches'}
                        </div>
                        <div class="col-6 mt-2">
                            <strong>Brand:</strong> ${product.brand}
                        </div>
                        <div class="col-6 mt-2">
                            <strong>Availability:</strong> ${product.stock > 0 ? 'In Stock' : 'Out of Stock'}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

async function loadRelatedProducts(categoryId, currentProductId) {
    try {
        const response = await fetch(`api/products.php?category_id=${categoryId}&exclude=${currentProductId}&limit=4`);
        const result = await response.json();
        
        const container = document.getElementById('relatedProducts');
        
        if (result.success && result.products.length > 0) {
            container.innerHTML = result.products.map(product => createRelatedProductCard(product)).join('');
        } else {
            container.innerHTML = '<p class="text-muted text-center">No related products found</p>';
        }
    } catch (error) {
        console.error('Error loading related products:', error);
        document.getElementById('relatedProducts').innerHTML = '<p class="text-danger text-center">Failed to load related products</p>';
    }
}

function createRelatedProductCard(product) {
    const discount = product.original_price && product.original_price > product.price 
        ? Math.round(((product.original_price - product.price) / product.original_price) * 100)
        : 0;
    
    return `
        <div class="col-md-6 col-lg-3">
            <div class="card product-card h-100" onclick="SPA.loadPage('product?id=${product.id}', true)">
                <div class="position-relative">
                    <img src="${product.image || 'assets/images/placeholder-watch.jpg'}" class="card-img-top" alt="${product.name}">
                    ${discount > 0 ? `<span class="badge-sale">${discount}% OFF</span>` : ''}
                </div>
                <div class="card-body">
                    <h6 class="card-title">${product.name}</h6>
                    <p class="text-muted small mb-2">${product.brand}</p>
                    <div class="mb-2">
                        <span class="price">₹${parseFloat(product.price).toLocaleString('en-IN')}</span>
                        ${product.original_price && product.original_price > product.price 
                            ? `<span class="price-strike small">₹${parseFloat(product.original_price).toLocaleString('en-IN')}</span>`
                            : ''}
                    </div>
                    <button class="btn btn-sm btn-primary w-100" data-action="add-to-cart" data-product-id="${product.id}">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    `;
}

function changeMainImage(imageSrc) {
    document.getElementById('mainImage').src = imageSrc;
}

function openImageModal(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}

function addToWishlist(productId) {
    // Implement wishlist functionality
    alert('Wishlist functionality coming soon!');
}

function shareProduct(productId) {
    if (navigator.share) {
        navigator.share({
            title: currentProduct.name,
            text: currentProduct.description,
            url: window.location.href
        });
    } else {
        // Fallback - copy to clipboard
        navigator.clipboard.writeText(window.location.href);
        alert('Product link copied to clipboard!');
    }
}

function showError(message) {
    const container = document.getElementById('productContainer');
    container.innerHTML = `
        <div class="col-12">
            <div class="alert alert-danger text-center">
                <i class="bi bi-exclamation-triangle me-2"></i>
                ${message}
            </div>
            <div class="text-center mt-3">
                <a href="#listing" class="btn btn-primary" data-page="listing">
                    <i class="bi bi-arrow-left me-2"></i>Back to Products
                </a>
            </div>
        </div>
    `;
}
</script>
