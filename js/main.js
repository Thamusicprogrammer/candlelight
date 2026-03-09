/**
 * CANDLELIGHT FOUNDATION - MAIN JAVASCRIPT
 * Premium Landing Page Interactions
 * 
 * Mobile menu is now handled entirely in this file
 */

// ===================================
// INITIALIZATION
// ===================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initMobileMenu();        // MOBILE MENU - Now handled here
    initParticles();
    initAOS();
    initSwiper();
    initNavigation();
    initCounters();
    initScrollEffects();
    initDonationForm();
    initNewsletterForm();
    
    console.log('✨ Candlelight Foundation - All systems initialized');
});

// ===================================
// MOBILE MENU - FIXED VERSION
// ===================================

function initMobileMenu() {
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    
    if (!menuBtn || !mobileMenu) {
        console.warn('Mobile menu elements not found');
        return;
    }
    
    let isMenuOpen = false;
    
    // Toggle menu function
    function toggleMenu(show) {
        if (typeof show !== 'boolean') {
            show = !isMenuOpen;
        }
        
        isMenuOpen = show;
        
        if (show) {
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('flex');
            document.body.classList.add('menu-open');
            menuBtn.setAttribute('aria-expanded', 'true');
            
            // Update icon to X
            const icon = menuBtn.querySelector('i');
            if (icon) icon.className = 'fas fa-times';
            
            // Focus close button
            setTimeout(() => {
                if (mobileMenuClose) mobileMenuClose.focus();
            }, 100);
            
        } else {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('flex');
            document.body.classList.remove('menu-open');
            menuBtn.setAttribute('aria-expanded', 'false');
            
            // Update icon back to bars
            const icon = menuBtn.querySelector('i');
            if (icon) icon.className = 'fas fa-bars';
            
            // Return focus to menu button
            setTimeout(() => {
                menuBtn.focus();
            }, 100);
        }
    }
    
    // Menu button click
    menuBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        toggleMenu();
    });
    
    // CRITICAL FIX: Close button click - bind directly with onclick for reliability
    if (mobileMenuClose) {
        mobileMenuClose.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Close button clicked');
            toggleMenu(false);
            return false;
        };
    }
    
    // Dropdown toggles
    const mobileDropdownBtns = document.querySelectorAll('.mobile-dropdown-btn');
    mobileDropdownBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const content = this.nextElementSibling;
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            // Close others
            mobileDropdownBtns.forEach(otherBtn => {
                if (otherBtn !== this) {
                    otherBtn.setAttribute('aria-expanded', 'false');
                    const otherContent = otherBtn.nextElementSibling;
                    if (otherContent) otherContent.classList.add('hidden');
                    const icon = otherBtn.querySelector('.fa-chevron-down');
                    if (icon) icon.style.transform = 'rotate(0deg)';
                }
            });
            
            // Toggle current
            this.setAttribute('aria-expanded', !isExpanded);
            if (content) {
                content.classList.toggle('hidden');
                const icon = this.querySelector('.fa-chevron-down');
                if (icon) {
                    icon.style.transform = isExpanded ? 'rotate(0deg)' : 'rotate(180deg)';
                }
            }
        });
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (isMenuOpen && !mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
            toggleMenu(false);
        }
    });
    
    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isMenuOpen) {
            toggleMenu(false);
        }
    });
    
    // Close on resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024 && isMenuOpen) {
            toggleMenu(false);
        }
    });
    
    console.log('📱 Mobile menu initialized');
}

// ===================================
// PARTICLES.JS CONFIGURATION
// ===================================

function initParticles() {
    if (typeof particlesJS !== 'undefined') {
        particlesJS('particles-js', {
            particles: {
                number: {
                    value: 80,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: ['#FFA726', '#FFB74D', '#FFE0B2']
                },
                shape: {
                    type: 'circle',
                },
                opacity: {
                    value: 0.5,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 1,
                        opacity_min: 0.1,
                        sync: false
                    }
                },
                size: {
                    value: 3,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 2,
                        size_min: 0.1,
                        sync: false
                    }
                },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: '#FFA726',
                    opacity: 0.2,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 2,
                    direction: 'none',
                    random: false,
                    straight: false,
                    out_mode: 'out',
                    bounce: false,
                }
            },
            interactivity: {
                detect_on: 'canvas',
                events: {
                    onhover: {
                        enable: true,
                        mode: 'grab'
                    },
                    onclick: {
                        enable: true,
                        mode: 'push'
                    },
                    resize: true
                },
                modes: {
                    grab: {
                        distance: 140,
                        line_linked: {
                            opacity: 0.5
                        }
                    },
                    push: {
                        particles_nb: 4
                    }
                }
            },
            retina_detect: true
        });
    }
}

