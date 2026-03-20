// Cyclone Store - Form Validation Helpers
// Provides client-side validation for all forms

const Validation = {
    // Generic validation rules
    rules: {
        required: (value) => value.trim() !== '',
        email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
        phone: (value) => /^[6-9]\d{9}$/.test(value.replace(/\D/g, '')),
        password: (value) => value.length >= 6,
        passwordMatch: (value, target) => value === target,
        minLength: (value, min) => value.length >= min,
        maxLength: (value, max) => value.length <= max,
        numeric: (value) => /^\d+$/.test(value),
        positive: (value) => parseFloat(value) > 0
    },

    // Error messages
    messages: {
        required: 'This field is required',
        email: 'Please enter a valid email address',
        phone: 'Please enter a valid 10-digit mobile number',
        password: 'Password must be at least 6 characters long',
        passwordMatch: 'Passwords do not match',
        minLength: 'Minimum {min} characters required',
        maxLength: 'Maximum {max} characters allowed',
        numeric: 'Please enter only numbers',
        positive: 'Please enter a positive number'
    },

    // Initialize form validation
    initForm(formId, rules) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (this.validateForm(form, rules)) {
                form.submit();
            }
        });

        // Add real-time validation
        form.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('blur', () => {
                this.validateField(field, rules[field.name]);
            });
            
            field.addEventListener('input', () => {
                this.clearFieldError(field);
            });
        });
    },

    // Validate entire form
    validateForm(form, rules) {
        let isValid = true;
        
        Object.keys(rules).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                if (!this.validateField(field, rules[fieldName])) {
                    isValid = false;
                }
            }
        });

        return isValid;
    },

    // Validate single field
    validateField(field, fieldRules) {
        if (!fieldRules || !fieldRules.length) return true;

        let isValid = true;
        let errorMessage = '';

        for (const rule of fieldRules) {
            const ruleName = rule.name || rule;
            const ruleValue = rule.value || null;
            const ruleTarget = rule.target || null;

            let ruleResult = false;

            // Handle custom validation function
            if (typeof ruleName === 'function') {
                ruleResult = ruleName(field.value);
                errorMessage = rule.message || this.messages.required;
            } else {
                // Handle built-in validation rules
                switch (ruleName) {
                    case 'required':
                        ruleResult = this.rules.required(field.value);
                        errorMessage = this.messages.required;
                        break;
                    case 'email':
                        ruleResult = this.rules.email(field.value);
                        errorMessage = this.messages.email;
                        break;
                    case 'phone':
                        ruleResult = this.rules.phone(field.value);
                        errorMessage = this.messages.phone;
                        break;
                    case 'password':
                        ruleResult = this.rules.password(field.value);
                        errorMessage = this.messages.password;
                        break;
                    case 'passwordMatch':
                        const targetField = document.querySelector(ruleTarget);
                        ruleResult = this.rules.passwordMatch(field.value, targetField ? targetField.value : '');
                        errorMessage = this.messages.passwordMatch;
                        break;
                    case 'minLength':
                        ruleResult = this.rules.minLength(field.value, ruleValue);
                        errorMessage = this.messages.minLength.replace('{min}', ruleValue);
                        break;
                    case 'maxLength':
                        ruleResult = this.rules.maxLength(field.value, ruleValue);
                        errorMessage = this.messages.maxLength.replace('{max}', ruleValue);
                        break;
                    case 'numeric':
                        ruleResult = this.rules.numeric(field.value);
                        errorMessage = this.messages.numeric;
                        break;
                    case 'positive':
                        ruleResult = this.rules.positive(field.value);
                        errorMessage = this.messages.positive;
                        break;
                }
            }

            if (!ruleResult) {
                this.showFieldError(field, errorMessage);
                isValid = false;
                break; // Stop at first error
            }
        }

        if (isValid) {
            this.clearFieldError(field);
        }

        return isValid;
    },

    // Show field error
    showFieldError(field, message) {
        this.clearFieldError(field); // Clear existing errors first

        field.classList.add('is-invalid');
        
        const feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        feedback.textContent = message;
        
        field.parentNode.appendChild(feedback);
    },

    // Clear field error
    clearFieldError(field) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        
        const feedback = field.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.remove();
        }
    },

    // Clear all form errors
    clearFormErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(field => {
            field.classList.remove('is-invalid');
        });
        
        form.querySelectorAll('.invalid-feedback').forEach(feedback => {
            feedback.remove();
        });
    }
};

// Initialize specific forms when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Login form validation
    Validation.initForm('loginForm', {
        email: [
            { name: 'required' },
            { name: 'email' }
        ],
        password: [
            { name: 'required' },
            { name: 'password' }
        ]
    });

    // Register form validation
    Validation.initForm('registerForm', {
        name: [
            { name: 'required' },
            { name: 'minLength', value: 3 }
        ],
        email: [
            { name: 'required' },
            { name: 'email' }
        ],
        password: [
            { name: 'required' },
            { name: 'password' }
        ],
        password_confirm: [
            { name: 'required' },
            { name: 'passwordMatch', target: '#password' }
        ],
        phone: [
            { name: 'phone' }
        ]
    });

    // Checkout form validation
    Validation.initForm('checkoutForm', {
        name: [
            { name: 'required' },
            { name: 'minLength', value: 3 }
        ],
        email: [
            { name: 'required' },
            { name: 'email' }
        ],
        phone: [
            { name: 'required' },
            { name: 'phone' }
        ],
        address: [
            { name: 'required' },
            { name: 'minLength', value: 10 }
        ],
        city: [
            { name: 'required' }
        ],
        state: [
            { name: 'required' }
        ],
        pincode: [
            { name: 'required' },
            { name: 'numeric' },
            { name: 'minLength', value: 6 },
            { name: 'maxLength', value: 6 }
        ]
    });

    // Contact form validation (if exists)
    Validation.initForm('contactForm', {
        name: [
            { name: 'required' },
            { name: 'minLength', value: 3 }
        ],
        email: [
            { name: 'required' },
            { name: 'email' }
        ],
        subject: [
            { name: 'required' }
        ],
        message: [
            { name: 'required' },
            { name: 'minLength', value: 10 }
        ]
    });
});

// Export for use in other scripts
window.Validation = Validation;
