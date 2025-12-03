<?php
session_start();
// Clear any previous success messages
if (isset($_SESSION['success'])) {
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - KrinGo</title>
    <link rel="stylesheet" href="public/css/styles.css">
    <link rel="stylesheet" href="public/css/auth.css">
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
                    <li><a href="shop.php">Belanja</a></li>
                    <li><a href="public/home.php#deals">Promo</a></li>
                    <li><a href="public/home.php#contact">Kontak</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="login.php" class="login-btn">Masuk</a>
                <div class="cart-icon">
                    <span>🛒 Keranjang (0)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Register Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-image">
                    <div class="auth-image-content">
                        <h2>Bergabung dengan KrinGo!</h2>
                        <p>Daftar sekarang dan nikmati produk segar, makanan berkualitas, dan minuman menyegarkan.</p>
                        <div class="feature-list">
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Akses ke produk premium</span>
                            </div>
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Penawaran eksklusif anggota</span>
                            </div>
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Pengiriman gratis untuk member</span>
                            </div>
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Program loyalitas pelanggan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="auth-form">
                    <?php if (isset($_SESSION['errors'])): ?>
                        <div class="error-messages" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                            <?php foreach ($_SESSION['errors'] as $error): ?>
                                <p style="margin: 0 0 10px 0;">• <?php echo htmlspecialchars($error); ?></p>
                            <?php endforeach; ?>
                        </div>
                        <?php
                        // Clear errors after displaying
                        unset($_SESSION['errors']);
                        unset($_SESSION['old_input']);
                        ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="success-messages" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                            <p style="margin: 0;">✅ <?php echo htmlspecialchars($_SESSION['success']); ?></p>
                        </div>
                        <?php
                        // Clear success after displaying
                        unset($_SESSION['success']);
                        ?>
                    <?php endif; ?>

                    <div class="form-header">
                        <h2>Buat Akun Baru</h2>
                        <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
                    </div>

                    <form class="register-form" action="app/register.php" method="POST" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">Nama Depan</label>
                                <div class="input-group">
                                    <span class="input-icon">👤</span>
                                    <input type="text" id="first_name" name="first_name" required placeholder="Nama depan Anda">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Nama Belakang</label>
                                <div class="input-group">
                                    <span class="input-icon">👤</span>
                                    <input type="text" id="last_name" name="last_name" required placeholder="Nama belakang Anda">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-group">
                                <span class="input-icon">📧</span>
                                <input type="email" id="email" name="email" required placeholder="email@example.com">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <div class="input-group">
                                <span class="input-icon">📱</span>
                                <input type="tel" id="phone" name="phone" required placeholder="0812-3456-7890">
                            </div>
                        </div>

                        <!-- Account Type Selection -->
                        <div class="form-group">
                            <label>Jenis Akun</label>
                            <div class="account-type-selection">
                                <label class="radio-option">
                                    <input type="radio" name="user_type" value="customer" id="customer_type" checked onchange="toggleSellerFields()">
                                    <span class="radio-custom"></span>
                                    <div class="radio-content">
                                        <strong>Pelanggan</strong>
                                        <span>Beli produk segar dan makanan</span>
                                    </div>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="user_type" value="seller" id="seller_type" onchange="toggleSellerFields()">
                                    <span class="radio-custom"></span>
                                    <div class="radio-content">
                                        <strong>Penjual</strong>
                                        <span>Jual produk Anda di KrinGo</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Seller Fields (Initially Hidden) -->
                        <div id="seller_fields" style="display: none;">
                            <div class="form-group">
                                <label for="store_name">Nama Toko</label>
                                <div class="input-group">
                                    <span class="input-icon">🏪</span>
                                    <input type="text" id="store_name" name="store_name" placeholder="Nama toko Anda">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="business_license">Nomor Izin Usaha (Opsional)</label>
                                <div class="input-group">
                                    <span class="input-icon">📋</span>
                                    <input type="text" id="business_license" name="business_license" placeholder="Nomor izin usaha">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-icon">🔒</span>
                                <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter">
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">👁️</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Konfirmasi Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-icon">🔒</span>
                                <input type="password" id="confirm_password" name="confirmPassword" required placeholder="Konfirmasi kata sandi">
                                <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁️</button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms" required>
                                <span class="checkmark"></span>
                                Saya setuju dengan <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a>
                            </label>
                        </div>

                        <button type="submit" class="submit-btn">Daftar Sekarang</button>

                        <div class="divider">
                            <span>atau daftar dengan</span>
                        </div>

                        <div class="social-login">
                            <button type="button" class="social-btn google">
                                <span>🔍</span> Google
                            </button>
                            <button type="button" class="social-btn facebook">
                                <span>📘</span> Facebook
                            </button>
                        </div>
                    </form>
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
                        <li><a href="public/home.php">Beranda</a></li>
                        <li><a href="shop.php">Belanja</a></li>
                        <li><a href="public/home.php#deals">Promo</a></li>
                        <li><a href="login.php">Masuk</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kategori</h3>
                    <ul>
                        <li><a href="public/index.php">Buah Segar</a></li>
                        <li><a href="public/index.php">Makanan</a></li>
                        <li><a href="public/index.php">Minuman</a></li>
                        <li><a href="public/home.php#deals">Promo Spesial</a></li>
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

    <script src="public/js/script.js"></script>
    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleBtn = passwordInput.nextElementSibling;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }

        function toggleSellerFields() {
            const sellerType = document.getElementById('seller_type');
            const sellerFields = document.getElementById('seller_fields');

            if (sellerType.checked) {
                sellerFields.style.display = 'block';
            } else {
                sellerFields.style.display = 'none';
            }
        }

        // Form validation
        document.querySelector('.register-form').addEventListener('submit', function(e) {
            const firstName = document.getElementById('first_name').value;
            const lastName = document.getElementById('last_name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const terms = document.querySelector('input[name="terms"]').checked;

            if (!firstName || !lastName || !email || !phone || !password || !confirmPassword) {
                e.preventDefault();
                showNotification('Silakan isi semua field yang wajib diisi', 'error');
                return;
            }

            if (!isValidEmail(email)) {
                e.preventDefault();
                showNotification('Email tidak valid', 'error');
                return;
            }

            if (password.length < 8) {
                e.preventDefault();
                showNotification('Kata sandi minimal 8 karakter', 'error');
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                showNotification('Kata sandi tidak cocok', 'error');
                return;
            }

            if (!terms) {
                e.preventDefault();
                showNotification('Anda harus menyetujui syarat dan ketentuan', 'error');
                return;
            }
        });

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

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
    </script>

    <style>
        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .account-type-selection {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .radio-option {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .radio-option:hover {
            border-color: #2ecc71;
            background: #f8fff8;
        }

        .radio-option input[type="radio"] {
            display: none;
        }

        .radio-custom {
            width: 20px;
            height: 20px;
            border: 2px solid #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .radio-option input[type="radio"]:checked + .radio-custom {
            border-color: #2ecc71;
            background: #2ecc71;
        }

        .radio-option input[type="radio"]:checked + .radio-custom::after {
            content: '✓';
            color: white;
            font-size: 12px;
        }

        .radio-content {
            flex: 1;
        }

        .radio-content strong {
            display: block;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .radio-content span {
            color: #666;
            font-size: 0.9rem;
        }

        #seller_fields {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 15px 0;
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</body>
</html>