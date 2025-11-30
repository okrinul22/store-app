<?php
session_start();
require_once 'app/config/database.php';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: login.html');
    exit();
}

// Get user data
$user = get_user_data();
$is_logged_in = is_logged_in();
$cart_summary = getCartSummary($db);

// Get categories
$categories = [];
try {
    $categories = getCategories($db);
} catch(PDOException $e) {
    error_log("Error getting categories: " . $e->getMessage());
}

// Get products with filtering
$products = [];
$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';

try {
    $sql = "SELECT p.*, c.name as category_name, u.store_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.seller_id = u.id
            WHERE p.status = 'active'";

    $params = [];

    if ($category_filter) {
        $sql .= " AND c.name = ?";
        $params[] = $category_filter;
    }

    if ($search_query) {
        $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $search_term = '%' . $search_query . '%';
        $params[] = $search_term;
        $params[] = $search_term;
    }

    $sql .= " ORDER BY p.created_at DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Error getting products: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belanja - KrinGo</title>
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
                    <li><a href="public/home.php">Beranda</a></li>
                    <li><a href="shop.php" class="active">Belanja</a></li>
                    <li><a href="#deals">Promo</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <?php if ($is_logged_in): ?>
                    <span>Selamat datang, <?php echo htmlspecialchars($user['first_name']); ?>!</span>
                    <a href="app/profile.php" class="profile-btn">Profil</a>
                    <a href="app/logout.php" class="logout-btn">Keluar</a>
                <?php else: ?>
                    <a href="login.html" class="login-btn">Masuk</a>
                    <a href="register.html" class="register-btn">Daftar</a>
                <?php endif; ?>
                <div class="cart-icon">
                    <span>🛒 Keranjang (<?php echo $cart_summary['total_items']; ?>)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Search and Filter Section -->
    <section class="search-section" style="padding: 40px 0; background: #f8f9fa;">
        <div class="container">
            <form class="search-form" method="GET" action="shop.php">
                <div class="search-container">
                    <input type="text" name="search" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search_query); ?>" class="search-input">
                    <select name="category" class="category-filter">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['name']); ?>" <?php echo $category_filter === $category['name'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="search-btn">Cari</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" style="padding: 60px 0;">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 40px; color: #2c3e50;">Produk Tersedia</h2>

            <?php if (empty($products)): ?>
                <div class="no-products" style="text-align: center; padding: 60px 0;">
                    <p style="font-size: 1.2rem; color: #7f8c8d;">Tidak ada produk yang ditemukan.</p>
                    <a href="shop.php" class="btn-primary" style="margin-top: 20px;">Lihat Semua Produk</a>
                </div>
            <?php else: ?>
                <div class="products-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                            <?php if ($product['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 100%; height: 200px; background: #ecf0f1; display: flex; align-items: center; justify-content: center; color: #7f8c8d; font-size: 3rem;">
                                    📦
                                </div>
                            <?php endif; ?>

                            <div class="product-info" style="padding: 20px;">
                                <div class="product-category" style="color: #2ecc71; font-size: 0.9rem; margin-bottom: 8px;">
                                    <?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
                                </div>

                                <h3 class="product-name" style="margin: 0 0 10px 0; color: #2c3e50; font-size: 1.2rem;">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </h3>

                                <p class="product-description" style="color: #7f8c8d; margin-bottom: 15px; font-size: 0.9rem; line-height: 1.4;">
                                    <?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...
                                </p>

                                <div class="product-meta" style="margin-bottom: 15px; font-size: 0.85rem; color: #95a5a6;">
                                    <div>Stok: <?php echo number_format($product['stock']); ?></div>
                                    <?php if ($product['store_name']): ?>
                                        <div>Penjual: <?php echo htmlspecialchars($product['store_name']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="product-price" style="font-size: 1.5rem; color: #2ecc71; font-weight: bold; margin-bottom: 15px;">
                                    Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                                </div>

                                <div class="product-actions">
                                    <?php if ($is_logged_in): ?>
                                        <button class="btn-primary add-to-cart-btn" onclick="addToCart(<?php echo $product['id']; ?>)" style="width: 100%; padding: 12px; border: none; border-radius: 8px; background: #2ecc71; color: white; font-weight: 500; cursor: pointer; transition: background 0.3s ease;">
                                            + Tambah ke Keranjang
                                        </button>
                                    <?php else: ?>
                                        <a href="login.html" class="btn-primary" style="display: block; text-align: center; padding: 12px; text-decoration: none; border-radius: 8px; background: #2ecc71; color: white; font-weight: 500;">
                                            Login untuk Belanja
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
                        <li><a href="public/home.php">Beranda</a></li>
                        <li><a href="shop.php">Belanja</a></li>
                        <li><a href="#deals">Promo</a></li>
                        <li><a href="#about">Tentang</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kategori</h3>
                    <ul>
                        <?php foreach ($categories as $category): ?>
                            <li><a href="shop.php?category=<?php echo urlencode($category['name']); ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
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

    <script src="public/js/script.js"></script>
    <script>
        function addToCart(productId) {
            const button = event.target;
            const originalText = button.textContent;

            button.textContent = 'Menambahkan...';
            button.disabled = true;

            fetch('app/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=add&product_id=${productId}&quantity=1`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.textContent = '✓ Ditambahkan!';
                    button.style.background = '#27ae60';

                    // Update cart count in header
                    const cartIcon = document.querySelector('.cart-icon span');
                    if (cartIcon) {
                        const currentCount = parseInt(cartIcon.textContent.match(/\d+/)[0]);
                        cartIcon.textContent = `🛒 Keranjang (${currentCount + 1})`;
                    }

                    setTimeout(() => {
                        button.textContent = originalText;
                        button.style.background = '#2ecc71';
                        button.disabled = false;
                    }, 2000);
                } else {
                    button.textContent = 'Gagal!';
                    button.style.background = '#e74c3c';

                    setTimeout(() => {
                        button.textContent = originalText;
                        button.style.background = '#2ecc71';
                        button.disabled = false;
                    }, 2000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                button.textContent = 'Error!';
                button.style.background = '#e74c3c';

                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '#2ecc71';
                    button.disabled = false;
                }, 2000);
            });
        }

        // Add hover effect to product cards
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>

    <style>
        .search-container {
            display: flex;
            gap: 15px;
            max-width: 800px;
            margin: 0 auto;
        }

        .search-input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #2ecc71;
        }

        .category-filter {
            padding: 12px 20px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            background: white;
            min-width: 150px;
        }

        .search-btn {
            padding: 12px 30px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .search-btn:hover {
            background: #27ae60;
        }

        .btn-primary {
            display: inline-block;
            padding: 12px 30px;
            background: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .btn-primary:hover {
            background: #27ae60;
        }

        @media (max-width: 768px) {
            .search-container {
                flex-direction: column;
                gap: 10px;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)) !important;
                gap: 20px !important;
            }
        }
    </style>
</body>
</html>