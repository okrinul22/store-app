// Cart functionality
let cart = [];
let cartCount = 0;

// DOM Elements
const cartIcon = document.querySelector('.cart-icon span');
const addToCartButtons = document.querySelectorAll('.add-to-cart');
const ctaButton = document.querySelector('.cta-button');
const contactForm = document.querySelector('.contact-form form');
const navLinks = document.querySelectorAll('.navbar a');

// Update cart display
function updateCartDisplay() {
    cartIcon.textContent = `🛒 Cart (${cartCount})`;
}

// Add to cart functionality
addToCartButtons.forEach(button => {
    button.addEventListener('click', function() {
        const productCard = this.closest('.product-card');
        const productName = productCard.querySelector('h4').textContent;
        const productPrice = productCard.querySelector('p').textContent;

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
    });
});

// Smooth scrolling for navigation links
navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');
        if (targetId.startsWith('#')) {
            e.preventDefault();
            const targetSection = document.querySelector(targetId);
            if (targetSection) {
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = targetSection.offsetTop - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        }
    });
});

// Shop Now button - scroll to products
ctaButton.addEventListener('click', function() {
    const productsSection = document.querySelector('.products');
    const headerHeight = document.querySelector('.header').offsetHeight;
    const targetPosition = productsSection.offsetTop - headerHeight;

    window.scrollTo({
        top: targetPosition,
        behavior: 'smooth'
    });
});

// Contact form submission
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const name = this.querySelector('input[type="text"]').value;
        const email = this.querySelector('input[type="email"]').value;
        const message = this.querySelector('textarea').value;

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
    });
}

// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    if (window.scrollY > 100) {
        header.style.boxShadow = '0 4px 10px rgba(0,0,0,0.1)';
    } else {
        header.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
    }
});

// Lazy loading animation for products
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

// Observe all product cards and feature cards
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');
    const featureCards = document.querySelectorAll('.feature-card');

    productCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    featureCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});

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