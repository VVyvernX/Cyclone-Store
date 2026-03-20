<?php
// Cyclone Store - Checkout Page
?>
<div class="container section">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#home" data-page="home">Home</a></li>
                    <li class="breadcrumb-item"><a href="#cart" data-page="cart">Cart</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ol>
            </nav>
            <h1 class="mb-3">Checkout</h1>
            <p class="text-muted">Complete your order details</p>
        </div>
    </div>

    <!-- Checkout Progress -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="progress" style="height: 30px;">
                <div class="progress-bar bg-success" style="width: 33%">Cart</div>
                <div class="progress-bar bg-primary" style="width: 33%">Checkout</div>
                <div class="progress-bar" style="width: 34%">Complete</div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small class="text-muted">Cart</small>
                <small class="text-primary fw-bold">Checkout</small>
                <small class="text-muted">Complete</small>
            </div>
        </div>
    </div>

    <form id="checkoutForm" onsubmit="placeOrder(event)">
        <div class="row">
            <!-- Shipping Information -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-truck me-2"></i>Shipping Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="firstName" name="firstName" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="lastName" name="lastName" required>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-12">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="9876543210" required>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Street Address *</label>
                                <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            <div class="col-md-4">
                                <label for="state" class="form-label">State *</label>
                                <select class="form-select" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                    <option value="Assam">Assam</option>
                                    <option value="Bihar">Bihar</option>
                                    <option value="Chhattisgarh">Chhattisgarh</option>
                                    <option value="Goa">Goa</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Haryana">Haryana</option>
                                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                                    <option value="Jharkhand">Jharkhand</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Kerala">Kerala</option>
                                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Manipur">Manipur</option>
                                    <option value="Meghalaya">Meghalaya</option>
                                    <option value="Mizoram">Mizoram</option>
                                    <option value="Nagaland">Nagaland</option>
                                    <option value="Odisha">Odisha</option>
                                    <option value="Punjab">Punjab</option>
                                    <option value="Rajasthan">Rajasthan</option>
                                    <option value="Sikkim">Sikkim</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Telangana">Telangana</option>
                                    <option value="Tripura">Tripura</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="Uttarakhand">Uttarakhand</option>
                                    <option value="West Bengal">West Bengal</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="pincode" class="form-label">PIN Code *</label>
                                <input type="text" class="form-control" id="pincode" name="pincode" maxlength="6" required>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="saveAddress">
                                    <label class="form-check-label" for="saveAddress">
                                        Save this address for future orders
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-credit-card me-2"></i>Payment Method
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="payment-options">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="upi" value="upi" checked>
                                <label class="form-check-label d-flex align-items-center" for="upi">
                                    <i class="bi bi-phone me-2"></i>
                                    <div>
                                        <strong>UPI Payment</strong>
                                        <small class="d-block text-muted">Pay using any UPI app</small>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="card" value="card">
                                <label class="form-check-label d-flex align-items-center" for="card">
                                    <i class="bi bi-credit-card me-2"></i>
                                    <div>
                                        <strong>Debit/Credit Card</strong>
                                        <small class="d-block text-muted">Visa, Mastercard, Rupay</small>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="cod" value="cod">
                                <label class="form-check-label d-flex align-items-center" for="cod">
                                    <i class="bi bi-cash me-2"></i>
                                    <div>
                                        <strong>Cash on Delivery</strong>
                                        <small class="d-block text-muted">Pay when you receive</small>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- UPI Payment Details -->
                        <div id="upiDetails" class="payment-details mt-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="upiId" class="form-label">UPI ID</label>
                                    <input type="text" class="form-control" id="upiId" placeholder="yourname@upi">
                                </div>
                                <div class="col-md-6">
                                    <label for="upiApp" class="form-label">UPI App</label>
                                    <select class="form-select" id="upiApp">
                                        <option value="">Select App</option>
                                        <option value="gpay">Google Pay</option>
                                        <option value="phonepe">PhonePe</option>
                                        <option value="paytm">Paytm</option>
                                        <option value="bhim">BHIM</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Card Payment Details -->
                        <div id="cardDetails" class="payment-details mt-3" style="display: none;">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="cardNumber" class="form-label">Card Number</label>
                                    <input type="text" class="form-control" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                <div class="col-md-6">
                                    <label for="cardExpiry" class="form-label">Expiry Date</label>
                                    <input type="text" class="form-control" id="cardExpiry" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-md-6">
                                    <label for="cardCvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cardCvv" placeholder="123" maxlength="3">
                                </div>
                                <div class="col-12">
                                    <label for="cardName" class="form-label">Cardholder Name</label>
                                    <input type="text" class="form-control" id="cardName" placeholder="Name on card">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-chat-text me-2"></i>Order Notes (Optional)
                        </h5>
                    </div>
                    <div class="card-body">
                        <textarea class="form-control" id="orderNotes" rows="3" placeholder="Special instructions for delivery..."></textarea>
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
                        <div id="checkoutOrderSummary">
                            <div class="loading-spinner">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-primary btn-lg" id="placeOrderBtn">
                                <i class="bi bi-lock me-2"></i>Place Order
                            </button>
                            <a href="#cart" class="btn btn-outline-secondary" data-page="cart">
                                <i class="bi bi-arrow-left me-2"></i>Back to Cart
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Security Badge -->
                <div class="card mt-3">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-check fs-1 text-success mb-2"></i>
                        <h6>Secure Checkout</h6>
                        <p class="small text-muted">Your payment information is encrypted and secure. We never store your card details.</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let checkoutData = null;

