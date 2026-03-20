<?php
// Cyclone Store - Shopping Cart Page
?>
<div class="container section">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#home" data-page="home">Home</a></li>
                    <li class="breadcrumb-item active">Shopping Cart</li>
                </ol>
            </nav>
            <h1 class="mb-3">Shopping Cart</h1>
            <p class="text-muted">Review your items and proceed to checkout</p>
        </div>
    </div>

    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div id="cartItems">
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading cart...</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div id="orderSummary">
                        <!-- Order summary will be loaded here -->
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <button class="btn btn-primary btn-lg" onclick="proceedToCheckout()" id="checkoutBtn" disabled>
                            <i class="bi bi-lock me-2"></i>Proceed to Checkout
                        </button>
                        <a href="#listing" class="btn btn-outline-secondary" data-page="listing">
                            <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>

            <!-- Promo Code -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Promo Code</h6>
                </div>
                <div class="card-body">
                    <form id="promoForm" onsubmit="applyPromoCode(event)">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Enter promo code" id="promoCode">
                            <button class="btn btn-outline-primary" type="submit">Apply</button>
                        </div>
                    </form>
                    <div id="promoMessage" class="mt-2"></div>
                </div>
            </div>

            <!-- Trust Badges -->
            <div class="card mt-3">
                <div class="card-body text-center">
                    <h6 class="mb-3">Why Shop With Us?</h6>
                    <div class="row text-center">
                        <div class="col-4">
                            <i class="bi bi-truck fs-3 text-primary"></i>
                            <p class="small mb-0">Free Shipping</p>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-shield-check fs-3 text-success"></i>
                            <p class="small mb-0">Secure Payment</p>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-arrow-repeat fs-3 text-warning"></i>
                            <p class="small mb-0">Easy Returns</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Empty Cart Modal -->
<div class="modal fade" id="emptyCartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
                <h4>Your cart is empty</h4>
                <p class="text-muted">Looks like you haven't added any items to your cart yet.</p>
                <div class="d-grid gap-2 d-md-block">
                    <a href="#listing" class="btn btn-primary" data-page="listing">
                        <i class="bi bi-bag-heart me-2"></i>Start Shopping
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let cartData = null;

// Load cart when page initializes
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
});

async function loadCart() {
    try {
        const response = await fetch('api/cart.php');
        const result = await response.json();
        
        if (result.success) {
            cartData = result;
            displayCartItems(result.items);
            displayOrderSummary(result);
        } else {
            showError(result.message || 'Failed to load cart');
        }
    } catch (error) {
        console.error('Error loading cart:', error);
        showError('Failed to load cart');
    }
}

