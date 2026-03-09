/**
 * CANDLELIGHT FOUNDATION - FORM HANDLER
 * Advanced Form Validation and Submission
 */

// ===================================
// FORM VALIDATION
// ===================================

class FormValidator {
    constructor(form) {
        this.form = form;
        this.errors = {};
    }
    
    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    validatePhone(phone) {
        const re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
        return re.test(phone.replace(/\s/g, ''));
    }
    
    validateRequired(value) {
        return value.trim() !== '';
    }
    
    validateLength(value, min, max) {
        const length = value.trim().length;
        return length >= min && length <= max;
    }
    
    showError(input, message) {
        const formGroup = input.closest('.floating-label-group') || input.parentElement;
        
        // Remove existing error
        const existingError = formGroup.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        
        // Add error class
        input.classList.add('border-red-500');
        input.classList.remove('border-gray-300');
        
        // Create error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message text-red-500 text-sm mt-1';
        errorDiv.textContent = message;
        formGroup.appendChild(errorDiv);
        
        // Shake animation
        if (typeof anime !== 'undefined') {
            anime({
                targets: input,
                translateX: [-10, 10, -10, 10, 0],
                duration: 400,
                easing: 'easeInOutQuad'
            });
        }
    }
    
    clearError(input) {
        const formGroup = input.closest('.floating-label-group') || input.parentElement;
        const errorDiv = formGroup.querySelector('.error-message');
        
        if (errorDiv) {
            errorDiv.remove();
        }
        
        input.classList.remove('border-red-500');
        input.classList.add('border-gray-300');
    }
    
    validateField(input) {
        const value = input.value;
        const type = input.type;
        const name = input.name || input.id;
        const required = input.hasAttribute('required');
        
        this.clearError(input);
        
        if (required && !this.validateRequired(value)) {
            this.showError(input, 'This field is required');
            return false;
        }
        
        if (type === 'email' && value && !this.validateEmail(value)) {
            this.showError(input, 'Please enter a valid email address');
            return false;
        }
        
        if (type === 'tel' && value && !this.validatePhone(value)) {
            this.showError(input, 'Please enter a valid phone number');
            return false;
        }
        
        if (input.hasAttribute('minlength')) {
            const min = parseInt(input.getAttribute('minlength'));
            if (!this.validateLength(value, min, Infinity)) {
                this.showError(input, `Minimum ${min} characters required`);
                return false;
            }
        }
        
        return true;
    }
    
    validateForm() {
        let isValid = true;
        const inputs = this.form.querySelectorAll('input[required], textarea[required], select[required]');
        
        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
}

// ===================================
// CONTACT FORM HANDLER
// ===================================

function initContactForm() {
    const contactForm = document.getElementById('contact-form');
    
    if (!contactForm) return;
    
    const validator = new FormValidator(contactForm);
    
    // Real-time validation
    const inputs = contactForm.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('blur', () => {
            validator.validateField(input);
        });
        
        input.addEventListener('input', () => {
            if (input.classList.contains('border-red-500')) {
                validator.validateField(input);
            }
        });
    });
    
    // Form submission
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!validator.validateForm()) {
            showNotification('Please fix the errors before submitting', 'error');
            return;
        }
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        setLoadingState(submitBtn, true);
        
        try {
            // Simulate API call (replace with actual endpoint)
            await simulateAPICall(2000);
            
            // Success
            showNotification('Thank you! We\'ll get back to you within 24 hours.', 'success');
            this.reset();
            
            // Success animation
            if (typeof anime !== 'undefined') {
                anime({
                    targets: this,
                    scale: [1, 0.98, 1],
                    duration: 400,
                    easing: 'easeInOutQuad'
                });
            }
            
        } catch (error) {
            showNotification('Something went wrong. Please try again.', 'error');
        } finally {
            setLoadingState(submitBtn, false, originalText);
        }
    });
}

// ===================================
// DONATION FORM HANDLER
// ===================================

function initAdvancedDonationForm() {
    const donationForm = document.getElementById('donation-form');
    
    if (!donationForm) return;
    
    const validator = new FormValidator(donationForm);
    const customAmountInput = document.getElementById('custom-amount-input');
    
    // Amount selection handling
    const donationRadios = document.querySelectorAll('.donation-radio');
    donationRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Animate selection
            document.querySelectorAll('.donation-card').forEach(card => {
                if (typeof anime !== 'undefined') {
                    anime({
                        targets: card,
                        scale: [1, 0.95, 1],
                        duration: 300,
                        easing: 'easeOutQuad'
                    });
                }
            });
            
            if (this.value === 'custom' && customAmountInput) {
                customAmountInput.classList.remove('hidden');
                customAmountInput.querySelector('input').focus();
            } else if (customAmountInput) {
                customAmountInput.classList.add('hidden');
            }
        });
    });
    
    // Form submission
    donationForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!validator.validateForm()) {
            showNotification('Please complete all required fields', 'error');
            return;
        }
        
        // Get selected amount
        const selectedAmount = document.querySelector('.donation-radio:checked');
        let amount = selectedAmount ? selectedAmount.value : null;
        
        if (amount === 'custom') {
            const customInput = customAmountInput.querySelector('input');
            amount = customInput.value;
            
            if (!amount || parseFloat(amount) <= 0) {
                showNotification('Please enter a valid donation amount', 'error');
                return;
            }
        }
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        setLoadingState(submitBtn, true, 'Processing...');
        
        try {
            // Simulate payment processing
            await simulateAPICall(3000);
            
            // Success
            showNotification('Thank you for your generous donation!', 'success');
            triggerConfettiCelebration();
            this.reset();
            
            if (customAmountInput) {
                customAmountInput.classList.add('hidden');
            }
            
        } catch (error) {
            showNotification('Payment processing failed. Please try again.', 'error');
        } finally {
            setLoadingState(submitBtn, false, originalText);
        }
    });
}

