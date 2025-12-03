<?php
require_once 'config/database.php';

// Check if user is already logged in
if (is_logged_in()) {
    redirect('../public/home.php');
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    $errors = [];

    // Validate input
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }

    // If no errors, attempt login
    if (empty($errors)) {
        try {
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_data'] = [
                    'id' => $user['id'],
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'avatar' => $user['avatar']
                ];

                // Update last login
                $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);

                // Set remember me cookie if requested
                if ($remember) {
                    $token = generate_token();
                    setcookie('remember_token', $token, time() + (86400 * 30), '/'); // 30 days

                    $stmt = $db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                    $stmt->execute([$token, $user['id']]);
                }

                $_SESSION['success'] = 'Login successful! Welcome back.';
                redirect('../public/home.php');
            } else {
                $errors['login'] = 'Invalid email or password';
            }
        } catch(PDOException $e) {
            $errors['database'] = 'Login failed. Please try again.';
        }

        // If there are errors after processing, redirect back to login.html
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            redirect('../login.php');
        }
    } else {
        // If there are validation errors, redirect back to login.html with error message
        $_SESSION['errors'] = $errors;
        $_SESSION['old_input'] = $_POST;
        redirect('../login.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KrinGo</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Enhanced background with image templates */
        .auth-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }

        .auth-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg,
                rgba(46, 204, 113, 0.1) 0%,
                rgba(52, 152, 219, 0.1) 50%,
                rgba(155, 89, 182, 0.1) 100%);
            z-index: 1;
        }

        .auth-container {
            position: relative;
            z-index: 2;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .auth-image {
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.9) 0%, rgba(39, 174, 96, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .auth-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg,
                rgba(255, 255, 255, 0.1) 0%,
                rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
        }

        .auth-image-content {
            position: relative;
            z-index: 3;
        }

        /* Floating fruit icons */
        .floating-icons {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 2;
        }

        .floating-icon {
            position: absolute;
            font-size: 2rem;
            opacity: 0.6;
            animation: float-icon 15s infinite ease-in-out;
        }

        .floating-icon:nth-child(1) {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-icon:nth-child(2) {
            top: 70%;
            left: 20%;
            animation-delay: 2s;
        }

        .floating-icon:nth-child(3) {
            top: 20%;
            left: 80%;
            animation-delay: 4s;
        }

        .floating-icon:nth-child(4) {
            top: 80%;
            left: 70%;
            animation-delay: 6s;
        }

        @keyframes float-icon {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.6;
            }
            25% {
                transform: translateY(-20px) rotate(10deg);
                opacity: 0.8;
            }
            50% {
                transform: translateY(-10px) rotate(-5deg);
                opacity: 0.6;
            }
            75% {
                transform: translateY(-15px) rotate(5deg);
                opacity: 0.8;
            }
        }

        /* Product showcase in background */
        .product-showcase {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 20px;
            z-index: 3;
        }

        .showcase-item {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 10px 15px;
            border-radius: 20px;
            color: white;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .showcase-item:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-5px);
        }

        /* Enhanced form container */
        .auth-form-container {
            background: linear-gradient(135deg,
                rgba(255, 255, 255, 0.98) 0%,
                rgba(248, 249, 250, 0.98) 100%);
            position: relative;
        }

        .auth-form-container::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg,
                rgba(46, 204, 113, 0.1) 0%,
                rgba(52, 152, 219, 0.1) 100%);
            border-radius: 50%;
            z-index: -1;
        }

        .auth-form-container::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 150px;
            height: 150px;
            background: linear-gradient(45deg,
                rgba(155, 89, 182, 0.1) 0%,
                rgba(231, 76, 60, 0.1) 100%);
            border-radius: 50%;
            z-index: -1;
        }

        /* Error styling */
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            font-size: 0.9rem;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            font-size: 0.9rem;
        }

        /* Social login enhancement */
        .social-btn {
            position: relative;
            overflow: hidden;
        }

        .social-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .social-btn:hover::before {
            left: 100%;
        }
    </style>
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
                    <li><a href="home.php">Home</a></li>
                    <li><a href="index.php">Shop</a></li>
                    <li><a href="#deals">Deals</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="login.php" class="login-btn active">Login</a>
                <a href="register.php" class="register-btn">Register</a>
                <div class="cart-icon">
                    <span>🛒 Cart (0)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Login Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-image">
                    <div class="floating-icons">
                        <div class="floating-icon">🍎</div>
                        <div class="floating-icon">🥤</div>
                        <div class="floating-icon">🍕</div>
                        <div class="floating-icon">🍓</div>
                    </div>
                    <div class="auth-image-content">
                        <h2>Welcome Back! 🌟</h2>
                        <p>Login to access your fresh produce, quality food, and refreshing drinks.</p>
                        <div class="feature-list">
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Track your orders</span>
                            </div>
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Save favorite items</span>
                            </div>
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Exclusive member deals</span>
                            </div>
                            <div class="feature-item">
                                <span>✓</span>
                                <span>Faster checkout</span>
                            </div>
                        </div>
                    </div>
                    <div class="product-showcase">
                        <div class="showcase-item">
                            <span>🍎</span>
                            <span>Fresh Fruits</span>
                        </div>
                        <div class="showcase-item">
                            <span>🍕</span>
                            <span>Quality Food</span>
                        </div>
                        <div class="showcase-item">
                            <span>🥤</span>
                            <span>Refreshing Drinks</span>
                        </div>
                    </div>
                </div>

                <div class="auth-form-container">
                    <?php if (isset($errors['database'])): ?>
                        <div class="error-message">
                            <?php echo htmlspecialchars($errors['database']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($errors['login'])): ?>
                        <div class="error-message">
                            <?php echo htmlspecialchars($errors['login']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="success-message">
                            <?php
                            echo htmlspecialchars($_SESSION['success']);
                            unset($_SESSION['success']);
                            ?>
                        </div>
                    <?php endif; ?>

                    <div class="auth-form-header">
                        <h2>Login to Your Account</h2>
                        <p>Enter your credentials to access your account</p>
                    </div>

                    <form id="loginForm" class="auth-form" method="POST" action="">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email"
                                   placeholder="Enter your email"
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                   required>
                            <?php if (isset($errors['email'])): ?>
                                <span class="form-error"><?php echo htmlspecialchars($errors['email']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="password-input">
                                <input type="password" id="password" name="password"
                                       placeholder="Enter your password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                    👁️
                                </button>
                            </div>
                            <?php if (isset($errors['password'])): ?>
                                <span class="form-error"><?php echo htmlspecialchars($errors['password']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember" id="remember"
                                       <?php echo isset($_POST['remember']) ? 'checked' : ''; ?>>
                                <span class="checkmark"></span>
                                Remember me
                            </label>
                            <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
                        </div>

                        <button type="submit" class="auth-button primary">Login</button>
                    </form>

                    <div class="auth-divider">
                        <span>OR</span>
                    </div>

                    <div class="social-login">
                        <button class="social-btn google" onclick="socialLogin('google')">
                            <span>🌐</span>
                            Login with Google
                        </button>
                        <button class="social-btn facebook" onclick="socialLogin('facebook')">
                            <span>📘</span>
                            Login with Facebook
                        </button>
                    </div>

                    <div class="auth-footer">
                        <p>Don't have an account? <a href="register.php">Register here</a></p>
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
                    <h3>Fresh Market</h3>
                    <p>Your trusted source for fresh fruits, quality food, and refreshing drinks.</p>
                    <div class="social-links">
                        <a href="#">📘 Facebook</a>
                        <a href="#">📷 Instagram</a>
                        <a href="#">🐦 Twitter</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="home.php">Home</a></li>
                        <li><a href="index.php">Shop</a></li>
                        <li><a href="#deals">Deals</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Customer Service</h3>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Shipping Info</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p>📍 Online Store Available</p>
                    <p>📞 +6282385218649</p>
                    <p>📧 okri.nul22@gmail.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 KrinGo. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
    <script src="auth.js"></script>
    <script>
        // Social login handler
        function socialLogin(provider) {
            // In a real application, this would redirect to OAuth provider
            console.log('Initiating social login with:', provider);

            // Show loading state
            const button = event.target.closest('.social-btn');
            const originalText = button.innerHTML;
            button.innerHTML = `Connecting to ${provider.charAt(0).toUpperCase() + provider.slice(1)}...`;
            button.disabled = true;

            // Simulate OAuth process
            setTimeout(() => {
                alert(`${provider.charAt(0).toUpperCase() + provider.slice(1)} login would be implemented here with OAuth`);
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        }

        // Enhanced form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Clear previous errors
            document.querySelectorAll('.form-error').forEach(error => error.style.display = 'none');

            let isValid = true;

            // Email validation
            if (!email) {
                showFieldError('email', 'Email is required');
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFieldError('email', 'Please enter a valid email address');
                isValid = false;
            }

            // Password validation
            if (!password) {
                showFieldError('password', 'Password is required');
                isValid = false;
            } else if (password.length < 6) {
                showFieldError('password', 'Password must be at least 6 characters');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        function showFieldError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const formGroup = field.closest('.form-group');
            const errorElement = formGroup.querySelector('.form-error');

            formGroup.classList.add('error');
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
    </script>
</body>
</html>