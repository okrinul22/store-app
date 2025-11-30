<?php
session_start();
require_once 'app/config/database.php';

// Redirect to home page if accessed directly
header('Location: public/home.php');
exit();

// Get user data
$user = get_user_data();

// Get all products
$featured_products = [];
$categories = [];

try {
    $categories = getCategories($db);
    $stmt = $db->prepare("SELECT p.*, c.name as category_name, u.store_name
                          FROM products p
                          LEFT JOIN categories c ON p.category_id = c.id
                          LEFT JOIN users u ON p.seller_id = u.id
                          WHERE p.status = 'active'
                          ORDER BY p.created_at DESC LIMIT 12");
    $stmt->execute();
    $featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = "Unable to load products. Please try again later.";
}

// Format price to Rupiah
function format_rupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// Handle cart display
$cart_summary = ['total_items' => 0, 'total' => 0];
if (is_logged_in()) {
    try {
        $cart_summary = getCartSummary($db);
    } catch (Exception $e) {
        // Cart unavailable, continue with 0 items
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KrinGo - Toko Online Segar</title>
    <link rel="stylesheet" href="public/css/styles.css">
    <link rel="stylesheet" href="public/css/home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="public/images/image_icon.png" alt="KrinGo Logo" style="height: 40px; width: auto;">
                <h1>KrinGo</h1>
            </div>
            <nav class="navbar">
                <ul class="nav-links">
                    <li><a href="home.php" class="active">Beranda</a></li>
                    <li><a href="index.php">Belanja</a></li>
                    <li><a href="#deals">Promo</a></li>
                    <li><a href="../app/profile.php">Profil</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <span class="user-info">Selamat datang, <?php echo htmlspecialchars($user['first_name']); ?>!</span>
                <a href="../app/logout.php" class="logout-btn">Keluar</a>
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
                    <button class="cta-button primary" onclick="window.location.href='#products'">Belanja Sekarang</button>
                    <button class="cta-button secondary" onclick="scrollToSection('deals')">Lihat Promo</button>
                </div>
            </div>
            <div class="hero-image">
                <div class="featured-product">
                    <span>🥭 Buah Segar</span>
                    <span class="price"><?php echo format_rupiah(25000); ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Search -->
    <section class="product-search">
        <div class="container">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Cari produk (contoh: sate, daging, jus)..." onkeyup="searchProducts()">
                <button class="search-btn" onclick="searchProducts()">🔍 Cari</button>
            </div>
            <div class="quick-categories">
                <button onclick="filterByCategory('all')">Semua</button>
                <?php foreach ($categories as $category): ?>
                    <button onclick="filterByCategory('<?php echo strtolower($category['name']); ?>')">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <div class="container">
            <h2 class="section-title">Produk Unggulan</h2>
            <div class="products-grid" id="productsGrid">
                <?php if (!empty($featured_products)): ?>
                    <?php foreach ($featured_products as $product): ?>
                        <div class="product-card" data-category="<?php echo strtolower($product['category_name'] ?? 'uncategorized'); ?>">
                            <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                <div class="product-badge">Diskon</div>
                            <?php endif; ?>
                            <img src="public/uploads/products/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>"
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
                                <div class="price-container">
                                    <p class="price"><?php echo format_rupiah($product['price']); ?>
                                        <span>/<?php echo htmlspecialchars($product['unit'] ?? 'pcs'); ?></span>
                                    </p>
                                    <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                        <p class="original-price"><?php echo format_rupiah($product['original_price']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="stock-info">
                                    <span>Stok: <?php echo $product['stock_quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?></span>
                                </div>
                                <div class="quantity-controls">
                                    <button onclick="decreaseQuantity(this)" class="qty-btn">-</button>
                                    <input type="number" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" class="quantity-input" readonly>
                                    <button onclick="increaseQuantity(this)" class="qty-btn">+</button>
                                </div>
                                <button class="add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>, this)">
                                    Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-products">
                        <p>Belum ada produk tersedia saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Cart Modal -->
    <div id="cartModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Keranjang Belanja</h3>
                <span class="close" onclick="closeCartModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="cartItems"></div>
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="cartSubtotal"><?php echo format_rupiah($cart_summary['subtotal'] ?? 0); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (10%):</span>
                        <span id="cartTax"><?php echo format_rupiah(($cart_summary['subtotal'] ?? 0) * 0.1); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span id="cartTotal"><?php echo format_rupiah($cart_summary['total'] ?? 0); ?></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="clearCart()">Kosongkan Keranjang</button>
                <button class="btn-primary" onclick="checkout()">Checkout</button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>KrinGo</h3>
                    <p>Sumber terpercaya untuk buah segar, makanan berkualitas, dan minuman menyegarkan.</p>
                    <div class="social-links">
                        <a href="https://github.com/okrinul22" target="_blank">💻 GitHub</a>
                        <a href="http://instagram.com/okrinulhamdi/" target="_blank">📷 Instagram</a>
                        <a href="http://web.facebook.com/okrinul.hamdi.5/" target="_blank">📘 Facebook</a>
                        <a href="http://linkedin.com/in/okrinul-hamdi-63287521a/" target="_blank">💼 LinkedIn</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Link Cepat</h3>
                    <ul>
                        <li><a href="home.php">Beranda</a></li>
                        <li><a href="index.php">Belanja</a></li>
                        <li><a href="#deals">Promo</a></li>
                        <li><a href="../app/profile.php">Profil</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kategori</h3>
                    <ul>
                        <?php foreach ($categories as $category): ?>
                            <li><a href="index.php?category=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Info Kontak</h3>
                    <p>📍 Toko Online Tersedia</p>
                    <p>📞 +6282385218649</p>
                    <p>📧 okri.nul22@gmail.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 KrinGo. Hak cipta dilindungi. | <a href="#">Kebijakan Privasi</a> | <a href="#">Syarat & Ketentuan</a></p>
            </div>
        </div>
    </footer>

    <script src="public/js/home.js"></script>
    <script>
        // Format price to Rupiah
        function formatRupiah(amount) {
            return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
        }

        // Cart functionality
        let cart = [];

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

        function addToCart(productId, button) {
            const productCard = button.closest('.product-card');
            const productName = productCard.querySelector('h4').textContent;
            const priceText = productCard.querySelector('.price').textContent;
            const price = parseInt(priceText.replace(/[^\d]/g, ''));
            const quantity = parseInt(productCard.querySelector('.quantity-input').value);

            button.textContent = 'Menambahkan...';
            button.disabled = true;

            fetch('../app/app/cart.php?action=add_to_cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.textContent = '✓ Ditambahkan';
                    button.style.background = '#27ae60';
                    showNotification(`${productName} (${quantity}x) ditambahkan ke keranjang!`);
                    updateCartCount();
                    openCartModal();

                    setTimeout(() => {
                        button.textContent = 'Tambah ke Keranjang';
                        button.style.background = '';
                        button.disabled = false;
                    }, 2000);
                } else {
                    button.textContent = 'Tambah ke Keranjang';
                    button.disabled = false;
                    showNotification(data.message || 'Gagal menambahkan ke keranjang', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                button.textContent = 'Tambah ke Keranjang';
                button.disabled = false;
                showNotification('Kesalahan jaringan. Silakan coba lagi.', 'error');
            });
        }

        function increaseQuantity(button) {
            const input = button.parentElement.querySelector('.quantity-input');
            const maxStock = parseInt(input.max);
            let currentValue = parseInt(input.value);
            if (currentValue < maxStock) {
                input.value = currentValue + 1;
            }
        }

        function decreaseQuantity(button) {
            const input = button.parentElement.querySelector('.quantity-input');
            let currentValue = parseInt(input.value);
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        }

        function searchProducts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const productCards = document.querySelectorAll('.product-card');

            productCards.forEach(card => {
                const productName = card.querySelector('h4').textContent.toLowerCase();
                if (productName.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function filterByCategory(category) {
            const productCards = document.querySelectorAll('.product-card');

            productCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (category === 'all' || cardCategory === category.toLowerCase()) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function openCartModal() {
            loadCartItems();
            document.getElementById('cartModal').style.display = 'block';
        }

        function closeCartModal() {
            document.getElementById('cartModal').style.display = 'none';
        }

        function loadCartItems() {
            fetch('../app/app/cart.php?action=get_cart')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayCartItems(data.data.items);
                        updateCartSummary(data.data);
                    }
                });
        }

        function displayCartItems(items) {
            const cartItemsContainer = document.getElementById('cartItems');
            if (items.length === 0) {
                cartItemsContainer.innerHTML = '<p>Keranjang belanja kosong</p>';
                return;
            }

            let html = '';
            items.forEach(item => {
                html += `
                    <div class="cart-item">
                        <img src="public/uploads/products/${item.image || 'placeholder.jpg'}" alt="${item.name}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        <div class="cart-item-details">
                            <h4>${item.name}</h4>
                            <p>${formatRupiah(item.price)} x ${item.quantity} = ${formatRupiah(item.price * item.quantity)}</p>
                        </div>
                        <button class="remove-item" onclick="removeFromCart(${item.id})">🗑️</button>
                    </div>
                `;
            });
            cartItemsContainer.innerHTML = html;
        }

        function removeFromCart(itemId) {
            if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
                fetch('../app/app/cart.php?action=remove_from_cart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `item_id=${itemId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadCartItems();
                        updateCartCount();
                        showNotification('Item dihapus dari keranjang');
                    }
                });
            }
        }

        function clearCart() {
            if (confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
                fetch('../app/app/cart.php?action=clear_cart', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeCartModal();
                        updateCartCount();
                        showNotification('Keranjang dikosongkan');
                    }
                });
            }
        }

        function updateCartSummary(data) {
            document.getElementById('cartSubtotal').textContent = formatRupiah(data.subtotal);
            document.getElementById('cartTax').textContent = formatRupiah(data.subtotal * 0.1);
            document.getElementById('cartTotal').textContent = formatRupiah(parseFloat(data.total));
        }

        function updateCartCount() {
            fetch('../app/app/cart.php?action=get_cart')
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

        function checkout() {
            window.location.href = '../app/checkout.php';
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

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('cartModal');
            if (event.target === modal) {
                closeCartModal();
            }
        }

        // Open cart when cart icon is clicked
        document.querySelector('.cart-icon').addEventListener('click', openCartModal);

        <?php if (isset($_SESSION['success'])): ?>
            showNotification('<?php echo htmlspecialchars($_SESSION['success']); ?>');
        <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
    </script>

    <style>
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }

        .quantity-input {
            width: 60px;
            text-align: center;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: #f8f9fa;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .qty-btn:hover {
            background: #e9ecef;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: none;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .close {
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-summary {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .summary-row.total {
            font-weight: bold;
            font-size: 1.2em;
            color: #2ecc71;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            gap: 10px;
        }

        .btn-primary, .btn-secondary {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-primary {
            background: #2ecc71;
            color: white;
        }

        .btn-primary:hover {
            background: #27ae60;
        }

        .btn-secondary {
            background: #e74c3c;
            color: white;
        }

        .btn-secondary:hover {
            background: #c0392b;
        }

        .remove-item {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            padding: 5px;
        }

        .product-search {
            background: #f8f9fa;
            padding: 30px 0;
            margin-bottom: 30px;
        }

        .search-container {
            display: flex;
            gap: 10px;
            max-width: 600px;
            margin: 0 auto 20px;
        }

        .search-container input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #ddd;
            border-radius: 25px;
            font-size: 1rem;
        }

        .search-btn {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
        }

        .quick-categories {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .quick-categories button {
            background: white;
            color: #666;
            border: 1px solid #ddd;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .quick-categories button:hover {
            background: #2ecc71;
            color: white;
            border-color: #2ecc71;
        }

        .seller {
            color: #666;
            font-size: 0.9rem;
            margin: 5px 0;
        }

        .price-container {
            margin: 10px 0;
        }

        .stock-info {
            color: #27ae60;
            font-size: 0.9rem;
            margin: 5px 0;
        }

        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
                margin: 10px auto;
            }

            .search-container {
                flex-direction: column;
            }

            .quick-categories {
                justify-content: flex-start;
                overflow-x: auto;
                flex-wrap: nowrap;
            }
        }
    </style>
</body>
</html>