function displayCartItems(items) {
    const container = document.getElementById('cartItems');
    const checkoutBtn = document.getElementById('checkoutBtn');
    
    if (!items || items.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-cart-x fs-1"></i>
                <h3>Your cart is empty</h3>
                <p>Add some amazing watches to get started!</p>
                <a href="#listing" class="btn btn-primary" data-page="listing">
                    <i class="bi bi-bag-heart me-2"></i>Shop Now
                </a>
            </div>
        `;
        checkoutBtn.disabled = true;
        return;
    }
    
    checkoutBtn.disabled = false;
    
    container.innerHTML = `
        <div class="card">
            <div class="card-body">
                ${items.map(item => createCartItem(item)).join('')}
            </div>
        </div>
    `;
}

function createCartItem(item) {
    const discount = item.original_price && item.original_price > item.price 
        ? Math.round(((item.original_price - item.price) / item.original_price) * 100)
        : 0;
    
    return `
        <div class="cart-item border-bottom pb-3 mb-3" data-item-id="${item.id}">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="${item.image || 'assets/images/placeholder-watch.jpg'}" 
                         alt="${item.name}" 
                         class="img-fluid rounded">
                </div>
                <div class="col-md-4">
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="text-muted small mb-1">${item.brand}</p>
                    ${discount > 0 ? `<span class="badge bg-danger">${discount}% OFF</span>` : ''}
                </div>
                <div class="col-md-2">
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" class="form-control text-center" value="${item.quantity}" min="1" max="10" readonly>
                        <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2 text-end">
                    <div class="price">₹${(parseFloat(item.price) * item.quantity).toLocaleString('en-IN')}</div>
                    ${item.original_price && item.original_price > item.price 
                        ? `<div class="price-strike small">₹${(parseFloat(item.original_price) * item.quantity).toLocaleString('en-IN')}</div>`
                        : ''}
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
}

function displayOrderSummary(cart) {
    const container = document.getElementById('orderSummary');
    
    const subtotal = cart.subtotal || 0;
    const discount = cart.discount || 0;
    const shipping = cart.shipping || 0;
    const total = cart.total || subtotal - discount + shipping;
    
    container.innerHTML = `
        <div class="order-summary">
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal (${cart.count || 0} items)</span>
                <span>₹${parseFloat(subtotal).toLocaleString('en-IN')}</span>
            </div>
            ${discount > 0 ? `
                <div class="d-flex justify-content-between mb-2 text-success">
                    <span>Discount</span>
                    <span>-₹${parseFloat(discount).toLocaleString('en-IN')}</span>
                </div>
            ` : ''}
            <div class="d-flex justify-content-between mb-2">
                <span>Shipping</span>
                <span>${shipping === 0 ? '<span class="text-success">FREE</span>' : '₹' + parseFloat(shipping).toLocaleString('en-IN')}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total</span>
                <span class="fs-5">₹${parseFloat(total).toLocaleString('en-IN')}</span>
            </div>
            ${shipping === 0 ? '<small class="text-success">Free shipping on orders above ₹999</small>' : ''}
        </div>
    `;
}

async function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) {
        removeFromCart(productId);
        return;
    }
    
    if (newQuantity > 10) {
        alert('Maximum quantity allowed is 10');
        return;
    }
    
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update&product_id=${productId}&quantity=${newQuantity}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            loadCart(); // Reload cart to show updated quantities and totals
            await SPA.updateCartBadge(); // Update cart badge in navbar
        } else {
            alert(result.message || 'Failed to update quantity');
        }
    } catch (error) {
        console.error('Error updating quantity:', error);
        alert('Failed to update quantity');
    }
}

async function removeFromCart(productId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    try {
        const response = await fetch('api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=remove&product_id=${productId}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            loadCart(); // Reload cart
            await SPA.updateCartBadge(); // Update cart badge
            SPA.showToast('Item removed from cart', 'success');
        } else {
            alert(result.message || 'Failed to remove item');
        }
    } catch (error) {
        console.error('Error removing item:', error);
        alert('Failed to remove item');
    }
}

function proceedToCheckout() {
    if (!cartData || !cartData.items || cartData.items.length === 0) {
        alert('Your cart is empty');
        return;
    }
    
    SPA.loadPage('checkout', true);
}

function applyPromoCode(event) {
    event.preventDefault();
    
    const promoCode = document.getElementById('promoCode').value.trim();
    const messageDiv = document.getElementById('promoMessage');
    
    if (!promoCode) {
        messageDiv.innerHTML = '<small class="text-danger">Please enter a promo code</small>';
        return;
    }
    
    // Here you would typically validate the promo code with the server
    // For now, we'll simulate a promo code check
    if (promoCode.toUpperCase() === 'SAVE10') {
        messageDiv.innerHTML = '<small class="text-success">Promo code applied! 10% discount</small>';
        // Recalculate order summary with discount
        if (cartData) {
            const discount = cartData.subtotal * 0.1;
            cartData.discount = discount;
            cartData.total = cartData.subtotal - discount + (cartData.shipping || 0);
            displayOrderSummary(cartData);
        }
    } else if (promoCode.toUpperCase() === 'FREESHIP') {
        messageDiv.innerHTML = '<small class="text-success">Free shipping applied!</small>';
        if (cartData) {
            cartData.shipping = 0;
            cartData.total = cartData.subtotal - (cartData.discount || 0);
            displayOrderSummary(cartData);
        }
    } else {
        messageDiv.innerHTML = '<small class="text-danger">Invalid promo code</small>';
    }
}

function showError(message) {
    const container = document.getElementById('cartItems');
    container.innerHTML = `
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            ${message}
        </div>
    `;
}
</script>