// Initialize checkout page
document.addEventListener('DOMContentLoaded', function() {
    loadCartSummary();
    setupPaymentMethodToggle();
    setupFormValidation();
});

async function loadCartSummary() {
    try {
        const response = await fetch('api/cart.php');
        const result = await response.json();
        
        if (result.success && result.items && result.items.length > 0) {
            checkoutData = result;
            displayCheckoutOrderSummary(result);
        } else {
            // Redirect to cart if empty
            SPA.loadPage('cart', true);
            SPA.showToast('Your cart is empty', 'warning');
        }
    } catch (error) {
        console.error('Error loading cart summary:', error);
        SPA.showToast('Failed to load cart', 'error');
    }
}

function displayCheckoutOrderSummary(cart) {
    const container = document.getElementById('checkoutOrderSummary');
    
    const subtotal = cart.subtotal || 0;
    const discount = cart.discount || 0;
    const shipping = cart.shipping || 0;
    const total = cart.total || subtotal - discount + shipping;
    
    container.innerHTML = `
        <div class="order-summary">
            <!-- Cart Items Summary -->
            <div class="mb-3">
                <h6 class="mb-2">Order Items (${cart.count} items)</h6>
                ${cart.items.map(item => `
                    <div class="d-flex justify-content-between mb-2 small">
                        <span>${item.name} x ${item.quantity}</span>
                        <span>₹${(parseFloat(item.price) * item.quantity).toLocaleString('en-IN')}</span>
                    </div>
                `).join('')}
            </div>
            
            <hr>
            
            <!-- Price Breakdown -->
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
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
        </div>
    `;
}

function setupPaymentMethodToggle() {
    const paymentMethods = document.querySelectorAll('input[name="paymentMethod"]');
    const upiDetails = document.getElementById('upiDetails');
    const cardDetails = document.getElementById('cardDetails');
    
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            // Hide all payment details
            upiDetails.style.display = 'none';
            cardDetails.style.display = 'none';
            
            // Show relevant payment details
            if (this.value === 'upi') {
                upiDetails.style.display = 'block';
            } else if (this.value === 'card') {
                cardDetails.style.display = 'block';
            }
        });
    });
}

function setupFormValidation() {
    const form = document.getElementById('checkoutForm');
    const cardNumber = document.getElementById('cardNumber');
    const cardExpiry = document.getElementById('cardExpiry');
    const cardCvv = document.getElementById('cardCvv');
    const pincode = document.getElementById('pincode');
    const phone = document.getElementById('phone');
    
    // Card number formatting
    cardNumber.addEventListener('input', function() {
        let value = this.value.replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        this.value = formattedValue;
    });
    
    // Card expiry formatting
    cardExpiry.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4);
        }
        this.value = value;
    });
    
    // CVV validation
    cardCvv.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');
    });
    
    // Pincode validation
    pincode.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');
    });
    
    // Phone validation
    phone.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');
    });
}

async function placeOrder(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = document.getElementById('placeOrderBtn');
    
    // Basic validation
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    // Disable submit button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    
    try {
        // Collect form data
        const formData = new FormData(form);
        const orderData = {
            shipping: {
                firstName: formData.get('firstName'),
                lastName: formData.get('lastName'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                address: formData.get('address'),
                city: formData.get('city'),
                state: formData.get('state'),
                pincode: formData.get('pincode')
            },
            paymentMethod: formData.get('paymentMethod'),
            notes: document.getElementById('orderNotes').value,
            total: checkoutData.total
        };
        
        // Add payment details if applicable
        if (orderData.paymentMethod === 'upi') {
            orderData.upiId = document.getElementById('upiId').value;
            orderData.upiApp = document.getElementById('upiApp').value;
        } else if (orderData.paymentMethod === 'card') {
            orderData.cardLast4 = document.getElementById('cardNumber').value.slice(-4);
        }
        
        // Submit order
        const response = await fetch('api/orders.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'place',
                order: orderData
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            SPA.showToast('Order placed successfully!', 'success');
            // Redirect to order confirmation or home
            setTimeout(() => {
                SPA.loadPage('home', true);
            }, 2000);
        } else {
            throw new Error(result.message || 'Failed to place order');
        }
        
    } catch (error) {
        console.error('Error placing order:', error);
        SPA.showToast(error.message || 'Failed to place order', 'error');
    } finally {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-lock me-2"></i>Place Order';
    }
}
</script>
