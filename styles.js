// FiveOutBound - Interactive JavaScript

document.addEventListener('DOMContentLoaded', function() {
   
    // ================================
    // Navigation Scroll Effect
    // ================================
    const nav = document.querySelector('.main-nav');
    let lastScroll = 0;
   
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
       
        if (currentScroll > 100) {
            nav.style.background = 'rgba(26, 35, 50, 0.98)';
            nav.style.boxShadow = '0 5px 30px rgba(0, 0, 0, 0.3)';
        } else {
            nav.style.background = 'rgba(26, 35, 50, 0.95)';
            nav.style.boxShadow = 'none';
        }
       
        lastScroll = currentScroll;
    });
   
    // ================================
    // Smooth Scroll for Anchor Links
    // ================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    const headerOffset = 100;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                   
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
   
    // ================================
    // Intersection Observer for Animations
    // ================================
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
   
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
   
    // Observe elements for fade-in animation
    const animateElements = document.querySelectorAll(
        '.service-preview-card, .feature-item, .why-card, .stat-item, ' +
        '.value-card, .timeline-item, .cert-badge, .support-member, ' +
        '.faq-item, .payment-card'
    );
   
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
   
    // ================================
    // Contact Form Handling
    // ================================
    const contactForm = document.getElementById('contactForm');
   
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
           
            // Get form data
            const formData = new FormData(contactForm);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });
           
            // Validate required fields
            const requiredFields = ['firstName', 'lastName', 'email', 'service', 'message'];
            let isValid = true;
           
            requiredFields.forEach(field => {
                const input = contactForm.querySelector(`[name="${field}"]`);
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#dc3545';
                    setTimeout(() => {
                        input.style.borderColor = '';
                    }, 3000);
                }
            });
           
            if (!isValid) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }
           
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const emailInput = contactForm.querySelector('[name="email"]');
            if (!emailRegex.test(emailInput.value)) {
                emailInput.style.borderColor = '#dc3545';
                showNotification('Please enter a valid email address', 'error');
                setTimeout(() => {
                    emailInput.style.borderColor = '';
                }, 3000);
                return;
            }
           
            // Simulate form submission
            const submitButton = contactForm.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.textContent = 'Sending...';
            submitButton.disabled = true;
           
            // Simulate API call
            setTimeout(() => {
                showNotification('Thank you for contacting us! We will get back to you within 24 hours.', 'success');
                contactForm.reset();
                submitButton.textContent = originalText;
                submitButton.disabled = false;
            }, 1500);
        });
    }
   
    // ================================
    // Notification System
    // ================================
    function showNotification(message, type = 'success') {
        // Remove existing notifications
        const existingNotification = document.querySelector('.notification');
        if (existingNotification) {
            existingNotification.remove();
        }
       
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
       
        // Add styles
        Object.assign(notification.style, {
            position: 'fixed',
            top: '100px',
            right: '20px',
            padding: '1.5rem 2rem',
            borderRadius: '10px',
            backgroundColor: type === 'success' ? '#10b981' : '#ef4444',
            color: 'white',
            fontWeight: '600',
            boxShadow: '0 10px 40px rgba(0, 0, 0, 0.3)',
            zIndex: '10000',
            animation: 'slideInRight 0.4s ease',
            maxWidth: '400px'
        });
       
        document.body.appendChild(notification);
       
        // Remove after 5 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.4s ease';
            setTimeout(() => notification.remove(), 400);
        }, 5000);
    }
   
    // Add animation keyframes
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
       
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
   
    // ================================
    // Stats Counter Animation
    // ================================
    const statNumbers = document.querySelectorAll('.stat-number');
   
    const animateCounter = (element) => {
        const target = element.textContent;
        const isPercentage = target.includes('%');
        const isCurrency = target.includes('$');
        const isPlusSign = target.includes('+');
       
        // Extract number
        let numericValue = parseFloat(target.replace(/[^0-9.]/g, ''));
       
        if (isNaN(numericValue)) return;
       
        const duration = 2000;
        const steps = 60;
        const increment = numericValue / steps;
        let current = 0;
       
        const timer = setInterval(() => {
            current += increment;
            if (current >= numericValue) {
                current = numericValue;
                clearInterval(timer);
            }
           
            let displayValue = Math.floor(current).toString();
            if (isPercentage) displayValue += '%';
            if (isPlusSign) displayValue += '+';
           
            element.textContent = displayValue;
        }, duration / steps);
    };
   
    // Observe stat numbers
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.dataset.animated) {
                entry.target.dataset.animated = 'true';
                animateCounter(entry.target);
            }
        });
    }, { threshold: 0.5 });
   
    statNumbers.forEach(stat => statsObserver.observe(stat));
   
    // ================================
    // Active Navigation Link
    // ================================
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('.nav-menu a');
   
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href').split('#')[0];
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });
   
    // ================================
    // Service Cards Hover Effect
    // ================================
    const serviceCards = document.querySelectorAll('.service-preview-card, .service-card');
   
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
       
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
   
    // ================================
    // Parallax Effect for Hero
    // ================================
    const heroSection = document.querySelector('.hero-home');
   
    if (heroSection) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallaxSpeed = 0.5;
            heroSection.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
        });
    }
   
    // ================================
    // Form Input Focus Effects
    // ================================
    const formInputs = document.querySelectorAll('input, textarea, select');
   
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.transform = 'scale(1.02)';
        });
       
        input.addEventListener('blur', function() {
            this.style.transform = 'scale(1)';
        });
    });
   
    // ================================
    // Mobile Menu Toggle (if needed)
    // ================================
    // This can be expanded for mobile responsive menu
    const createMobileMenu = () => {
        if (window.innerWidth <= 968) {
            const navMenu = document.querySelector('.nav-menu');
            if (navMenu) {
                navMenu.style.display = 'none';
                // Add mobile menu button and functionality here if needed
            }
        }
    };
   
    createMobileMenu();
    window.addEventListener('resize', createMobileMenu);
   
    // ================================
    // Page Load Animation
    // ================================
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
   
    console.log('FiveOutBound website loaded successfully ✓');
});
