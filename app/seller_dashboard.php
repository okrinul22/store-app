<?php
require_once 'config/database.php';

// Check if user is logged in and is a seller
if (!is_logged_in() || $_SESSION['user_data']['role'] !== 'seller') {
    redirect('../public/home.php');
}

$user = get_user_data();

// Get seller's products
$seller_products = [];
try {
    $stmt = $db->prepare("SELECT p.*, c.name as category_name
                          FROM products p
                          LEFT JOIN categories c ON p.category_id = c.id
                          WHERE p.seller_id = ?
                          ORDER BY p.created_at DESC");
    $stmt->execute([$user['id']]);
    $seller_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Unable to load products.";
}

// Handle add/edit product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $original_price = floatval($_POST['original_price'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $stock_quantity = intval($_POST['stock_quantity'] ?? 0);
    $unit = sanitize_input($_POST['unit'] ?? 'piece');
    $product_id = intval($_POST['product_id'] ?? 0);
    $sku = sanitize_input($_POST['sku'] ?? '');

    $errors = [];

    if (empty($name)) $errors['name'] = 'Nama produk wajib diisi';
    if ($price <= 0) $errors['price'] = 'Harga harus lebih dari 0';
    if ($stock_quantity < 0) $errors['stock'] = 'Stok tidak boleh negatif';

    if (empty($errors)) {
        try {
            if ($product_id > 0) {
                // Update existing product
                $stmt = $db->prepare("UPDATE products SET name = ?, description = ?, price = ?, original_price = ?,
                                     category_id = ?, stock_quantity = ?, unit = ?, sku = ?, updated_at = NOW()
                                     WHERE id = ? AND seller_id = ?");
                $stmt->execute([$name, $description, $price, $original_price, $category_id, $stock_quantity, $unit, $sku, $product_id, $user['id']]);
                $_SESSION['success'] = 'Produk berhasil diperbarui!';
            } else {
                // Add new product
                if (empty($sku)) {
                    $sku = 'PRD' . time() . rand(100, 999);
                }
                $stmt = $db->prepare("INSERT INTO products (seller_id, category_id, name, description, price, original_price,
                                     sku, stock_quantity, unit) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user['id'], $category_id, $name, $description, $price, $original_price, $sku, $stock_quantity, $unit]);
                $_SESSION['success'] = 'Produk berhasil ditambahkan!';
            }
            redirect('app/seller_dashboard.php');
        } catch (PDOException $e) {
            $errors['database'] = 'Gagal menyimpan produk. Silakan coba lagi.';
        }
    }
}

// Get categories
$categories = [];
try {
    $stmt = $db->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle error
}

// Get product for editing
$editing_product = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([intval($_GET['edit']), $user['id']]);
    $editing_product = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get seller statistics
