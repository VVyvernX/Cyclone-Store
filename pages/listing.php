<?php
// Cyclone Store - Product Listing Page
?>
<div class="container section">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#home" data-page="home">Home</a></li>
                    <li class="breadcrumb-item active">Products</li>
                </ol>
            </nav>
            <h1 class="mb-3">All Watches</h1>
            <p class="text-muted">Discover our complete collection of timepieces</p>
        </div>
    </div>

    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="filter-panel">
                <h5>Filters</h5>
                
                <!-- Categories -->
                <div class="filter-group">
                    <label>Categories</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="analog" id="catAnalog">
                        <label class="form-check-label" for="catAnalog">Analog Watches</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="digital" id="catDigital">
                        <label class="form-check-label" for="catDigital">Digital Watches</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="smart" id="catSmart">
                        <label class="form-check-label" for="catSmart">Smart Watches</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="sports" id="catSports">
                        <label class="form-check-label" for="catSports">Sports Watches</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="luxury" id="catLuxury">
                        <label class="form-check-label" for="catLuxury">Luxury Watches</label>
                    </div>
                </div>

                <!-- Price Range -->
                <div class="filter-group">
                    <label>Price Range</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="price" value="0-2000" id="price1">
                        <label class="form-check-label" for="price1">Under ₹2,000</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="price" value="2000-5000" id="price2">
                        <label class="form-check-label" for="price2">₹2,000 - ₹5,000</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="price" value="5000-10000" id="price3">
                        <label class="form-check-label" for="price3">₹5,000 - ₹10,000</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="price" value="10000+" id="price4">
                        <label class="form-check-label" for="price4">Above ₹10,000</label>
                    </div>
                </div>

                <!-- Brands -->
                <div class="filter-group">
                    <label>Brands</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Titan" id="brandTitan">
                        <label class="form-check-label" for="brandTitan">Titan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Casio" id="brandCasio">
                        <label class="form-check-label" for="brandCasio">Casio</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Noise" id="brandNoise">
                        <label class="form-check-label" for="brandNoise">Noise</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="Fire-Boltt" id="brandFireBoltt">
                        <label class="form-check-label" for="brandFireBoltt">Fire-Boltt</label>
                    </div>
                </div>

                <button class="btn btn-outline-primary w-100" onclick="applyFilters()">
                    <i class="bi bi-funnel me-2"></i>Apply Filters
                </button>
                <button class="btn btn-link w-100 mt-2" onclick="clearFilters()">Clear All</button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <!-- Sort and View Options -->
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">
                        Showing <span id="productCount">0</span> products
                    </p>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <select class="form-select" id="sortSelect" onchange="sortProducts()">
                            <option value="newest">Newest First</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="name_asc">Name: A to Z</option>
                        </select>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary active" onclick="setView('grid')">
                                <i class="bi bi-grid-3x3-gap"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setView('list')">
                                <i class="bi bi-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Container -->
            <div class="row g-4" id="productsContainer">
                <div class="col-12">
                    <div class="loading-spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Product pagination">
                        <ul class="pagination justify-content-center" id="pagination">
                            <!-- Pagination will be generated dynamically -->
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentPage = 1;
let currentFilters = {
    category: '',
    search: '',
    sort: 'newest',
    price: '',
    brands: []
};

// Load products when page initializes
document.addEventListener('DOMContentLoaded', function() {
    // Parse URL parameters
    const urlParams = new URLSearchParams(window.location.hash.split('?')[1] || '');
    currentFilters.category = urlParams.get('cat') || '';
    currentFilters.search = urlParams.get('search') || '';
    
    // Update UI based on URL parameters
    if (currentFilters.category) {
        document.querySelector(`input[value="${currentFilters.category}"]`).checked = true;
    }
    if (currentFilters.search) {
        document.getElementById('searchInput').value = currentFilters.search;
    }
    
    loadProducts();
});

