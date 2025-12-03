// Homepage JavaScript

// DOM Elements
document.addEventListener('DOMContentLoaded', function() {
    const cartIcon = document.querySelector('.cart-icon span');
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    const ctaButtons = document.querySelectorAll('.cta-button');
    const dealButtons = document.querySelectorAll('.deal-btn');
    const tabButtons = document.querySelectorAll('.tab-btn');
    const productCards = document.querySelectorAll('.product-card');
    const newsletterForm = document.querySelector('.newsletter-form');
    const statNumbers = document.querySelectorAll('.stat-number');

    // Local cart count for home page only
    let localCartCount = 0;

    // Update cart display
    function updateCartDisplay() {
        if (cartIcon) {
            cartIcon.textContent = `🛒 Cart (${localCartCount})`;
        }
    }

    // Add to cart functionality
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productCard = this.closest('.product-card');
            const productName = productCard.querySelector('h4').textContent;
            // const productPrice = productCard.querySelector('.price').textContent;

            // cart.push({
            //     name: productName,
            //     price: productPrice,
            //     quantity: 1
            // });

            localCartCount++;
            updateCartDisplay();

            // Visual feedback
            const originalText = this.textContent;
            this.textContent = '✓ Added';
            this.style.background = '#27ae60';

            setTimeout(() => {
                this.textContent = originalText;
                this.style.background = '';
            }, 1500);

            console.log(`Added ${productName} to cart. Current count:`, localCartCount);

            // Show notification
            showNotification(`${productName} added to cart!`);
        });
    });

    // Deal buttons functionality
    dealButtons.forEach(button => {
        button.addEventListener('click', function() {
            const dealCard = this.closest('.deal-card');
            const dealName = dealCard.querySelector('h4').textContent;

            // Visual feedback
            this.textContent = '✓ Added to Cart';
            this.style.background = '#27ae60';

            localCartCount++;
            updateCartDisplay();

            showNotification(`${dealName} deal added to cart!`);

            setTimeout(() => {
                this.textContent = 'Get Deal';
                this.style.background = '';
            }, 1500);
        });
    });

    // Product tabs functionality
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');

            // Update active tab
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            // Filter products
            productCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (category === 'all' || cardCategory === category) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // CTA button functionality
    ctaButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.classList.contains('primary')) {
                // Shop Now - go to shop page
                window.location.href = '../shop.php';
            } else if (this.classList.contains('secondary')) {
                // View Deals - scroll to deals section
                const dealsSection = document.querySelector('#deals');
                if (dealsSection) {
                    const headerHeight = document.querySelector('.header').offsetHeight;
                    const targetPosition = dealsSection.offsetTop - headerHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Newsletter form submission
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const email = this.querySelector('input[type="email"]').value;
            const submitBtn = this.querySelector('button');
            const originalText = submitBtn.textContent;

            if (email) {
                submitBtn.textContent = 'Subscribing...';
                submitBtn.disabled = true;

                setTimeout(() => {
                    submitBtn.textContent = '✓ Subscribed!';
                    submitBtn.style.background = '#27ae60';

                    showNotification('Successfully subscribed to newsletter!');

                    // Reset form
                    this.reset();

                    setTimeout(() => {
                        submitBtn.textContent = originalText;
                        submitBtn.style.background = '';
                        submitBtn.disabled = false;
                    }, 2000);
                }, 1500);
            }
        });
    }

    // Animate statistics on scroll
    function animateStats() {
        statNumbers.forEach(stat => {
            const finalNumber = stat.textContent;
            const hasPlus = finalNumber.includes('+');
            const cleanNumber = finalNumber.replace(/[^0-9]/g, '');
            const targetNumber = parseInt(cleanNumber);

            if (!stat.classList.contains('animated')) {
                stat.classList.add('animated');
                let currentNumber = 0;
                const increment = targetNumber / 50;
                const timer = setInterval(() => {
                    currentNumber += increment;
                    if (currentNumber >= targetNumber) {
                        currentNumber = targetNumber;
                        clearInterval(timer);
                        stat.textContent = finalNumber;
                    } else {
                        stat.textContent = Math.floor(currentNumber) + (hasPlus ? '+' : '');
                    }
                }, 30);
            }
        });
    }

    // Intersection Observer for stats animation
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateStats();
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    const statisticsSection = document.querySelector('.statistics');
    if (statisticsSection) {
        statsObserver.observe(statisticsSection);
    }

    // Smooth scrolling for navigation
    const navLinks = document.querySelectorAll('.navbar a[href^="#"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);

            if (targetSection) {
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = targetSection.offsetTop - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Header scroll effect
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.header');
        if (window.scrollY > 100) {
            header.style.boxShadow = '0 4px 10px rgba(0,0,0,0.1)';
        } else {
            header.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
        }
    });

    // Notification system
    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            background: #2ecc71;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            font-weight: 500;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        setTimeout(() => {
            notification.style.transform = 'translateX(400px)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Lazy loading for images
    const images = document.querySelectorAll('img');
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.style.opacity = '0';
                img.addEventListener('load', function() {
                    this.style.transition = 'opacity 0.5s ease';
                    this.style.opacity = '1';
                });
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // Product card hover effects
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Search functionality (if needed)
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

        const authButtons = document.querySelector('.auth-buttons');
        if (authButtons) {
            authButtons.parentElement.insertBefore(searchInput, authButtons);

            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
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
    }

    // Add search when DOM is loaded
    addSearchFunctionality();

    // Initialize animations for elements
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

    // Observe feature items, product cards, and testimonial cards
    document.querySelectorAll('.feature-item, .product-card, .testimonial-card, .deal-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});