// ===================================
// AOS (ANIMATE ON SCROLL) INITIALIZATION
// ===================================

function initAOS() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100,
            delay: 100,
            // CRITICAL: Disable AOS on mobile to prevent interference with mobile menu
            disable: function() {
                return window.innerWidth < 1024;
            }
        });
    }
}

// ===================================
// SWIPER SLIDER INITIALIZATION
// ===================================

function initSwiper() {
    if (typeof Swiper !== 'undefined') {
        new Swiper('.testimonial-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                }
            }
        });
    }
}

// ===================================
// NAVIGATION FUNCTIONALITY
// ===================================

function initNavigation() {
    const navbar = document.getElementById('navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    
    // Smooth scroll for navigation links (desktop only)
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                
                if (target) {
                    const offset = 80;
                    const targetPosition = target.offsetTop - offset;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Update active state
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                }
            }
        });
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        // Update active nav link based on scroll position
        updateActiveNavLink();
    });

    // Desktop Dropdown Hover
    const dropdowns = document.querySelectorAll('.nav-dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('mouseenter', function() {
            this.classList.add('active');
        });
        
        dropdown.addEventListener('mouseleave', function() {
            this.classList.remove('active');
        });
    });
}

function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const scrollPosition = window.scrollY + 150;
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;
        const sectionId = section.getAttribute('id');
        
        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('active');
                }
            });
        }
    });
}

// ===================================
// COUNTER ANIMATIONS
// ===================================

function initCounters() {
    const counters = document.querySelectorAll('.counter, .counter-impact');
    const speed = 200;
    let countersStarted = false;
    
    const startCounters = () => {
        if (countersStarted) return;
        countersStarted = true;
        
        counters.forEach(counter => {
            const updateCount = () => {
                const target = parseInt(counter.getAttribute('data-target'));
                const count = parseInt(counter.innerText.replace(/,/g, '')) || 0;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment).toLocaleString();
                    setTimeout(updateCount, 10);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            
            updateCount();
        });
    };
    
    // Trigger counters when in viewport
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCounters();
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => {
        if (counter) counterObserver.observe(counter);
    });
}

// ===================================
// SCROLL EFFECTS
// ===================================

function initScrollEffects() {
    const scrollTopBtn = document.getElementById('scroll-top');
    
    if (scrollTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                scrollTopBtn.classList.add('visible');
            } else {
                scrollTopBtn.classList.remove('visible');
            }
        });
        
        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Parallax effect for hero elements (desktop only)
    if (window.innerWidth >= 1024) {
        window.addEventListener('scroll', function() {
            const scrolled = window.scrollY;
            const parallaxElements = document.querySelectorAll('.animate-float');
            
            parallaxElements.forEach((element, index) => {
                const speed = (index + 1) * 0.5;
                element.style.transform = `translateY(${scrolled * speed * 0.05}px)`;
            });
        });
    }
}

// ===================================
// DONATION FORM HANDLING
// ===================================

function initDonationForm() {
    const donationRadios = document.querySelectorAll('.donation-radio');
    const customAmountInput = document.getElementById('custom-amount-input');
    
    donationRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'custom' && customAmountInput) {
                customAmountInput.classList.remove('hidden');
                const input = customAmountInput.querySelector('input');
                if (input) input.focus();
            } else if (customAmountInput) {
                customAmountInput.classList.add('hidden');
            }
        });
    });
    
    const donationForm = document.getElementById('donation-form');
    
    if (donationForm) {
        donationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get selected amount
            const selectedAmount = document.querySelector('.donation-radio:checked');
            let amount = selectedAmount ? selectedAmount.value : null;
            
            if (amount === 'custom' && customAmountInput) {
                const customInput = customAmountInput.querySelector('input');
                amount = customInput ? customInput.value : '';
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn ? submitBtn.innerHTML : '';
            
            if (submitBtn) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
            }
            
            // Simulate API call
            setTimeout(() => {
                if (submitBtn) {
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
                
                showSuccessMessage('donation');
                triggerConfetti();
                
                // Reset form
                this.reset();
                if (customAmountInput) {
                    customAmountInput.classList.add('hidden');
                }
            }, 2000);
        });
    }
}

