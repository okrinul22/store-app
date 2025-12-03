<?php
session_start();
require_once '../app/config/database.php';

// Check if user is logged in
$is_logged_in = is_logged_in();
$user = null;
if ($is_logged_in) {
    $user = get_user_data();
}

// Get categories for display
$categories = [];
try {
    $categories = getCategories($db);
} catch (Exception $e) {
    $error_message = "Unable to load categories.";
}

// Get featured products
$featured_products = [];
try {
    $stmt = $db->prepare("SELECT p.*, c.name as category_name, u.store_name
                          FROM products p
                          LEFT JOIN categories c ON p.category_id = c.id
                          LEFT JOIN users u ON p.seller_id = u.id
                          WHERE p.status = 'active' AND p.is_featured = 1
                          ORDER BY p.created_at DESC LIMIT 6");
    $stmt->execute();
    $featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = "Unable to load featured products.";
}

// Handle cart display
$cart_summary = ['total_items' => 0];
if ($is_logged_in) {
    try {
        $cart_summary = getCartSummary($db);
    } catch (Exception $e) {
        // Cart unavailable, continue with 0 items
    }
}

// Format price to Rupiah
function format_rupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KrinGo - Beranda</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="images/image_icon.png" alt="KrinGo Logo" style="height: 40px; width: auto;">
                <h1>KrinGo</h1>
            </div>
            <nav class="navbar">
                <ul class="nav-links">
                    <li><a href="home.php" class="active">Beranda</a></li>
                    <li><a href="../../shop.php">Belanja</a></li>
                    <li><a href="#deals">Promo</a></li>
                    <li><a href="../tentang.php">Tentang</a></li>
                    <li><a href="#contact" onclick="scrollToContact(event)">Kontak</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <?php if ($is_logged_in): ?>
                    <span class="user-info">Selamat datang, <?php echo htmlspecialchars($user['first_name']); ?>!</span>
                    <a href="../app/profile.php" class="profile-btn">Profil</a>
                    <a href="../app/logout.php" class="logout-btn">Keluar</a>
                <?php else: ?>
                    <a href="../../login.php" class="login-btn">Masuk</a>
                    <a href="../../register.php" class="register-btn">Daftar</a>
                <?php endif; ?>
                <div class="cart-icon">
                    <span>🛒 Keranjang (<?php echo $cart_summary['total_items']; ?>)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Selamat Datang di KrinGo</h2>
                <p>Produk Segar, Makanan Berkualitas & Minuman Menyegarkan</p>
                <div class="hero-buttons">
                    <button class="cta-button primary" onclick="window.location.href='../../shop.php'">Belanja Sekarang</button>
                    <button class="cta-button secondary" onclick="scrollToSection('deals')">Lihat Promo</button>
                </div>
            </div>
            <div class="hero-image">
                <div class="featured-product">
                    <span>🥭 Buah Segar</span>
                    <span class="price">Rp 25.000/kg</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Showcase -->
    <section class="features-showcase">
        <div class="container">
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">🚚</div>
                    <h3>Pengiriman Cepat</h3>
                    <p>Pengiriman di hari yang sama untuk pembelian di atas Rp 500.000</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🌟</div>
                    <h3>Kualitas Terbaik</h3>
                    <p>Produk premium yang dipilih dengan teliti</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">💰</div>
                    <h3>Harga Terbaik</h3>
                    <p>Harga kompetitif dengan promo harian</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🛡️</div>
                    <h3>Garansi 100%</h3>
                    <p>Kepuasan terjamin atau uang kembali</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <h2 class="section-title">Produk Unggulan</h2>
            <div class="product-tabs">
                <button class="tab-btn active" onclick="filterProducts('all')">Semua Produk</button>
                <?php foreach ($categories as $category): ?>
                    <button class="tab-btn" onclick="filterProducts('<?php echo strtolower($category['name']); ?>')">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="products-grid" id="productsGrid">
                <?php if (!empty($featured_products)): ?>
                    <?php foreach ($featured_products as $product): ?>
                        <div class="product-card featured" data-category="<?php echo strtolower($product['category_name'] ?? 'uncategorized'); ?>">
                            <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                <div class="product-badge">Diskon</div>
                            <?php endif; ?>
                            <img src="uploads/products/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>"
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='https://via.placeholder.com/200x150/2ecc71/ffffff?text=Product'">
                            <div class="product-info">
                                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                <?php if ($product['store_name']): ?>
                                    <p class="seller">🏪 <?php echo htmlspecialchars($product['store_name']); ?></p>
                                <?php endif; ?>
                                <div class="rating">
                                    ⭐⭐⭐⭐⭐ (<?php echo number_format($product['rating'], 1); ?>)
                                </div>
                                <p class="price">
                                    <?php echo format_rupiah($product['price']); ?>
                                    <span>/<?php echo htmlspecialchars($product['unit'] ?? 'pcs'); ?></span>
                                </p>
                                <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                    <p class="original-price"><?php echo format_rupiah($product['original_price']); ?></p>
                                <?php endif; ?>
                                <?php if ($is_logged_in): ?>
                                    <button class="add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                                        Tambah ke Keranjang
                                    </button>
                                <?php else: ?>
                                    <button class="add-to-cart" onclick="alert('Silakan masuk terlebih dahulu')">
                                        Tambah ke Keranjang
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-products">
                        <p>Belum ada produk unggalan saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Special Deals -->
    <section id="deals" class="special-deals">
        <div class="container">
            <h2 class="section-title">Promo Spesial Hari Ini</h2>
            <div class="deals-grid">
                <div class="deal-card">
                    <div class="deal-discount">-30%</div>
                    <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=150&h=150&fit=crop&crop=center" alt="Paket Buah" onerror="this.src='https://picsum.photos/150/150?random=1'">
                    <h4>Paket Buah Campur</h4>
                    <p class="original-price">Rp 299.000</p>
                    <p class="deal-price">Rp 209.000</p>
                    <button class="deal-btn" onclick="showNotification('Promo ditambahkan ke keranjang!')">Dapatkan Promo</button>
                </div>

                <div class="deal-card">
                    <div class="deal-discount">-25%</div>
                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=150&h=150&fit=crop&crop=center" alt="Menu Makan" onerror="this.src='https://picsum.photos/150/150?random=2'">
                    <h4>Paket Makan Siang</h4>
                    <p class="original-price">Rp 159.000</p>
                    <p class="deal-price">Rp 119.000</p>
                    <button class="deal-btn" onclick="showNotification('Promo ditambahkan ke keranjang!')">Dapatkan Promo</button>
                </div>

                <div class="deal-card">
                    <div class="deal-discount">-40%</div>
                    <img src="https://images.unsplash.com/photo-1544145945-f90425440c7e?w=150&h=150&fit=crop&crop=center" alt="Paket Minuman" onerror="this.src='https://picsum.photos/150/150?random=3'">
                    <h4>Paket Minuman Segar</h4>
                    <p class="original-price">Rp 249.000</p>
                    <p class="deal-price">Rp 149.000</p>
                    <button class="deal-btn" onclick="showNotification('Promo ditambahkan ke keranjang!')">Dapatkan Promo</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="statistics">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3 class="stat-number">10.000+</h3>
                    <p>Pelanggan Puas</p>
                </div>
                <div class="stat-item">
                    <h3 class="stat-number">500+</h3>
                    <p>Produk Tersedia</p>
                </div>
                <div class="stat-item">
                    <h3 class="stat-number">50+</h3>
                    <p>Penjual Lokal</p>
                </div>
                <div class="stat-item">
                    <h3 class="stat-number">24/7</h3>
                    <p>Layanan Pelanggan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Testimonials -->
    <section class="testimonials">
        <div class="container">
            <h2 class="section-title">Apa Kata Pelanggan Kami</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                    <p>"Kualitas produk sangat bagus dan pengiriman super cepat! Sangat merekomendasikan KrinGo."</p>
                    <div class="customer-info">
                        <strong>Sarah Johnson</strong>
                        <span>Pelanggan Terverifikasi</span>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                    <p>"Pilihan buah dan sayuran segar yang melimpah. Harganya tidak ada duanya!"</p>
                    <div class="customer-info">
                        <strong>Budi Santoso</strong>
                        <span>Pelanggan Terverifikasi</span>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="stars">⭐⭐⭐⭐⭐</div>
                    <p>"Senang bisa berbelanja dari rumah. Semuanya tiba segar dan tepat waktu."</p>
                    <div class="customer-info">
                        <strong>Maya Putri</strong>
                        <span>Pelanggan Terverifikasi</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content">
                <h2>Dapatkan Update Promo Terbaru</h2>
                <p>Berlangganan untuk mendapatkan penawaran eksklusif dan update produk baru</p>
                <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                    <input type="email" placeholder="Masukkan email Anda" required>
                    <button type="submit">Berlangganan</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>KrinGo</h3>
                    <p>Sumber terpercaya untuk buah segar, makanan berkualitas, dan minuman menyegarkan.</p>
                </div>
                <div class="footer-section">
                    <h3>Link Cepat</h3>
                    <ul>
                        <li><a href="home.php">Beranda</a></li>
                        <li><a href="../../shop.php">Belanja</a></li>
                        <li><a href="#deals">Promo</a></li>
                        <?php if ($is_logged_in): ?>
                            <li><a href="../app/profile.php">Profil</a></li>
                        <?php else: ?>
                            <li><a href="../../login.php">Masuk</a></li>
                            <li><a href="../../register.php">Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kategori</h3>
                    <ul>
                        <li><a href="../shop.php?category=Buah Segar">Buah Segar</a></li>
                        <li><a href="../shop.php?category=Makanan">Makanan</a></li>
                        <li><a href="../shop.php?category=Minuman">Minuman</a></li>
                        <li><a href="#deals">Promo Spesial</a></li>
                    </ul>
                </div>
                <div class="footer-section" id="contact">
                    <h3>Info Kontak</h3>
                    <p>📍 Toko Online Tersedia</p>
                    <p>📞 +6282385218649</p>
                    <p>📧 okri.nul22@gmail.com</p>
                    <p>🕒 Sen-Sab: 08:00-20:00, Min: 09:00-18:00</p>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-left">
                    <p>&copy; 2024 KrinGo. Hak cipta dilindungi. | <a href="#">Kebijakan Privasi</a> | <a href="#">Syarat & Ketentuan</a></p>
                </div>
                <div class="footer-right">
                    <div class="social-links-bottom">
                        <a href="https://github.com/okrinul22" target="_blank" title="GitHub">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                        <a href="http://instagram.com/okrinulhamdi/" target="_blank" title="Instagram">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12c0-3.403 2.759-6.162 6.162-6.162s6.162 2.759 6.162 6.162-2.759 6.162-6.162 6.162-6.162-2.759-6.162-6.162zm12 0c0-3.226-2.614-5.838-5.838-5.838s-5.838 2.612-5.838 5.838c0 3.224 2.614 5.838 5.838 5.838s5.838-2.614 5.838-5.838zm1.482-6.809c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44zm-3.419 6.809c0 2.654-2.151 4.805-4.805 4.805s-4.805-2.151-4.805-4.805 2.151-4.805 4.805-4.805 4.805 2.151 4.805 4.805z"/>
                            </svg>
                        </a>
                        <a href="http://web.facebook.com/okrinul.hamdi.5/" target="_blank" title="Facebook">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="http://linkedin.com/in/okrinul-hamdi-63287521a/" target="_blank" title="LinkedIn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script src="js/home.js"></script>
    <script>
        // Cart functionality for logged-in users
        <?php if ($is_logged_in): ?>
        function addToCart(productId) {
            const button = event.target;
            const originalText = button.textContent;

            button.textContent = 'Menambahkan...';
            button.disabled = true;

            fetch('../app/cart.php?action=add_to_cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=1`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.textContent = '✓ Ditambahkan';
                    button.style.background = '#27ae60';
                    updateCartCount();
                    showNotification(data.message);

                    setTimeout(() => {
                        button.textContent = originalText;
                        button.style.background = '';
                        button.disabled = false;
                    }, 1500);
                } else {
                    button.textContent = originalText;
                    button.disabled = false;
                    showNotification(data.message || 'Gagal menambahkan ke keranjang', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                button.textContent = originalText;
                button.disabled = false;
                showNotification('Kesalahan jaringan. Silakan coba lagi.', 'error');
            });
        }

        function updateCartCount() {
            fetch('../app/cart.php?action=get_cart')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const cartIcon = document.querySelector('.cart-icon span');
                        if (cartIcon) {
                            cartIcon.textContent = `🛒 Keranjang (${data.data.total_items})`;
                        }
                    }
                });
        }

        // Update cart count on page load
        document.addEventListener('DOMContentLoaded', updateCartCount);
        <?php endif; ?>

        function filterProducts(category) {
            const productCards = document.querySelectorAll('.product-card');
            const tabButtons = document.querySelectorAll('.tab-btn');

            // Update active tab
            tabButtons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            productCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (category === 'all' || cardCategory === category.toLowerCase()) {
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
        }

        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = section.offsetTop - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        }

        function subscribeNewsletter(event) {
            event.preventDefault();
            const email = event.target.querySelector('input[type="email"]').value;

            // Here you would typically send this to your server
            showNotification(`Terima kasih! Email ${email} telah berlangganan newsletter kami.`);
            event.target.reset();
        }

        // Notification system
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.textContent = message;
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: ${type === 'error' ? '#e74c3c' : '#2ecc71'};
                color: white;
                padding: 15px 20px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                z-index: 10000;
                transform: translateX(400px);
                transition: transform 0.3s ease;
                font-weight: 500;
                max-width: 300px;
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

        function scrollToContact(event) {
            event.preventDefault();
            const contactSection = document.getElementById('contact');
            if (contactSection) {
                contactSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    </script>

    <?php if (isset($_SESSION['success'])): ?>
        <script>
            showNotification('<?php echo htmlspecialchars($_SESSION['success']); ?>');
        </script>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
</body>
</html>