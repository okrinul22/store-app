// Global error handler to catch unhandled JavaScript errors
window.addEventListener('error', function(e) {
    console.log('JavaScript Error:', e.error);
});

// Global error handler for unhandled promise rejections
window.addEventListener('unhandledrejection', function(e) {
    console.log('Unhandled Promise Rejection:', e.reason);
    e.preventDefault(); // Prevent the error from showing in console
});

// Cart functionality
let cart = [];
let cartCount = 0;

// DOM Elements - will be initialized when DOM is ready
let cartIcon, addToCartButtons, ctaButton, contactForm, navLinks;

// Update cart display
function updateCartDisplay() {
    if (cartIcon) {
        cartIcon.textContent = `🛒 Cart (${cartCount})`;
    }
}

// Initialize all DOM elements and event listeners
function initializeApp() {
    try {
        // Get DOM elements
        cartIcon = document.querySelector('.cart-icon span');
        addToCartButtons = document.querySelectorAll('.add-to-cart');
        ctaButton = document.querySelector('.cta-button');
        contactForm = document.querySelector('.contact-form form');
        navLinks = document.querySelectorAll('.navbar a');

        // Add to cart functionality
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                try {
                    const productCard = this.closest('.product-card');
                    if (productCard) {
                        const productNameElement = productCard.querySelector('h4');
                        const productPriceElement = productCard.querySelector('p');

                        if (productNameElement && productPriceElement) {
                            const productName = productNameElement.textContent;
                            const productPrice = productPriceElement.textContent;

                            cart.push({
                                name: productName,
                                price: productPrice,
                                quantity: 1
                            });

                            cartCount++;
                            updateCartDisplay();

                            // Visual feedback
                            this.textContent = '✓ Added';
                            this.style.background = '#27ae60';

                            setTimeout(() => {
                                this.textContent = 'Add to Cart';
                                this.style.background = '#2ecc71';
                            }, 1000);

                            console.log(`Added ${productName} to cart. Current cart:`, cart);
                        }
                    }
                } catch (error) {
                    console.log('Add to cart error:', error);
                }
            });
        });

        // Smooth scrolling for navigation links
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                try {
                    const targetId = this.getAttribute('href');
                    if (targetId && targetId.startsWith('#')) {
                        e.preventDefault();
                        const targetSection = document.querySelector(targetId);
                        const header = document.querySelector('.header');

                        if (targetSection && header) {
                            const headerHeight = header.offsetHeight;
                            const targetPosition = targetSection.offsetTop - headerHeight;

                            window.scrollTo({
                                top: targetPosition,
                                behavior: 'smooth'
                            });
                        }
                    }
                } catch (error) {
                    console.log('Navigation link error:', error);
                }
            });
        });

        // Shop Now button - scroll to products
        if (ctaButton) {
            ctaButton.addEventListener('click', function() {
                try {
                    const productsSection = document.querySelector('.products');
                    const header = document.querySelector('.header');

                    if (productsSection && header) {
                        const headerHeight = header.offsetHeight;
                        const targetPosition = productsSection.offsetTop - headerHeight;

                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                } catch (error) {
                    console.log('Shop Now button error:', error);
                }
            });
        }

        // Contact form submission
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                try {
                    e.preventDefault();

                    const name = this.querySelector('input[type="text"]')?.value;
                    const email = this.querySelector('input[type="email"]')?.value;
                    const message = this.querySelector('textarea')?.value;

                    if (name && email && message) {
                        // Simulate form submission
                        const submitBtn = this.querySelector('.submit-btn');
                        const originalText = submitBtn.textContent;

                        submitBtn.textContent = 'Sending...';
                        submitBtn.disabled = true;

                        setTimeout(() => {
                            submitBtn.textContent = '✓ Message Sent!';
                            submitBtn.style.background = '#27ae60';

                            // Reset form
                            this.reset();

                            setTimeout(() => {
                                submitBtn.textContent = originalText;
                                submitBtn.style.background = '';
                                submitBtn.disabled = false;
                            }, 2000);

                            console.log('Form submitted:', { name, email, message });
                        }, 1500);
                    }
                } catch (error) {
                    console.log('Contact form error:', error);
                }
            });
        }
    } catch (error) {
        console.log('Initialization error:', error);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    initializeLazyLoading();
});

// Header scroll effect with transparency
window.addEventListener('scroll', function() {
    try {
        const header = document.querySelector('.header');
        const navbar = document.querySelector('.navbar');

        if (header) {
            if (window.scrollY > 50) {
                // Apply transparent navbar when scrolled down
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.backdropFilter = 'blur(10px)';
                header.style.webkitBackdropFilter = 'blur(10px)';
                header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
                header.style.borderBottom = '1px solid rgba(0,0,0,0.05)';

                // Add transparent class to navbar for additional styling
                if (navbar) {
                    navbar.classList.add('navbar-transparent');
                }
            } else {
                // Reset to original navbar when at top
                header.style.background = '';
                header.style.backdropFilter = '';
                header.style.webkitBackdropFilter = '';
                header.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
                header.style.borderBottom = '';

                // Remove transparent class from navbar
                if (navbar) {
                    navbar.classList.remove('navbar-transparent');
                }
            }
        }
    } catch (error) {
        console.log('Header scroll effect error:', error);
    }
});

// Lazy loading animation for products
function initializeLazyLoading() {
    try {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        const productCards = document.querySelectorAll('.product-card');
        const featureCards = document.querySelectorAll('.feature-card');

        productCards.forEach(card => {
            if (card) {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            }
        });

        featureCards.forEach(card => {
            if (card) {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            }
        });
    } catch (error) {
        console.log('Lazy loading initialization error:', error);
    }
}

// Mobile menu functionality (if needed for smaller screens)
function createMobileMenu() {
    const navbar = document.querySelector('.navbar');
    const header = document.querySelector('.header .container');

    if (window.innerWidth <= 768) {
        if (!document.querySelector('.mobile-menu-toggle')) {
            const menuToggle = document.createElement('div');
            menuToggle.className = 'mobile-menu-toggle';
            menuToggle.innerHTML = '☰';
            menuToggle.style.cssText = `
                font-size: 1.5rem;
                cursor: pointer;
                display: block;
                color: #333;
            `;

            header.insertBefore(menuToggle, navbar);

            menuToggle.addEventListener('click', function() {
                navbar.style.display = navbar.style.display === 'block' ? 'none' : 'block';
            });

            navbar.style.display = 'none';
        }
    } else {
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        if (menuToggle) {
            menuToggle.remove();
        }
        navbar.style.display = 'block';
    }
}

// Initialize mobile menu on load and resize
window.addEventListener('load', createMobileMenu);
window.addEventListener('resize', createMobileMenu);

// Search functionality (placeholder)
function addSearchFunctionality() {
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.placeholder = 'Search products...';
    searchInput.style.cssText = `
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 25px;
        font-size: 1rem;
        margin-right: 15px;
        width: 200px;
    `;

    const cartIcon = document.querySelector('.cart-icon').parentElement;
    cartIcon.parentElement.insertBefore(searchInput, cartIcon);

    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const productCards = document.querySelectorAll('.product-card');

        productCards.forEach(card => {
            const productName = card.querySelector('h4').textContent.toLowerCase();
            if (productName.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// Add search when DOM is loaded
document.addEventListener('DOMContentLoaded', addSearchFunctionality);