async function loadProducts(page = 1) {
    try {
        currentPage = page;
        
        // Build query string
        const params = new URLSearchParams();
        if (currentFilters.category) params.append('cat', currentFilters.category);
        if (currentFilters.search) params.append('search', currentFilters.search);
        if (currentFilters.sort) params.append('sort', currentFilters.sort);
        if (currentFilters.price) params.append('price', currentFilters.price);
        if (currentFilters.brands.length > 0) params.append('brands', currentFilters.brands.join(','));
        params.append('page', page);
        
        const response = await fetch(`api/products.php?${params.toString()}`);
        const result = await response.json();
        
        if (result.success) {
            displayProducts(result.products);
            updateProductCount(result.total);
            updatePagination(result.currentPage, result.totalPages);
        } else {
            showError(result.message || 'Failed to load products');
        }
    } catch (error) {
        console.error('Error loading products:', error);
        showError('Failed to load products');
    }
}

function displayProducts(products) {
    const container = document.getElementById('productsContainer');
    
    if (products.length === 0) {
        container.innerHTML = `
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h3>No products found</h3>
                    <p>Try adjusting your filters or search terms</p>
                    <button class="btn btn-primary" onclick="clearFilters()">Clear Filters</button>
                </div>
            </div>
        `;
        return;
    }
    
    container.innerHTML = products.map(product => createProductCard(product)).join('');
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
                    ${product.stock <= 5 ? '<span class="badge-new">Low Stock</span>' : ''}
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

function updateProductCount(total) {
    document.getElementById('productCount').textContent = total;
}

function updatePagination(current, total) {
    const pagination = document.getElementById('pagination');
    
    if (total <= 1) {
        pagination.innerHTML = '';
        return;
    }
    
    let html = '';
    
    // Previous button
    html += `<li class="page-item ${current === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="loadProducts(${current - 1}); return false;">Previous</a>
    </li>`;
    
    // Page numbers
    for (let i = 1; i <= total; i++) {
        if (i === 1 || i === total || (i >= current - 1 && i <= current + 1)) {
            html += `<li class="page-item ${i === current ? 'active' : ''}">
                <a class="page-link" href="#" onclick="loadProducts(${i}); return false;">${i}</a>
            </li>`;
        } else if (i === current - 2 || i === current + 2) {
            html += `<li class="page-item disabled"><a class="page-link" href="#">...</a></li>`;
        }
    }
    
    // Next button
    html += `<li class="page-item ${current === total ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="loadProducts(${current + 1}); return false;">Next</a>
    </li>`;
    
    pagination.innerHTML = html;
}

function sortProducts() {
    const sortValue = document.getElementById('sortSelect').value;
    currentFilters.sort = sortValue;
    loadProducts(1);
}

function applyFilters() {
    // Get selected categories
    const selectedCategories = Array.from(document.querySelectorAll('input[type="checkbox"][value]:checked'))
        .map(cb => cb.value);
    
    // Get selected price range
    const selectedPrice = document.querySelector('input[name="price"]:checked');
    
    currentFilters.category = selectedCategories.includes('analog') ? 'analog' : 
                               selectedCategories.includes('digital') ? 'digital' :
                               selectedCategories.includes('smart') ? 'smart' :
                               selectedCategories.includes('sports') ? 'sports' :
                               selectedCategories.includes('luxury') ? 'luxury' : '';
    
    currentFilters.price = selectedPrice ? selectedPrice.value : '';
    currentFilters.brands = selectedCategories.filter(cat => 
        ['Titan', 'Casio', 'Noise', 'Fire-Boltt'].includes(cat)
    );
    
    loadProducts(1);
}

function clearFilters() {
    // Clear all checkboxes and radio buttons
    document.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(input => {
        input.checked = false;
    });
    
    // Reset filters
    currentFilters = {
        category: '',
        search: '',
        sort: 'newest',
        price: '',
        brands: []
    };
    
    // Reset sort select
    document.getElementById('sortSelect').value = 'newest';
    
    loadProducts(1);
}

function setView(view) {
    // Toggle view buttons
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.closest('.btn').classList.add('active');
    
    // Here you could implement different view layouts
    console.log('Switching to view:', view);
}

function showError(message) {
    const container = document.getElementById('productsContainer');
    container.innerHTML = `
        <div class="col-12">
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                ${message}
            </div>
        </div>
    `;
}
</script>