// ===================================
// NEWSLETTER FORM
// ===================================

function initNewsletterForm() {
    const newsletterForm = document.getElementById('newsletter-form');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('input[type="email"]');
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn ? submitBtn.innerHTML : '';
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Subscribing...';
            }
            
            // Simulate API call
            setTimeout(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-check mr-2"></i> Subscribed!';
                }
                
                setTimeout(() => {
                    if (submitBtn) submitBtn.innerHTML = originalText;
                    if (emailInput) emailInput.value = '';
                }, 2000);
            }, 1500);
        });
    }
}

// ===================================
// SUCCESS MESSAGE DISPLAY
// ===================================

function showSuccessMessage(type) {
    const messages = {
        donation: 'Thank you for your generous donation! Your support will help transform lives.',
        contact: 'Thank you for reaching out! We\'ll get back to you within 24 hours.',
        newsletter: 'Welcome to our community! Check your email for confirmation.'
    };
    
    const successDiv = document.createElement('div');
    successDiv.className = 'success-message active';
    successDiv.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-check-circle text-2xl mr-3"></i>
            <p>${messages[type] || messages.contact}</p>
        </div>
    `;
    
    const forms = {
        donation: document.getElementById('donation-form'),
        contact: document.getElementById('contact-form'),
        newsletter: document.getElementById('newsletter-form')
    };
    
    const form = forms[type];
    if (form) {
        form.appendChild(successDiv);
        
        setTimeout(() => {
            successDiv.classList.remove('active');
            setTimeout(() => successDiv.remove(), 300);
        }, 5000);
    }
}

// ===================================
// CONFETTI ANIMATION
// ===================================

function triggerConfetti() {
    if (typeof anime !== 'undefined') {
        const colors = ['#FFA726', '#FB8C00', '#FFB74D', '#FFE0B2'];
        const confettiCount = 100;
        
        for (let i = 0; i < confettiCount; i++) {
            const confetti = document.createElement('div');
            confetti.style.position = 'fixed';
            confetti.style.width = '10px';
            confetti.style.height = '10px';
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.left = Math.random() * window.innerWidth + 'px';
            confetti.style.top = '-20px';
            confetti.style.zIndex = '9999';
            confetti.style.borderRadius = '50%';
            confetti.style.pointerEvents = 'none';
            
            document.body.appendChild(confetti);
            
            anime({
                targets: confetti,
                translateY: window.innerHeight + 100,
                translateX: (Math.random() - 0.5) * 200,
                rotate: Math.random() * 720,
                opacity: [1, 0],
                duration: 3000 + Math.random() * 2000,
                easing: 'easeInQuad',
                complete: function() {
                    confetti.remove();
                }
            });
        }
    }
}

// ===================================
// GSAP SCROLL ANIMATIONS
// ===================================

if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    
    // Fade in service cards
    gsap.utils.toArray('.service-card').forEach(card => {
        gsap.from(card, {
            scrollTrigger: {
                trigger: card,
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            opacity: 0,
            y: 50,
            duration: 0.8,
            ease: 'power2.out'
        });
    });
    
    // Parallax background elements
    gsap.utils.toArray('.animate-float').forEach(element => {
        gsap.to(element, {
            scrollTrigger: {
                trigger: element,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true
            },
            y: -100,
            ease: 'none'
        });
    });
}

// ===================================
// UTILITY FUNCTIONS
// ===================================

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

function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

// ===================================
// PERFORMANCE MONITORING
// ===================================

window.addEventListener('load', function() {
    if ('performance' in window) {
        const perfData = window.performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log(`⚡ Page loaded in ${pageLoadTime}ms`);
    }
});


// ===================================
// ERROR HANDLING
// ===================================

window.addEventListener('error', function(e) {
    console.error('🔥 Error:', e.message);
});

console.log('✨ Candlelight Foundation - JavaScript loaded successfully!');

