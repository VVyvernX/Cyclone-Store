// Cyclone Store - User Experience Enhancements
// Additional JavaScript for better UX and interactions

document.addEventListener('DOMContentLoaded', function() {
    initializeEnhancements();
});

function initializeEnhancements() {
    // Initialize all enhancement features
    setupSmoothScrolling();
    setupImageLazyLoading();
    setupTooltips();
    setupBackToTop();
    setupSearchSuggestions();
    setupProductQuickView();
    setupWishlistToggle();
    setupCompareProducts();
    setupRecentlyViewed();
    setupNewsletterForm();
    setupContactForm();
    setupLoadingStates();
    setupErrorHandling();
    setupAnalytics();
}

// Smooth scrolling for anchor links
function setupSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').substring(1);
            if (targetId && document.getElementById(targetId)) {
                e.preventDefault();
                document.getElementById(targetId).scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Lazy loading for images
function setupImageLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => {
        img.classList.add('lazy');
        imageObserver.observe(img);
    });
}

// Enhanced tooltips
function setupTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            delay: { show: 300, hide: 100 },
            placement: 'top'
        });
    });
}

// Back to top button
function setupBackToTop() {
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '<i class="bi bi-arrow-up"></i>';
    backToTopBtn.className = 'btn btn-primary back-to-top';
    backToTopBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
        display: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    `;
    
    document.body.appendChild(backToTopBtn);
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'block';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });
    
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Search suggestions
function setupSearchSuggestions() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;
    
    let searchTimeout;
    const suggestionsContainer = document.createElement('div');
    suggestionsContainer.className = 'search-suggestions';
    suggestionsContainer.style.cssText = `
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e9ecef;
        border-top: none;
        max-height: 300px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
    `;
    
    searchInput.parentElement.style.position = 'relative';
    searchInput.parentElement.appendChild(suggestionsContainer);
    
    searchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        const query = e.target.value.trim();
        
        if (query.length < 2) {
            suggestionsContainer.style.display = 'none';
            return;
        }
        
        searchTimeout = setTimeout(() => {
            fetchSearchSuggestions(query);
        }, 300);
    });
    
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            suggestionsContainer.style.display = 'none';
        }
    });
}

async function fetchSearchSuggestions(query) {
    try {
        const response = await fetch(`api/products.php?search=${encodeURIComponent(query)}&limit=5`);
        const result = await response.json();
        
        const suggestionsContainer = document.querySelector('.search-suggestions');
        if (result.success && result.products.length > 0) {
            suggestionsContainer.innerHTML = result.products.map(product => `
                <div class="suggestion-item p-2 border-bottom cursor-pointer hover-bg-light" 
                     onclick="selectSuggestion('${product.name}')">
                    <div class="d-flex align-items-center">
                        <img src="${product.image || 'assets/images/placeholder-watch.jpg'}" 
                             alt="${product.name}" 
                             style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;">
                        <div>
                            <div class="fw-bold">${product.name}</div>
                            <div class="text-muted small">${product.brand} - ₹${parseFloat(product.price).toLocaleString('en-IN')}</div>
                        </div>
                    </div>
                </div>
            `).join('');
            suggestionsContainer.style.display = 'block';
        } else {
            suggestionsContainer.style.display = 'none';
        }
    } catch (error) {
        console.error('Error fetching suggestions:', error);
    }
}

function selectSuggestion(productName) {
    document.getElementById('searchInput').value = productName;
    document.querySelector('.search-suggestions').style.display = 'none';
    document.getElementById('searchForm').dispatchEvent(new Event('submit'));
}

// Product quick view
function setupProductQuickView() {
    document.addEventListener('click', (e) => {
        if (e.target.matches('[data-action="quick-view"]')) {
            e.preventDefault();
            const productId = e.target.dataset.productId;
            showQuickView(productId);
        }
    });
}

async function showQuickView(productId) {
    try {
        const response = await fetch(`api/products.php?action=single&id=${productId}`);
        const result = await response.json();
        
        if (result.success) {
            createQuickViewModal(result.product);
        }
    } catch (error) {
        console.error('Error loading quick view:', error);
    }
}

function createQuickViewModal(product) {
    const modalHtml = `
        <div class="modal fade" id="quickViewModal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${product.name}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="${product.image || 'assets/images/placeholder-watch.jpg'}" 
                                     alt="${product.name}" 
                                     class="img-fluid rounded">
                            </div>
                            <div class="col-md-6">
                                <h6>${product.brand}</h6>
                                <div class="price mb-3">₹${parseFloat(product.price).toLocaleString('en-IN')}</div>
                                <p>${product.description || 'Premium quality timepiece'}</p>
                                <button class="btn btn-primary w-100" data-action="add-to-cart" data-product-id="${product.id}">
                                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if present
    const existingModal = document.getElementById('quickViewModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    const modal = new bootstrap.Modal(document.getElementById('quickViewModal'));
    modal.show();
}

// Wishlist functionality
function setupWishlistToggle() {
    document.addEventListener('click', (e) => {
        if (e.target.matches('[data-action="toggle-wishlist"]')) {
            e.preventDefault();
            const productId = e.target.dataset.productId;
            toggleWishlist(productId, e.target);
        }
    });
}

function toggleWishlist(productId, button) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    const index = wishlist.indexOf(productId);
    
    if (index > -1) {
        wishlist.splice(index, 1);
        button.innerHTML = '<i class="bi bi-heart"></i>';
        button.classList.remove('text-danger');
        showToast('Removed from wishlist', 'info');
    } else {
        wishlist.push(productId);
        button.innerHTML = '<i class="bi bi-heart-fill text-danger"></i>';
        showToast('Added to wishlist', 'success');
    }
    
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateWishlistCount();
}

