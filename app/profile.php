<?php
require_once 'config/database.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('../login.php');
}

$user = get_user_data();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    // Update basic info
    if (!empty($first_name) && !empty($last_name)) {
        try {
            $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $phone, $user['id']]);

            // Update session data
            $_SESSION['user_data']['first_name'] = $first_name;
            $_SESSION['user_data']['last_name'] = $last_name;
            $_SESSION['user_data']['phone'] = $phone;

            $_SESSION['success'] = 'Profil berhasil diperbarui!';
            $user = get_user_data(); // Refresh user data
        } catch(PDOException $e) {
            $errors['update'] = 'Gagal memperbarui profil. Silakan coba lagi.';
        }
    }

    // Change password if requested
    if (!empty($current_password)) {
        // Verify current password
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $stored_password = $stmt->fetchColumn();

        if (password_verify($current_password, $stored_password)) {
            if (strlen($new_password) >= 6 && $new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $user['id']]);
                $_SESSION['success'] = 'Password berhasil diubah!';
            } else {
                $errors['password'] = 'Password baru harus minimal 6 karakter dan cocok dengan konfirmasi';
            }
        } else {
            $errors['password'] = 'Password saat ini tidak benar';
        }
    }
}

// Get user orders
$orders = [];
try {
    $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
    $stmt->execute([$user['id']]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Handle error
}

// Get user cart summary
$cart_summary = ['total_items' => 0];
try {
    $cart_summary = getCartSummary($db);
} catch(PDOException $e) {
    // Handle error
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - KrinGo</title>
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
                    <li><a href="profile.php" class="active">Profil</a></li>
                    <li><a href="<?php echo $user['role'] === 'seller' ? 'seller_dashboard.php' : '#'; ?>"><?php echo $user['role'] === 'seller' ? 'Dashboard Penjual' : ''; ?></a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <span class="user-info">Selamat datang, <?php echo htmlspecialchars($user['first_name']); ?>!</span>
                <a href="logout.php" class="logout-btn">Keluar</a>
                <div class="cart-icon">
                    <span>🛒 Keranjang (<?php echo $cart_summary['total_items']; ?>)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Profile Section -->
    <section class="auth-section">
        <div class="container">
            <div class="profile-container">
                <div class="profile-sidebar">
                    <div class="profile-avatar">
                        <img src="uploads/users/<?php echo htmlspecialchars($user['avatar'] ?? 'default-avatar.png'); ?>"
                                     alt="Profile Avatar"
                                     onerror="this.src='https://via.placeholder.com/150x150/2ecc71/ffffff?text=AVATAR'">
                        <h3><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                        <span class="user-role"><?php echo ucfirst($user['role']); ?></span>
                        <?php if ($user['store_name']): ?>
                            <p class="store-name">🏪 <?php echo htmlspecialchars($user['store_name']); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="profile-stats">
                        <div class="stat-item">
                            <span class="stat-number"><?php echo count($orders); ?></span>
                            <span class="stat-label">Pesanan</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo $cart_summary['total_items']; ?></span>
                            <span class="stat-label">Item Keranjang</span>
                        </div>
                    </div>

                    <?php if ($user['role'] === 'seller'): ?>
                        <div class="seller-actions">
                            <a href="seller_dashboard.php" class="btn-primary">Kelola Produk</a>
                            <a href="seller_analytics.php" class="btn-secondary">Laporan Penjualan</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="profile-content">
                    <div class="profile-tabs">
                        <button class="tab-btn active" onclick="showTab('info')">Informasi Profil</button>
                        <button class="tab-btn" onclick="showTab('orders')">Pesanan Saya</button>
                        <button class="tab-btn" onclick="showTab('security')">Keamanan</button>
                    </div>

                    <?php if (isset($errors['update'])): ?>
                        <div class="error-message"><?php echo htmlspecialchars($errors['update']); ?></div>
                    <?php endif; ?>

                    <?php if (isset($errors['password'])): ?>
                        <div class="error-message"><?php echo htmlspecialchars($errors['password']); ?></div>
                    <?php endif; ?>

                    <!-- Profile Info Tab -->
                    <div id="info-tab" class="tab-content active">
                        <h2>Informasi Profil</h2>
                        <form class="auth-form" method="POST">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">Nama Depan</label>
                                    <input type="text" id="first_name" name="first_name"
                                           value="<?php echo htmlspecialchars($user['first_name']); ?>"
                                           required>
                                </div>
                                <div class="form-group">
                                    <label for="last_name">Nama Belakang</label>
                                    <input type="text" id="last_name" name="last_name"
                                           value="<?php echo htmlspecialchars($user['last_name']); ?>"
                                           required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                <small>Email tidak dapat diubah</small>
                            </div>

                            <div class="form-group">
                                <label for="phone">Nomor Telepon</label>
                                <input type="tel" id="phone" name="phone"
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                       placeholder="+628xxxxxx">
                            </div>

                            <?php if ($user['role'] === 'seller'): ?>
                                <div class="form-group">
                                    <label for="store_name">Nama Toko</label>
                                    <input type="text" id="store_name" name="store_name"
                                           value="<?php echo htmlspecialchars($user['store_name'] ?? ''); ?>"
                                           placeholder="Nama toko Anda">
                                </div>

                                <div class="form-group">
                                    <label for="business_license">Nomor Izin Usaha</label>
                                    <input type="text" id="business_license" name="business_license"
                                           value="<?php echo htmlspecialchars($user['business_license'] ?? ''); ?>"
                                           placeholder="Nomor izin usaha">
                                </div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="newsletter" id="newsletter"
                                           <?php echo $user['newsletter'] ? 'checked' : ''; ?>>
                                    <span class="checkmark"></span>
                                    Kirim saya penawaran eksklusif dan update
                                </label>
                            </div>

                            <button type="submit" class="auth-button primary">Simpan Perubahan</button>
                        </form>
                    </div>

                    <!-- Orders Tab -->
                    <div id="orders-tab" class="tab-content">
                        <h2>Pesanan Saya</h2>
                        <?php if (empty($orders)): ?>
                            <div class="no-orders">
                                <p>Anda belum memiliki pesanan.</p>
                                <a href="index.php" class="btn-primary">Mulai Belanja</a>
                            </div>
                        <?php else: ?>
                            <div class="orders-list">
                                <?php foreach ($orders as $order): ?>
                                    <div class="order-card">
                                        <div class="order-header">
                                            <div>
                                                <h4>Pesanan #<?php echo $order['order_number']; ?></h4>
                                                <p class="order-date"><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
                                            </div>
                                            <div class="order-status">
                                                <span class="status-<?php echo $order['status']; ?>">
                                                    <?php echo ucfirst($order['status']); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="order-details">
                                            <div class="order-total">
                                                <span>Total: </span>
                                                <strong>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></strong>
                                            </div>
                                            <div class="order-actions">
                                                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn-secondary">Lihat Detail</a>
                                            <?php if ($order['status'] === 'delivered'): ?>
                                                <a href="#" class="btn-primary">Beri Ulasan</a>
                                            <?php endif; ?>
                                        </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Security Tab -->
                    <div id="security-tab" class="tab-content">
                        <h2>Keamanan Akun</h2>
                        <form class="auth-form" method="POST">
                            <div class="form-group">
                                <label for="current_password">Password Saat Ini</label>
                                <div class="password-input">
                                    <input type="password" id="current_password" name="current_password"
                                           placeholder="Masukkan password saat ini">
                                    <button type="button" class="toggle-password" onclick="togglePassword('current_password')">
                                        👁️
                                    </button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="new_password">Password Baru</label>
                                <div class="password-input">
                                    <input type="password" id="new_password" name="new_password"
                                           placeholder="Masukkan password baru (minimal 6 karakter)">
                                    <button type="button" class="toggle-password" onclick="togglePassword('new_password')">
                                        👁️
                                    </button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="confirm_password">Konfirmasi Password Baru</label>
                                <div class="password-input">
                                    <input type="password" id="confirm_password" name="confirm_password"
                                           placeholder="Konfirmasi password baru">
                                    <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                        👁️
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="auth-button primary">Ubah Password</button>
                        </form>
                    </div>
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
                        <li><a href="index.php">Belanja</a></li>
                        <li><a href="profile.php">Profil</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Layanan Pelanggan</h3>
                    <ul>
                        <li><a href="#">Pusat Bantuan</a></li>
                        <li><a href="#">Lacak Pesanan</a></li>
                        <li><a href="#">Pengembalian</a></li>
                        <li><a href="#">Info Pengiriman</a></li>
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

    <script src="assets/js/auth.js"></script>
    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggleBtn = field.nextElementSibling;

            if (field.type === 'password') {
                field.type = 'text';
                toggleBtn.textContent = '👁️‍🗨️';
            } else {
                field.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }

        // Tab functionality
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });

            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');
        }

        <?php if (isset($_SESSION['success'])): ?>
            showNotification('<?php echo htmlspecialchars($_SESSION['success']); ?>');
        <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'notification success';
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
    </script>

    <style>
        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .profile-sidebar {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .profile-avatar {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-avatar img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #2ecc71;
            margin-bottom: 15px;
        }

        .profile-avatar h3 {
            margin: 10px 0 5px;
            color: #333;
        }

        .profile-avatar p {
            color: #666;
            margin-bottom: 10px;
        }

        .user-role {
            display: inline-block;
            background: #2ecc71;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .store-name {
            color: #27ae60;
            font-weight: 600;
            margin-top: 10px;
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            padding: 20px 0;
            border-top: 1px solid #eee;
            margin-bottom: 20px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            display: block;
            font-size: 1.5rem;
            font-weight: 700;
            color: #2ecc71;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .seller-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .profile-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .profile-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
        }

        .tab-btn {
            background: none;
            border: none;
            padding: 12px 24px;
            color: #666;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }

        .tab-btn:hover {
            color: #2ecc71;
        }

        .tab-btn.active {
            color: #2ecc71;
            border-bottom-color: #2ecc71;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .no-orders {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .order-card {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
            transition: box-shadow 0.3s;
        }

        .order-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .order-date {
            color: #666;
            font-size: 0.9rem;
        }

        .order-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending { background: #f39c12; color: white; }
        .status-processing { background: #3498db; color: white; }
        .status-shipped { background: #9b59b6; color: white; }
        .status-delivered { background: #27ae60; color: white; }
        .status-cancelled { background: #e74c3c; color: white; }

        .order-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-total strong {
            color: #2ecc71;
            font-size: 1.1rem;
        }

        .order-actions {
            display: flex;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .profile-sidebar {
                order: 2;
            }

            .profile-content {
                order: 1;
            }

            .profile-tabs {
                overflow-x: auto;
                white-space: nowrap;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .order-details {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .order-actions {
                width: 100%;
                justify-content: flex-start;
            }
        }
    </style>

    <script src="../public/js/script.js"></script>
</body>
</html>