// ===================================
// NEWSLETTER FORM HANDLER
// ===================================

function initAdvancedNewsletterForm() {
    const newsletterForm = document.getElementById('newsletter-form');
    
    if (!newsletterForm) return;
    
    newsletterForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const emailInput = this.querySelector('input[type="email"]');
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Validate email
        const validator = new FormValidator(this);
        if (!validator.validateEmail(emailInput.value)) {
            validator.showError(emailInput, 'Please enter a valid email address');
            return;
        }
        
        setLoadingState(submitBtn, true, 'Subscribing...');
        
        try {
            await simulateAPICall(1500);
            
            // Success animation
            submitBtn.innerHTML = '<i class="fas fa-check mr-2"></i> Subscribed!';
            submitBtn.classList.add('bg-green-500');
            
            emailInput.value = '';
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.classList.remove('bg-green-500');
            }, 3000);
            
        } catch (error) {
            showNotification('Subscription failed. Please try again.', 'error');
            setLoadingState(submitBtn, false, originalText);
        }
    });
}

// ===================================
// UTILITY FUNCTIONS
// ===================================

function setLoadingState(button, isLoading, text = 'Loading...') {
    if (isLoading) {
        button.disabled = true;
        button.classList.add('opacity-70', 'cursor-not-allowed');
        button.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i> ${text}`;
    } else {
        button.disabled = false;
        button.classList.remove('opacity-70', 'cursor-not-allowed');
        button.innerHTML = text;
    }
}

function simulateAPICall(delay = 1000) {
    return new Promise((resolve) => setTimeout(resolve, delay));
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-20 right-4 z-50 px-6 py-4 rounded-xl shadow-2xl max-w-md transform transition-all duration-300`;
    
    const colors = {
        success: 'bg-green-500 text-white',
        error: 'bg-red-500 text-white',
        info: 'bg-navy-900 text-white',
        warning: 'bg-yellow-500 text-white'
    };
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        info: 'fa-info-circle',
        warning: 'fa-exclamation-triangle'
    };
    
    notification.className += ` ${colors[type]}`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${icons[type]} text-2xl mr-3"></i>
            <p class="font-medium">${message}</p>
            <button class="ml-4 text-xl hover:opacity-70" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    if (typeof anime !== 'undefined') {
        anime({
            targets: notification,
            translateX: [400, 0],
            opacity: [0, 1],
            duration: 500,
            easing: 'easeOutExpo'
        });
    }
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (typeof anime !== 'undefined') {
            anime({
                targets: notification,
                translateX: 400,
                opacity: 0,
                duration: 400,
                easing: 'easeInQuad',
                complete: () => notification.remove()
            });
        } else {
            notification.remove();
        }
    }, 5000);
}

function triggerConfettiCelebration() {
    if (typeof anime !== 'undefined') {
        const colors = ['#FFA726', '#FB8C00', '#FFB74D', '#FFE0B2', '#3F51B5', '#5C6BC0'];
        const confettiCount = 150;
        const container = document.createElement('div');
        container.style.position = 'fixed';
        container.style.inset = '0';
        container.style.pointerEvents = 'none';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        
        for (let i = 0; i < confettiCount; i++) {
            const confetti = document.createElement('div');
            confetti.style.position = 'absolute';
            confetti.style.width = Math.random() * 10 + 5 + 'px';
            confetti.style.height = confetti.style.width;
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.top = '-20px';
            confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
            confetti.style.opacity = Math.random() * 0.5 + 0.5;
            
            container.appendChild(confetti);
            
            anime({
                targets: confetti,
                translateY: window.innerHeight + 100,
                translateX: (Math.random() - 0.5) * 400,
                rotate: Math.random() * 720 - 360,
                opacity: [1, 0],
                duration: Math.random() * 3000 + 2000,
                easing: 'easeInQuad',
                delay: Math.random() * 500
            });
        }
        
        // Clean up
        setTimeout(() => container.remove(), 5000);
    }
}

// ===================================
// AUTO-SAVE FUNCTIONALITY
// ===================================

function initAutoSave(formId, storageKey) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    // Load saved data
    const savedData = localStorage.getItem(storageKey);
    if (savedData) {
        try {
            const data = JSON.parse(savedData);
            Object.keys(data).forEach(key => {
                const input = form.querySelector(`[name="${key}"]`);
                if (input) {
                    input.value = data[key];
                }
            });
        } catch (e) {
            console.error('Error loading saved form data:', e);
        }
    }
    
    // Auto-save on input
    const inputs = form.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', debounce(() => {
            const formData = new FormData(form);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });
            localStorage.setItem(storageKey, JSON.stringify(data));
        }, 500));
    });
    
    // Clear on successful submit
    form.addEventListener('submit', () => {
        setTimeout(() => {
            localStorage.removeItem(storageKey);
        }, 1000);
    });
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ===================================
// INITIALIZE ALL FORM HANDLERS
// ===================================

document.addEventListener('DOMContentLoaded', function() {
    initContactForm();
    initAdvancedDonationForm();
    initAdvancedNewsletterForm();
    
    // Optional: Enable auto-save for contact form
    // initAutoSave('contact-form', 'candlelight-contact-form');
    
    console.log('📝 Form handlers initialized');
});

// ===================================
// EXPORT FOR EXTERNAL USE
// ===================================

window.CandlelightForms = {
    FormValidator,
    showNotification,
    triggerConfetti: triggerConfettiCelebration
};

console.log('📋 Form handler module loaded');
