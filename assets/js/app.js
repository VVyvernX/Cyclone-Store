// Cyclone Store - SPA Core JavaScript
// Handles page routing, navigation, and dynamic content loading

const SPA = {
    currentPage: null,
    isLoading: false,

    // Initialize the SPA
    init() {
        console.log('Cyclone Store SPA initializing...');
        
        // Set up event listeners
        this.setupNavigation();
        this.setupSearch();
        this.setupCartActions();
        this.setupAuthActions();
        
        // Handle browser back/forward
        window.addEventListener('popstate', (e) => {
            if (e.state && e.state.page) {
                this.loadPage(e.state.page, false);
            }
        });

        // Load initial page from hash or default to home
        const hash = window.location.hash.substring(1) || 'home';
        this.loadPage(hash, false);
    },

    // Setup navigation event listeners
    setupNavigation() {
        // Handle navigation clicks
        document.addEventListener('click', (e) => {
            const link = e.target.closest('[data-page]');
            if (link) {
                e.preventDefault();
                const page = link.dataset.page;
                const category = link.dataset.category;
                const productId = link.dataset.productId;
                
                let pageWithParams = page;
                if (category) pageWithParams += `?cat=${category}`;
                if (productId) pageWithParams += `&id=${productId}`;
                
                this.loadPage(pageWithParams, true);
            }
        });

        // Handle search form
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const searchInput = document.getElementById('searchInput');
                const query = searchInput.value.trim();
                if (query) {
                    this.loadPage(`listing?search=${encodeURIComponent(query)}`, true);
                }
            });
        }
    },

    // Setup search functionality
    setupSearch() {
        // Live search could be implemented here
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const query = e.target.value.trim();
                
                if (query.length > 2) {
                    searchTimeout = setTimeout(() => {
                        this.performLiveSearch(query);
                    }, 300);
                }
            });
        }
    },

    // Setup cart action listeners
    setupCartActions() {
        document.addEventListener('click', async (e) => {
            if (e.target.matches('[data-action="add-to-cart"]')) {
                e.preventDefault();
                const productId = e.target.dataset.productId;
                await this.addToCart(productId);
            }
            
            if (e.target.matches('[data-action="remove-from-cart"]')) {
                e.preventDefault();
                const productId = e.target.dataset.productId;
                await this.removeFromCart(productId);
            }
            
            if (e.target.matches('[data-action="update-cart-qty"]')) {
                e.preventDefault();
                const productId = e.target.dataset.productId;
                const qty = e.target.dataset.qty;
                await this.updateCartQuantity(productId, qty);
            }
        });
    },

    // Setup auth action listeners
    setupAuthActions() {
        document.addEventListener('click', async (e) => {
            if (e.target.matches('#logoutBtn')) {
                e.preventDefault();
                await this.logout();
            }
        });

        // Handle auth forms
        document.addEventListener('submit', async (e) => {
            if (e.target.matches('#loginForm')) {
                e.preventDefault();
                await this.handleLogin(e.target);
            }
            
            if (e.target.matches('#registerForm')) {
                e.preventDefault();
                await this.handleRegister(e.target);
            }
        });
    },

    // Load a page dynamically
    async loadPage(page, updateHistory = true) {
        if (this.isLoading) return;
        
        this.isLoading = true;
        this.showLoading();

        try {
            // Parse page and parameters
            const [pageName, ...params] = page.split('?');
            const queryParams = params.length > 0 ? '?' + params.join('?') : '';
            
            // Fetch page content
            const response = await fetch(`api/router.php?page=${pageName}${queryParams}`);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const html = await response.text();
            
            // Update content
            const app = document.getElementById('app');
            app.innerHTML = html;
            
            // Update browser history
            if (updateHistory) {
                const state = { page };
                history.pushState(state, '', `#${page}`);
            }
            
            // Update active navigation
            this.updateActiveNav(pageName);
            
            // Re-initialize page-specific scripts
            this.handlePageScripts(pageName);
            
            // Update cart badge
            await this.updateCartBadge();
            
            this.currentPage = pageName;
            
        } catch (error) {
            console.error('Error loading page:', error);
            this.showError('Failed to load page. Please try again.');
        } finally {
            this.isLoading = false;
            this.hideLoading();
        }
    },

    // Update active navigation state
    updateActiveNav(pageName) {
        // Remove active class from all nav links
        document.querySelectorAll('.navbar .nav-link').forEach(link => {
            link.classList.remove('active');
        });
        
        // Add active class to current page link
        const activeLink = document.querySelector(`[data-page="${pageName}"]`);
        if (activeLink) {
            activeLink.classList.add('active');
        }
    },

    // Handle page-specific scripts after content load
    handlePageScripts(pageName) {
        // Re-initialize Bootstrap components
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Page-specific initialization
        switch (pageName) {
            case 'home':
                this.initHomePage();
                break;
            case 'listing':
                this.initListingPage();
                break;
            case 'product':
                this.initProductPage();
                break;
            case 'cart':
                this.initCartPage();
                break;
            case 'checkout':
                this.initCheckoutPage();
                break;
            case 'auth':
                this.initAuthPage();
                break;
        }
    },

    // Page initializers
    initHomePage() {
        console.log('Home page initialized');
    },

    initListingPage() {
        console.log('Listing page initialized');
        // Setup filters, sorting, etc.
    },

    initProductPage() {
        console.log('Product page initialized');
        // Setup product gallery, etc.
    },

    initCartPage() {
        console.log('Cart page initialized');
        // Setup cart interactions
    },

    initCheckoutPage() {
        console.log('Checkout page initialized');
        // Setup form validation
    },

    initAuthPage() {
        console.log('Auth page initialized');
        // Setup auth forms
    },

    // Cart operations
    async addToCart(productId) {
        try {
            const response = await fetch('api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=add&product_id=${productId}`
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showToast('Product added to cart!', 'success');
                await this.updateCartBadge();
            } else {
                this.showToast(result.message || 'Failed to add to cart', 'error');
            }
        } catch (error) {
            console.error('Add to cart error:', error);
            this.showToast('Failed to add to cart', 'error');
        }
    },

    async removeFromCart(productId) {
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
                this.showToast('Product removed from cart', 'success');
                await this.updateCartBadge();
                // Reload cart page if we're on cart page
                if (this.currentPage === 'cart') {
                    this.loadPage('cart', false);
                }
            } else {
                this.showToast(result.message || 'Failed to remove from cart', 'error');
            }
        } catch (error) {
            console.error('Remove from cart error:', error);
            this.showToast('Failed to remove from cart', 'error');
        }
    },

    async updateCartBadge() {
        try {
            const response = await fetch('api/cart.php');
            const result = await response.json();
            
            const badge = document.getElementById('cartBadge');
            if (badge) {
                badge.textContent = result.count || 0;
                badge.style.display = result.count > 0 ? 'inline-block' : 'none';
            }
        } catch (error) {
            console.error('Update cart badge error:', error);
        }
    },

    // Auth operations
    async handleLogin(form) {
        const formData = new FormData(form);
        
        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showToast('Login successful!', 'success');
                this.loadPage('home', true);
            } else {
                this.showToast(result.message || 'Login failed', 'error');
            }
        } catch (error) {
            console.error('Login error:', error);
            this.showToast('Login failed', 'error');
        }
    },

    async handleRegister(form) {
        const formData = new FormData(form);
        
        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showToast('Registration successful!', 'success');
                this.loadPage('home', true);
            } else {
                this.showToast(result.message || 'Registration failed', 'error');
            }
        } catch (error) {
            console.error('Register error:', error);
            this.showToast('Registration failed', 'error');
        }
    },

    async logout() {
        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=logout'
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showToast('Logged out successfully', 'success');
                this.loadPage('home', true);
            }
        } catch (error) {
            console.error('Logout error:', error);
        }
    },

    // Utility functions
    showLoading() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="d-flex justify-content-center align-items-center" style="height: 60vh;">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading...</p>
                </div>
            </div>
        `;
    },

    hideLoading() {
        // Loading is hidden when content is loaded
    },

    showError(message) {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="container py-5">
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error</h4>
                    <p>${message}</p>
                    <hr>
                    <button class="btn btn-outline-danger" onclick="SPA.loadPage('home', true)">
                        Go to Home
                    </button>
                </div>
            </div>
        `;
    },

    showToast(message, type = 'info') {
        // Create toast container if it doesn't exist
        let toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.className = 'position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '1050';
            document.body.appendChild(toastContainer);
        }

        const toastId = 'toast-' + Date.now();
        const toastHTML = `
            <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'primary'} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHTML);
        
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement);
        toast.show();

        // Remove toast element after it's hidden
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    },

    async performLiveSearch(query) {
        // Implement live search functionality
        console.log('Live search for:', query);
    }
};

// Initialize SPA when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    SPA.init();
});