$sales_count = 0;
$total_revenue = 0;
try {
    $stmt = $db->prepare("SELECT COUNT(*) as total_sales, SUM(oi.total) as revenue
                          FROM order_items oi
                          JOIN orders o ON oi.order_id = o.id
                          WHERE oi.seller_id = ? AND o.status = 'delivered'");
    $stmt->execute([$user['id']]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    $sales_count = $stats['total_sales'];
    $total_revenue = $stats['revenue'] ?: 0;
} catch (PDOException $e) {
    // Handle error
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - KrinGo</title>
    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="../public/images/image_icon.png" alt="KrinGo Logo" style="height: 40px; width: auto;">
                <h1>KrinGo</h1>
            </div>
            <nav class="navbar">
                <ul class="nav-links">
                    <li><a href="home.php">Beranda</a></li>
                    <li><a href="index.php">Belanja</a></li>
                    <li><a href="seller_dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="profile.php">Profil</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <span class="user-info">Selamat datang, <?php echo htmlspecialchars($user['first_name']); ?>!</span>
                <a href="logout.php" class="logout-btn">Keluar</a>
            </div>
        </div>
    </header>

    <!-- Dashboard Section -->
    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-header">
                <div class="dashboard-welcome">
                    <h2>Dashboard Penjual</h2>
                    <p><?php echo htmlspecialchars($user['store_name'] ?? 'Toko Anda'); ?></p>
                </div>
                <div class="dashboard-actions">
                    <button class="btn-primary" onclick="showAddProductForm()">+ Tambah Produk</button>
                    <button class="btn-secondary" onclick="refreshDashboard()">🔄 Refresh</button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-info">
                        <h3><?php echo count($seller_products); ?></h3>
                        <p>Total Produk</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <h3>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
                        <p>Total Pendapatan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-info">
                        <h3><?php echo $sales_count; ?></h3>
                        <p>Total Penjualan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-info">
                        <h3>4.8</h3>
                        <p>Rating Rata-rata</p>
                    </div>
                </div>
            </div>

            <!-- Product Management -->
            <div class="product-management">
                <div class="management-header">
                    <h3>Manajemen Produk</h3>
                    <div class="search-bar">
                        <input type="text" id="productSearch" placeholder="Cari produk..." onkeyup="searchProducts()">
                        <select id="categoryFilter" onchange="filterByCategory()">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Add/Edit Product Form -->
                <div id="productForm" class="product-form" style="display: none;">
                    <div class="form-header">
                        <h3><?php echo $editing_product ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h3>
                        <button class="close-form" onclick="hideProductForm()">&times;</button>
                    </div>

                    <?php if (isset($errors['database'])): ?>
                        <div class="error-message"><?php echo htmlspecialchars($errors['database']); ?></div>
                    <?php endif; ?>

                    <form class="auth-form" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $editing_product['id'] ?? 0; ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nama Produk</label>
                                <input type="text" id="name" name="name" required
                                    value="<?php echo htmlspecialchars($editing_product['name'] ?? ''); ?>"
                                    placeholder="contoh: Sate Ayam 5 Tusuk">
                                <?php if (isset($errors['name'])): ?>
                                    <span class="form-error"><?php echo htmlspecialchars($errors['name']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="sku">SKU</label>
                                <input type="text" id="sku" name="sku"
                                    value="<?php echo htmlspecialchars($editing_product['sku'] ?? ''); ?>"
                                    placeholder="Kode unik produk">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea id="description" name="description" rows="4"
                                placeholder="Deskripsi lengkap produk Anda"
                                required><?php echo htmlspecialchars($editing_product['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="price">Harga (Rp)</label>
                                <input type="number" id="price" name="price" min="0" step="100" required
                                    value="<?php echo $editing_product['price'] ?? ''; ?>"
                                    placeholder="50000">
                                <?php if (isset($errors['price'])): ?>
                                    <span class="form-error"><?php echo htmlspecialchars($errors['price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="original_price">Harga Asli (Rp)</label>
                                <input type="number" id="original_price" name="original_price" min="0" step="100"
                                    value="<?php echo $editing_product['original_price'] ?? ''; ?>"
                                    placeholder="70000">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="category_id">Kategori</label>
                                <select id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>"
                                            <?php echo ($editing_product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="stock_quantity">Stok</label>
                                <input type="number" id="stock_quantity" name="stock_quantity" min="0" required
                                    value="<?php echo $editing_product['stock_quantity'] ?? ''; ?>"
                                    placeholder="10">
                                <?php if (isset($errors['stock'])): ?>
                                    <span class="form-error"><?php echo htmlspecialchars($errors['stock']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="unit">Satuan</label>
                            <select id="unit" name="unit" required>
                                <option value="piece" <?php echo ($editing_product['unit'] == 'piece') ? 'selected' : ''; ?>>Pcs</option>
                                <option value="kg" <?php echo ($editing_product['unit'] == 'kg') ? 'selected' : ''; ?>>Kg</option>
                                <option value="liter" <?php echo ($editing_product['unit'] == 'liter') ? 'selected' : ''; ?>>Liter</option>
                                <option value="porsi" <?php echo ($editing_product['unit'] == 'porsi') ? 'selected' : ''; ?>>Porsi</option>
                                <option value="botol" <?php echo ($editing_product['unit'] == 'botol') ? 'selected' : ''; ?>>Botol</option>
                                <option value="ikat" <?php echo ($editing_product['unit'] == 'ikat') ? 'selected' : ''; ?>>Ikat</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="auth-button primary">
                                <?php echo $editing_product ? 'Update Produk' : 'Tambah Produk'; ?>
                            </button>
                            <button type="button" class="auth-button secondary" onclick="hideProductForm()">Batal</button>
                        </div>
                    </form>
                </div>

                <!-- Products Table -->
                <div class="products-table">
                    <?php if (empty($seller_products)): ?>
                        <div class="no-products">
                            <p>Belum ada produk yang ditambahkan.</p>
                            <button class="btn-primary" onclick="showAddProductForm()">+ Tambah Produk Pertama</button>
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($seller_products as $product): ?>
                                    <tr>
                                        <td>
                                            <img src="uploads/products/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>"
                                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                                onerror="this.src='https://via.placeholder.com/50x50/2ecc71/ffffff?text=IMG'">
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                            <br>
                                            <small>SKU: <?php echo htmlspecialchars($product['sku']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                        <td>
                                            <span class="stock-badge <?php echo $product['stock_quantity'] > 10 ? 'in-stock' : ($product['stock_quantity'] > 0 ? 'low-stock' : 'out-of-stock'); ?>">
                                                <?php echo $product['stock_quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></strong>
                                            <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                                <br>
                                                <small><s>Rp <?php echo number_format($product['original_price'], 0, ',', '.'); ?></s></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge <?php echo $product['status']; ?>">
                                                <?php echo ucfirst($product['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-edit" onclick="editProduct(<?php echo $product['id']; ?>)">✏️</button>
                                                <?php if ($product['status'] === 'active'): ?>
                                                    <button class="btn-deactivate" onclick="toggleProductStatus(<?php echo $product['id']; ?>, 'inactive')">⏸️</button>
                                                <?php else: ?>
                                                    <button class="btn-activate" onclick="toggleProductStatus(<?php echo $product['id']; ?>, 'active')">▶️</button>
                                                <?php endif; ?>
                                                <button class="btn-delete" onclick="deleteProduct(<?php echo $product['id']; ?>)">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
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
                        <li><a href="seller_dashboard.php">Dashboard</a></li>
                        <li><a href="profile.php">Profil</a></li>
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

    <script src="../public/js/auth.js"></script>
    <script>
        // Category mapping for JavaScript filtering
        const categoryMap = {
            <?php foreach ($categories as $category): ?> '<?php echo $category['id']; ?>': '<?php echo addslashes($category['name']); ?>',
            <?php endforeach; ?>
        };

        function showAddProductForm() {
            document.getElementById('productForm').style.display = 'block';
            // Reset form
            document.getElementById('productForm').querySelector('h3').textContent = 'Tambah Produk Baru';
            document.querySelector('input[name="product_id"]').value = '0';
            document.querySelector('#productForm form').reset();
            window.scrollTo({
                top: 300,
                behavior: 'smooth'
            });
        }

        function hideProductForm() {
            document.getElementById('productForm').style.display = 'none';
        }

        function editProduct(productId) {
            window.location.href = `seller_dashboard.php?edit=${productId}`;
        }

        function toggleProductStatus(productId, status) {
            if (confirm(`Apakah Anda yakin ingin ${status === 'active' ? 'mengaktifkan' : 'menonaktifkan'} produk ini?`)) {
                // Implement status toggle logic here
                alert('Status produk akan diperbarui');
            }
        }

        function deleteProduct(productId) {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.')) {
                // Implement delete logic here
                alert('Produk akan dihapus');
            }
        }

        function searchProducts() {
            const searchTerm = document.getElementById('productSearch').value.toLowerCase();
            const rows = document.querySelectorAll('.products-table tbody tr');

            rows.forEach(row => {
                const productName = row.cells[1].textContent.toLowerCase();
                if (productName.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function filterByCategory() {
            const categoryId = document.getElementById('categoryFilter').value;
            const rows = document.querySelectorAll('.products-table tbody tr');

            rows.forEach(row => {
                const categoryName = categoryMap[categoryId];
                if (!categoryId || row.cells[2].textContent.trim() === categoryName) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function refreshDashboard() {
            location.reload();
        }

        <?php if (isset($_SESSION['success'])): ?>
            alert('<?php echo htmlspecialchars($_SESSION['success']); ?>');
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
    </script>

    <style>
        .dashboard-section {
            padding: 40px 0;
            background: #f8f9fa;
            min-height: 100vh;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .dashboard-welcome h2 {
            color: #333;
            margin-bottom: 5px;
        }

        .dashboard-welcome p {
            color: #666;
            font-size: 1.1rem;
        }

        .dashboard-actions {
            display: flex;
            gap: 10px;
        }

        .btn-primary {
            background: #2ecc71;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: #27ae60;
        }

        .btn-secondary {
            background: #3498db;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-secondary:hover {
            background: #2980b9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 2.5rem;
            background: #2ecc71;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-info h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #666;
            margin: 0;
        }

        .product-management {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .management-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
        }

        .search-bar input,
        .search-bar select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }

        .product-form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .close-form {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .products-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .products-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            color: #333;
        }

        .products-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #dee2e6;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .action-buttons button {
            padding: 5px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-edit {
            background: #3498db;
            color: white;
        }

        .btn-deactivate {
            background: #f39c12;
            color: white;
        }

        .btn-activate {
            background: #27ae60;
            color: white;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .stock-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .in-stock {
            background: #d4edda;
            color: #155724;
        }

        .low-stock {
            background: #fff3cd;
            color: #856404;
        }

        .out-of-stock {
            background: #f8d7da;
            color: #721c24;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-badge.active {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.inactive {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.out_of_stock {
            background: #f8d7da;
            color: #721c24;
        }

        .no-products {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-products p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                gap: 20px;
                align-items: stretch;
            }

            .dashboard-actions {
                justify-content: center;
            }

            .management-header {
                flex-direction: column;
                gap: 15px;
            }

            .search-bar {
                flex-direction: column;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .products-table {
                overflow-x: auto;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>

    <script src="../public/js/script.js"></script>
</body>

</html>