function updateWishlistCount() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    const count = wishlist.length;
    
    // Update wishlist badge if it exists
    const wishlistBadge = document.getElementById('wishlistBadge');
    if (wishlistBadge) {
        wishlistBadge.textContent = count;
        wishlistBadge.style.display = count > 0 ? 'inline-block' : 'none';
    }
}

// Compare products functionality
function setupCompareProducts() {
    document.addEventListener('click', (e) => {
        if (e.target.matches('[data-action="compare"]')) {
            e.preventDefault();
            const productId = e.target.dataset.productId;
            addToCompare(productId);
        }
    });
}

function addToCompare(productId) {
    let compare = JSON.parse(localStorage.getItem('compare') || '[]');
    
    if (compare.includes(productId)) {
        showToast('Product already in comparison', 'info');
        return;
    }
    
    if (compare.length >= 3) {
        showToast('Maximum 3 products can be compared', 'warning');
        return;
    }
    
    compare.push(productId);
    localStorage.setItem('compare', JSON.stringify(compare));
    showToast('Added to comparison', 'success');
    updateCompareCount();
}

function updateCompareCount() {
    const compare = JSON.parse(localStorage.getItem('compare') || '[]');
    const count = compare.length;
    
    const compareBadge = document.getElementById('compareBadge');
    if (compareBadge) {
        compareBadge.textContent = count;
        compareBadge.style.display = count > 0 ? 'inline-block' : 'none';
    }
}

// Recently viewed products
function setupRecentlyViewed() {
    const currentProductId = getCurrentProductId();
    if (currentProductId) {
        addToRecentlyViewed(currentProductId);
    }
}

function getCurrentProductId() {
    const urlParams = new URLSearchParams(window.location.hash.split('?')[1] || '');
    return urlParams.get('id');
}

function addToRecentlyViewed(productId) {
    let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
    
    // Remove if already exists
    const index = recentlyViewed.indexOf(productId);
    if (index > -1) {
        recentlyViewed.splice(index, 1);
    }
    
    // Add to beginning
    recentlyViewed.unshift(productId);
    
    // Keep only last 10
    if (recentlyViewed.length > 10) {
        recentlyViewed = recentlyViewed.slice(0, 10);
    }
    
    localStorage.setItem('recentlyViewed', JSON.stringify(recentlyViewed));
}

// Newsletter form
function setupNewsletterForm() {
    const newsletterForm = document.querySelector('form[action*="newsletter"]');
    if (!newsletterForm) return;
    
    newsletterForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const email = newsletterForm.querySelector('input[type="email"]').value;
        
        try {
            // Simulate newsletter subscription
            await new Promise(resolve => setTimeout(resolve, 1000));
            showToast('Successfully subscribed to newsletter!', 'success');
            newsletterForm.reset();
        } catch (error) {
            showToast('Failed to subscribe. Please try again.', 'error');
        }
    });
}

// Contact form enhancements
function setupContactForm() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;
    
    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(contactForm);
        const submitBtn = contactForm.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
        
        try {
            // Simulate form submission
            await new Promise(resolve => setTimeout(resolve, 2000));
            showToast('Message sent successfully! We\'ll get back to you soon.', 'success');
            contactForm.reset();
        } catch (error) {
            showToast('Failed to send message. Please try again.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Send Message';
        }
    });
}

// Loading states
function setupLoadingStates() {
    // Add loading states to all buttons with async operations
    document.addEventListener('click', (e) => {
        const button = e.target.closest('button');
        if (button && button.dataset.loading) {
            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
            
            setTimeout(() => {
                button.disabled = false;
                button.innerHTML = originalText;
            }, 2000);
        }
    });
}

// Error handling
function setupErrorHandling() {
    window.addEventListener('error', (e) => {
        console.error('JavaScript error:', e.error);
        showToast('An unexpected error occurred. Please refresh the page.', 'error');
    });
    
    window.addEventListener('unhandledrejection', (e) => {
        console.error('Unhandled promise rejection:', e.reason);
        showToast('A network error occurred. Please check your connection.', 'error');
    });
}

// Simple analytics
function setupAnalytics() {
    // Track page views
    const pageName = window.location.hash.substring(1) || 'home';
    trackEvent('page_view', { page: pageName });
    
    // Track button clicks
    document.addEventListener('click', (e) => {
        const button = e.target.closest('button');
        if (button) {
            const action = button.textContent.trim() || button.dataset.action || 'unknown';
            trackEvent('button_click', { action, page: pageName });
        }
    });
}

function trackEvent(eventName, data) {
    // Store events in localStorage for simple analytics
    const events = JSON.parse(localStorage.getItem('analytics_events') || '[]');
    events.push({
        event: eventName,
        data: data,
        timestamp: new Date().toISOString()
    });
    
    // Keep only last 100 events
    if (events.length > 100) {
        events.splice(0, events.length - 100);
    }
    
    localStorage.setItem('analytics_events', JSON.stringify(events));
}

// Utility function to show toasts (reuses SPA.showToast if available)
function showToast(message, type = 'info') {
    if (typeof SPA !== 'undefined' && SPA.showToast) {
        SPA.showToast(message, type);
    } else {
        // Fallback toast implementation
        console.log(`[${type.toUpperCase()}] ${message}`);
    }
}
