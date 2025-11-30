<?php
session_start();
require_once 'app/config/database.php';

$is_logged_in = is_logged_in();
$user = get_user_data();
$cart_summary = getCartSummary($db);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - KrinGo</title>
    <link rel="stylesheet" href="public/css/styles.css">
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
                    <li><a href="#deals">Promo</a></li>
                    <li><a href="tentang.php" class="active">Tentang</a></li>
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

    <!-- About Section -->
    <section class="about-section" style="padding: 80px 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="container">
            <div class="about-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div class="about-text">
                    <h2 style="color: #2c3e50; font-size: 2.5rem; margin-bottom: 30px; line-height: 1.2;">Tentang KrinGo</h2>
                    <p style="color: #555; font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;">
                        KrinGo adalah platform e-commerce modern yang menghubungkan pembeli dengan penjual produk segar, makanan berkualitas, dan minuman menyegarkan. Kami berkomitmen untuk menyediakan pengalaman berbelanja yang mudah, aman, dan menyenangkan.
                    </p>
                    <p style="color: #555; font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;">
                        Didirikan dengan tujuan mendukung UMKM lokal dan memberikan akses konsumen ke produk-produk berkualitas, KrinGo telah menjadi pilihan utama bagi ribuan pelanggan dan penjual di seluruh Indonesia.
                    </p>
                    <div class="key-features" style="margin-top: 40px;">
                        <h3 style="color: #2c3e50; margin-bottom: 20px;">Mengapa Memilih KrinGo?</h3>
                        <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                            <div class="feature-item" style="background: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                <div style="font-size: 2.5rem; margin-bottom: 15px;">🛡️</div>
                                <h4 style="color: #2c3e50; margin-bottom: 10px;">Keamanan Terjamin</h4>
                                <p style="color: #666; font-size: 0.95rem;">Transaksi aman dengan sistem pembayaran terpercaya</p>
                            </div>
                            <div class="feature-item" style="background: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                <div style="font-size: 2.5rem; margin-bottom: 15px;">🚚</div>
                                <h4 style="color: #2c3e50; margin-bottom: 10px;">Pengiriman Cepat</h4>
                                <p style="color: #666; font-size: 0.95rem;">Pengiriman tepat waktu dan hemat biaya</p>
                            </div>
                            <div class="feature-item" style="background: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                <div style="font-size: 2.5rem; margin-bottom: 15px;">🌟</div>
                                <h4 style="color: #2c3e50; margin-bottom: 10px;">Kualitas Terbaik</h4>
                                <p style="color: #666; font-size: 0.95rem;">Produk segar dan berkualitas tinggi</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-image" style="position: relative;">
                    <div style="background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); border-radius: 20px; padding: 60px 40px; text-align: center; color: white; box-shadow: 0 20px 40px rgba(46, 204, 113, 0.3);">
                        <div style="font-size: 4rem; margin-bottom: 30px;">🛒</div>
                        <h3 style="font-size: 1.8rem; margin-bottom: 20px;">Bergabung dengan KrinGo</h3>
                        <p style="margin-bottom: 30px; opacity: 0.9;">Jadilah bagian dari komunitas belanja online terpercaya Indonesia</p>
                        <div style="display: flex; gap: 15px; justify-content: center;">
                            <a href="register.html" class="cta-button" style="display: inline-block; padding: 15px 30px; background: white; color: #2ecc71; text-decoration: none; border-radius: 8px; font-weight: 600; transition: transform 0.3s ease;">
                                Daftar Sekarang
                            </a>
                            <a href="shop.php" class="cta-button secondary" style="display: inline-block; padding: 15px 30px; background: transparent; color: white; text-decoration: none; border: 2px solid white; border-radius: 8px; font-weight: 600; transition: background 0.3s ease;">
                                Mulai Belanja
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section" style="padding: 80px 0; background: white;">
        <div class="container">
            <div class="mission-content" style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h2 style="color: #2c3e50; font-size: 2.2rem; margin-bottom: 40px;">Visi & Misi Kami</h2>

                <div class="mission-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 50px;">
                    <div class="vision-box" style="background: #f8f9fa; padding: 40px; border-radius: 15px; border-left: 5px solid #2ecc71;">
                        <h3 style="color: #2c3e50; font-size: 1.5rem; margin-bottom: 20px;">🎯 Visi</h3>
                        <p style="color: #555; line-height: 1.8; font-size: 1.05rem;">
                            Menjadi platform e-commerce terdepan di Indonesia yang menghubungkan konsumen dengan produk-produk berkualitas tinggi dari UMKM lokal, mendukung pertumbuhan ekonomi digital.
                        </p>
                    </div>

                    <div class="mission-box" style="background: #f8f9fa; padding: 40px; border-radius: 15px; border-left: 5px solid #3498db;">
                        <h3 style="color: #2c3e50; font-size: 1.5rem; margin-bottom: 20px;">🚀 Misi</h3>
                        <ul style="color: #555; line-height: 1.8; font-size: 1.05rem; text-align: left; padding-left: 20px;">
                            <li style="margin-bottom: 10px;">Menyediakan platform yang mudah digunakan untuk pembeli dan penjual</li>
                            <li style="margin-bottom: 10px;">Mendukung UMKM lokal untuk berkembang di era digital</li>
                            <li style="margin-bottom: 10px;">Menjamin kualitas produk dan kepuasan pelanggan</li>
                            <li style="margin-bottom: 10px;">Memberikan pengalaman berbelanja yang aman dan nyaman</li>
                        </ul>
                    </div>
                </div>

                <div class="stats-section" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 60px;">
                    <div class="stat-item" style="text-align: center;">
                        <div style="font-size: 3rem; font-weight: bold; color: #2ecc71; margin-bottom: 10px;">10K+</div>
                        <p style="color: #666; font-size: 1.1rem;">Pelanggan Puas</p>
                    </div>
                    <div class="stat-item" style="text-align: center;">
                        <div style="font-size: 3rem; font-weight: bold; color: #3498db; margin-bottom: 10px;">500+</div>
                        <p style="color: #666; font-size: 1.1rem;">Penjual Terpercaya</p>
                    </div>
                    <div class="stat-item" style="text-align: center;">
                        <div style="font-size: 3rem; font-weight: bold; color: #e74c3c; margin-bottom: 10px;">50K+</div>
                        <p style="color: #666; font-size: 1.1rem;">Produk Tersedia</p>
                    </div>
                    <div class="stat-item" style="text-align: center;">
                        <div style="font-size: 3rem; font-weight: bold; color: #f39c12; margin-bottom: 10px;">4.8★</div>
                        <p style="color: #666; font-size: 1.1rem;">Rating Pelanggan</p>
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
                </div>
                <div class="footer-section">
                    <h3>Link Cepat</h3>
                    <ul>
                        <li><a href="public/home.php">Beranda</a></li>
                        <li><a href="shop.php">Belanja</a></li>
                        <li><a href="#deals">Promo</a></li>
                        <li><a href="tentang.php">Tentang</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kategori</h3>
                    <ul>
                        <li><a href="shop.php?category=Buah Segar">Buah Segar</a></li>
                        <li><a href="shop.php?category=Makanan">Makanan</a></li>
                        <li><a href="shop.php?category=Minuman">Minuman</a></li>
                        <li><a href="#deals">Promo Spesial</a></li>
                    </ul>
                </div>
                <div class="footer-section" id="contact">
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
    <style>
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .cta-button.secondary:hover {
            background: white;
            color: #2ecc71;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }

        @media (max-width: 768px) {
            .about-content {
                grid-template-columns: 1fr !important;
                gap: 40px !important;
            }

            .mission-grid {
                grid-template-columns: 1fr !important;
                gap: 30px !important;
            }

            .features-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }

            .stats-section {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 20px !important;
            }

            .about-image div {
                padding: 40px 20px !important;
            }

            .about-image div div {
                flex-direction: column !important;
                gap: 15px !important;
            }
        }
    </style>
</body>
</html>