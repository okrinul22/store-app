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
    <title>Masuk - KrinGo</title>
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
                <a href="login.html" class="login-btn active">Masuk</a>
                <a href="register.php" class="register-btn">Daftar</a>
                <div class="cart-icon">
                    <span>=� Keranjang (0)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Login Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-image">
                    <div class="auth-image-content">
                        <h2>Selamat Datang Kembali!</h2>
                        <p>Masuk untuk mengakses produk segar, makanan berkualitas, dan minuman menyegarkan.</p>
                        <div class="feature-list">
                            <div class="feature-item">
                                <span></span>
                                <span>Lacak pesanan Anda</span>
                            </div>
                            <div class="feature-item">
                                <span></span>
                                <span>Dapatkan penawaran eksklusif</span>
                            </div>
                            <div class="feature-item">
                                <span></span>
                                <span>Pengiriman lebih cepat</span>
                            </div>
                            <div class="feature-item">
                                <span></span>
                                <span>Simpan alamat pengiriman</span>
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

                    <div class="form-header">
                        <h2>Masuk ke Akun Anda</h2>
                        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                    </div>

                    <form class="login-form" action="app/login.php" method="POST">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-group">
                                <span class="input-icon">=�</span>
                                <input type="email" id="email" name="email" required placeholder="Masukkan email Anda">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-icon">=</span>
                                <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi Anda">
                                <button type="button" class="toggle-password" onclick="togglePassword()">=A</button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember">
                                <span class="checkmark"></span>
                                Ingat saya
                            </label>
                            <a href="#" class="forgot-password">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" class="submit-btn">Masuk</button>

                        <div class="divider">
                            <span>atau masuk dengan</span>
                        </div>

                        <div class="social-login">
                            <button type="button" class="social-btn google">
                                <span>=</span> Google
                            </button>
                            <button type="button" class="social-btn facebook">
                                <span>=�</span> Facebook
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
                        <a href="https://github.com/okrinul22" target="_blank">=� GitHub</a>
                        <a href="http://instagram.com/okrinulhamdi/" target="_blank">=� Instagram</a>
                        <a href="http://web.facebook.com/okrinul.hamdi.5/" target="_blank">=� Facebook</a>
                        <a href="http://linkedin.com/in/okrinul-hamdi-63287521a/" target="_blank">=� LinkedIn</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Link Cepat</h3>
                    <ul>
                        <li><a href="public/home.php">Beranda</a></li>
                        <li><a href="shop.php">Belanja</a></li>
                        <li><a href="public/home.php#deals">Promo</a></li>
                        <li><a href="register.php">Daftar</a></li>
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
                    <p>=� Toko Online Tersedia</p>
                    <p>=� +6282385218649</p>
                    <p>=� okri.nul22@gmail.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 KrinGo. Hak cipta dilindungi. | <a href="#">Kebijakan Privasi</a> | <a href="#">Syarat & Ketentuan</a></p>
            </div>
        </div>
    </footer>

    <script src="public/js/script.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.toggle-password');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = '=H';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = '=A';
            }
        }

        // Form validation
        document.querySelector('.login-form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                showNotification('Silakan isi semua field', 'error');
                return;
            }

            if (!isValidEmail(email)) {
                e.preventDefault();
                showNotification('Email tidak valid', 'error');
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
</body>
</html>