<?php
// Cyclone Store - Authentication Page (Login/Register)
?>
<div class="container section">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <!-- Logo and Title -->
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">
                            <i class="bi bi-lightning-charge-fill text-primary me-2"></i>
                            Cyclone Store
                        </h2>
                        <p class="text-muted">Welcome to your watch destination</p>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs nav-fill mb-4" id="authTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">
                                <i class="bi bi-person-plus me-2"></i>Register
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="authTabContent">
                        <!-- Login Tab -->
                        <div class="tab-pane fade show active" id="login" role="tabpanel">
                            <form id="loginForm" onsubmit="handleLogin(event)">
                                <div class="mb-3">
                                    <label for="loginEmail" class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control" id="loginEmail" name="email" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="loginPassword" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="loginPassword" name="password" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('loginPassword')">
                                            <i class="bi bi-eye" id="loginPasswordToggle"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="rememberMe">
                                        <label class="form-check-label" for="rememberMe">
                                            Remember me
                                        </label>
                                    </div>
                                    <a href="#" class="text-decoration-none" onclick="showForgotPassword(); return false;">
                                        Forgot Password?
                                    </a>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3" id="loginBtn">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </button>

                                <div class="text-center">
                                    <p class="mb-0">Don't have an account? 
                                        <a href="#" class="text-decoration-none" onclick="switchToRegister(); return false;">
                                            Register here
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>

                        <!-- Register Tab -->
                        <div class="tab-pane fade" id="register" role="tabpanel">
                            <form id="registerForm" onsubmit="handleRegister(event)">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" class="form-control" id="firstName" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" class="form-control" id="lastName" name="lastName">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="registerEmail" class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control" id="registerEmail" name="email" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="registerPhone" class="form-label">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                        <input type="tel" class="form-control" id="registerPhone" name="phone" placeholder="9876543210">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="registerPassword" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="registerPassword" name="password" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('registerPassword')">
                                            <i class="bi bi-eye" id="registerPasswordToggle"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Minimum 6 characters</small>
                                </div>

                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password" class="form-control" id="confirmPassword" name="password_confirm" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmPassword')">
                                            <i class="bi bi-eye" id="confirmPasswordToggle"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                        <label class="form-check-label" for="agreeTerms">
                                            I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3" id="registerBtn">
                                    <i class="bi bi-person-plus me-2"></i>Create Account
                                </button>

                                <div class="text-center">
                                    <p class="mb-0">Already have an account? 
                                        <a href="#" class="text-decoration-none" onclick="switchToLogin(); return false;">
                                            Login here
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Social Login Options -->
                    <div class="mt-4">
                        <div class="text-center mb-3">
                            <span class="text-muted">Or continue with</span>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" onclick="socialLogin('google')">
                                <i class="bi bi-google me-2"></i>Continue with Google
                            </button>
                            <button class="btn btn-outline-primary" onclick="socialLogin('facebook')">
                                <i class="bi bi-facebook me-2"></i>Continue with Facebook
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Enter your email address and we'll send you a link to reset your password.</p>
                <form id="forgotPasswordForm" onsubmit="handleForgotPassword(event)">
                    <div class="mb-3">
                        <label for="forgotEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="forgotEmail" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize auth page
document.addEventListener('DOMContentLoaded', function() {
    // Check if user is already logged in
    checkAuthStatus();
});

function checkAuthStatus() {
    // This would typically check with the server
    // For now, we'll just check session
    fetch('api/auth.php?action=check')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.user) {
                // User is already logged in, redirect to home
                SPA.loadPage('home', true);
                SPA.showToast('You are already logged in', 'info');
            }
        })
        .catch(error => console.error('Error checking auth status:', error));
}

function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const toggle = document.getElementById(fieldId + 'Toggle');
    
    if (field.type === 'password') {
        field.type = 'text';
        toggle.classList.remove('bi-eye');
        toggle.classList.add('bi-eye-slash');
    } else {
        field.type = 'password';
        toggle.classList.remove('bi-eye-slash');
        toggle.classList.add('bi-eye');
    }
}

function switchToRegister() {
    const registerTab = new bootstrap.Tab(document.getElementById('register-tab'));
    registerTab.show();
}

function switchToLogin() {
    const loginTab = new bootstrap.Tab(document.getElementById('login-tab'));
    loginTab.show();
}

function showForgotPassword() {
    const modal = new bootstrap.Modal(document.getElementById('forgotPasswordModal'));
    modal.show();
}

async function handleLogin(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = document.getElementById('loginBtn');
    
    // Disable submit button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
    
    try {
        const formData = new FormData(form);
        formData.append('action', 'login');
        
        const response = await fetch('api/auth.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            SPA.showToast('Login successful!', 'success');
            // Reload page to update navbar
            setTimeout(() => {
                SPA.loadPage('home', true);
            }, 1000);
        } else {
            throw new Error(result.message || 'Login failed');
        }
        
    } catch (error) {
        console.error('Login error:', error);
        SPA.showToast(error.message || 'Login failed', 'error');
    } finally {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Login';
    }
}

async function handleRegister(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = document.getElementById('registerBtn');
    
    // Validate password match
    const password = document.getElementById('registerPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    if (password !== confirmPassword) {
        SPA.showToast('Passwords do not match', 'error');
        return;
    }
    
    // Disable submit button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating account...';
    
    try {
        const formData = new FormData(form);
        formData.append('action', 'register');
        
        const response = await fetch('api/auth.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            SPA.showToast('Registration successful!', 'success');
            // Switch to login tab
            setTimeout(() => {
                switchToLogin();
                form.reset();
            }, 1000);
        } else {
            throw new Error(result.message || 'Registration failed');
        }
        
    } catch (error) {
        console.error('Registration error:', error);
        SPA.showToast(error.message || 'Registration failed', 'error');
    } finally {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-person-plus me-2"></i>Create Account';
    }
}

async function handleForgotPassword(event) {
    event.preventDefault();
    
    const form = event.target;
    const email = document.getElementById('forgotEmail').value;
    
    try {
        // This would typically send a reset email
        // For now, we'll just show a success message
        SPA.showToast('Password reset link sent to your email!', 'success');
        
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal'));
        modal.hide();
        
        // Reset form
        form.reset();
        
    } catch (error) {
        console.error('Forgot password error:', error);
        SPA.showToast('Failed to send reset link', 'error');
    }
}

function socialLogin(provider) {
    // This would typically redirect to OAuth provider
    SPA.showToast(`${provider} login coming soon!`, 'info');
}
</script>
