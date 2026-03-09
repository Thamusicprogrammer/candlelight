/**
 * CANDLELIGHT FOUNDATION - SAFE ANIMATIONS
 * NO TEXT ANIMATIONS - COMPLETELY NAVIGATION SAFE
 */

(function() {
    'use strict';
    
    // ===================================
    // SAFE COUNTER ANIMATION (Numbers only)
    // ===================================
    function initCounters() {
        const counters = document.querySelectorAll('.counter');
        
        if (counters.length === 0) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.counted) {
                    entry.target.dataset.counted = 'true';
                    const target = parseInt(entry.target.dataset.target) || 100;
                    let current = 0;
                    
                    const timer = setInterval(() => {
                        current += Math.ceil(target / 50);
                        if (current >= target) {
                            entry.target.textContent = target.toLocaleString();
                            clearInterval(timer);
                        } else {
                            entry.target.textContent = current.toLocaleString();
                        }
                    }, 30);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => observer.observe(counter));
    }
    
    // ===================================
    // SAFE IMAGE ANIMATIONS (No text)
    // ===================================
    function initImageAnimations() {
        const images = document.querySelectorAll('img[data-animate]');
        
        if (images.length === 0) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'scale(1)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        
        images.forEach(img => {
            img.style.opacity = '0.6';
            img.style.transform = 'scale(0.95)';
            img.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(img);
        });
    }
    
    // ===================================
    // SAFE CARD ANIMATIONS (No text)
    // ===================================
    function initCardAnimations() {
        const cards = document.querySelectorAll('.service-card, .image-card');
        
        if (cards.length === 0) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        
        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(card);
        });
    }
    
    // ===================================
    // INITIALIZE (NO TEXT ANIMATIONS!)
    // ===================================
    document.addEventListener('DOMContentLoaded', function() {
        // Only run these - NO text animations!
        initCounters();
        initImageAnimations();
        initCardAnimations();
        
        console.log('✅ Safe animations loaded (NO text effects)');
    });
    
})();