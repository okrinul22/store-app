<?php
session_start();
require_once 'config/database.php';

// Check if user is already logged in
if (is_logged_in()) {
    redirect('../public/home.php');
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirmPassword'] ?? '';
    $user_type = sanitize_input($_POST['user_type'] ?? 'customer');
    $store_name = sanitize_input($_POST['store_name'] ?? '');
    $business_license = sanitize_input($_POST['business_license'] ?? '');
    $terms = isset($_POST['terms']);
    $newsletter = isset($_POST['newsletter']);

    $errors = [];

    // Validate input
    if (empty($first_name)) {
        $errors['first_name'] = 'First name is required';
    } elseif (strlen($first_name) < 2) {
        $errors['first_name'] = 'First name must be at least 2 characters';
    }

    if (empty($last_name)) {
        $errors['last_name'] = 'Last name is required';
    } elseif (strlen($last_name) < 2) {
        $errors['last_name'] = 'Last name must be at least 2 characters';
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    if (empty($phone)) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!preg_match('/^[\d\s\-\+\(\)]+$/', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 10) {
        $errors['phone'] = 'Please enter a valid phone number';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters';
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors['password'] = 'Password must contain at least one uppercase letter';
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Password must contain at least one number';
    }

    if ($password !== $confirm_password) {
        $errors['confirmPassword'] = 'Passwords do not match';
    }

    // Additional validation for sellers
    if ($user_type === 'seller') {
        if (empty($store_name)) {
            $errors['store_name'] = 'Store name is required for sellers';
        } elseif (strlen($store_name) < 3) {
            $errors['store_name'] = 'Store name must be at least 3 characters';
        }

        if (empty($business_license)) {
            $errors['business_license'] = 'Business license number is required for sellers';
        }
    }

    if (!$terms) {
        $errors['terms'] = 'You must agree to the Terms of Service and Privacy Policy';
    }

    // If no errors, proceed with registration
    if (empty($errors)) {
        try {
            // Check if email already exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'Email address is already registered';
            } else {
                // Insert new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = ($user_type === 'seller') ? 'seller' : 'customer';

                $stmt = $db->prepare("INSERT INTO users (first_name, last_name, email, phone, password, role, store_name, business_license, newsletter, email_verified, phone_verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $result = $stmt->execute([
                    $first_name,
                    $last_name,
                    $email,
                    $phone,
                    $hashed_password,
                    $role,
                    $store_name,
                    $business_license,
                    $newsletter ? 1 : 0,
                    1,  // email_verified = true
                    1   // phone_verified = true
                ]);

                if ($result) {
                    $_SESSION['success'] = 'Pendaftaran berhasil! Silakan login untuk melanjutkan.';
                    // Debug: Log successful registration with more details
                    error_log("Registration SUCCESS - Email: " . $email .
                               ", Name: " . $first_name . " " . $last_name .
                               ", Role: " . $role .
                               ", User ID: " . $db->lastInsertId());
                    redirect('../login.php');
                } else {
                    $errors['database'] = 'Pendaftaran gagal. Silakan coba lagi.';
                    // Debug: Log database error
                    error_log("Registration failed for email: " . $email . " - Error: " . print_r($stmt->errorInfo(), true));
                }
            }
        } catch(PDOException $e) {
            $errors['database'] = 'Pendaftaran gagal. Terjadi kesalahan sistem.';
            // Debug: Log exception with more details
            error_log("Registration PDO EXCEPTION for email: " . $email .
                       " - Message: " . $e->getMessage() .
                       " - File: " . $e->getFile() .
                       " - Line: " . $e->getLine());
        }

        // If there are errors after processing, redirect back to register.html
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            redirect('../register.php');
        }
    } else {
        // If there are validation errors, redirect back to register.html with error message
        $_SESSION['errors'] = $errors;
        $_SESSION['old_input'] = $_POST;
        redirect('../register.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - KrinGo</title>
    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Enhanced background with image templates */
        .auth-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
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
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.9) 0%, rgba(41, 128, 185, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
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

        /* Floating product icons */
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
            top: 15%;
            left: 15%;
            animation-delay: 0s;
        }

        .floating-icon:nth-child(2) {
            top: 65%;
            left: 25%;
            animation-delay: 3s;
        }

        .floating-icon:nth-child(3) {
            top: 25%;
            left: 75%;
            animation-delay: 6s;
        }

        .floating-icon:nth-child(4) {
            top: 75%;
            left: 65%;
            animation-delay: 9s;
        }

        .floating-icon:nth-child(5) {
            top: 45%;
            left: 50%;
            animation-delay: 12s;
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

        /* Benefits showcase */
        .benefits-showcase {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            padding: 0 20px;
            z-index: 3;
        }

        .benefits-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .benefit-item {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 15px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .benefit-item:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(5px);
        }

        .benefit-item span:first-child {
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .benefit-item div {
            text-align: left;
            color: white;
        }

        .benefit-item strong {
            display: block;
            font-size: 1rem;
            margin-bottom: 2px;
        }

        .benefit-item p {
            font-size: 0.8rem;
            opacity: 0.9;
            margin: 0;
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

        /* Enhanced form container */
        .auth-form-container {
            background: linear-gradient(135deg,
                rgba(255, 255, 255, 0.98) 0%,
                rgba(248, 249, 250, 0.98) 100%);
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }

        .auth-form-container::-webkit-scrollbar {
            width: 6px;
        }

        .auth-form-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .auth-form-container::-webkit-scrollbar-thumb {
            background: #2ecc71;
            border-radius: 10px;
        }

        .auth-form-container::-webkit-scrollbar-thumb:hover {
            background: #27ae60;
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

        /* Account Type Selection */
        .account-type-selection {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .radio-option:hover {
            border-color: #2ecc71;
            background: #f8fff9;
        }

        .radio-option input[type="radio"] {
            display: none;
        }

        .radio-option input[type="radio"]:checked + .radio-custom {
            background: #2ecc71;
            border-color: #2ecc71;
        }

        .radio-option input[type="radio"]:checked + .radio-custom::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }

        .radio-custom {
            width: 20px;
            height: 20px;
            border: 2px solid #ddd;
            border-radius: 50%;
            margin-right: 15px;
            position: relative;
            transition: all 0.3s ease;
        }

        .radio-content {
            flex: 1;
        }

        .radio-content strong {
            display: block;
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .radio-content span {
            color: #666;
            font-size: 0.9rem;
        }

        /* Seller Fields */
        #seller_fields {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #2ecc71;
        }

        #seller_fields .form-group {
            margin-bottom: 20px;
        }

        #seller_fields .form-group:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .account-type-selection {
                gap: 10px;
            }

            .radio-option {
                padding: 12px;
            }

            .radio-content strong {
                font-size: 1rem;
            }

            .radio-content span {
                font-size: 0.8rem;
            }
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
                <a href="login.php" class="login-btn">Login</a>
                <a href="register.php" class="register-btn active">Register</a>
                <div class="cart-icon">
                    <span>🛒 Cart (0)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Register Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-image">
                    <div class="floating-icons">
                        <div class="floating-icon">🍎</div>
                        <div class="floating-icon">🥤</div>
                        <div class="floating-icon">🍕</div>
                        <div class="floating-icon">🍓</div>
                        <div class="floating-icon">🥗</div>
                    </div>
                    <div class="auth-image-content">
                        <h2>Join Fresh Market! 🌟</h2>
                        <p>Create an account to enjoy fresh produce, quality food, and refreshing drinks delivered to your door.</p>
                    </div>
                    <div class="benefits-showcase">
                        <div class="benefits-list">
                            <div class="benefit-item">
                                <span>🎁</span>
                                <div>
                                    <strong>Welcome Bonus</strong>
                                    <p>Get 10% off your first order</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <span>🚚</span>
                                <div>
                                    <strong>Free Delivery</strong>
                                    <p>On orders over $50</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <span>⭐</span>
                                <div>
                                    <strong>Member Rewards</strong>
                                    <p>Earn points on every purchase</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <span>🎯</span>
                                <div>
                                    <strong>Personalized Offers</strong>
                                    <p>Deals tailored for you</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="auth-form-container">
                    <?php if (isset($errors['database'])): ?>
                        <div class="error-message">
                            <?php echo htmlspecialchars($errors['database']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="auth-form-header">
                        <h2>Create Your Account</h2>
                        <p>Join us and start enjoying fresh produce today!</p>
                    </div>

                    <form id="registerForm" class="auth-form" method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name"
                                       placeholder="Enter your first name"
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>"
                                       required>
                                <?php if (isset($errors['first_name'])): ?>
                                    <span class="form-error"><?php echo htmlspecialchars($errors['first_name']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name"
                                       placeholder="Enter your last name"
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>"
                                       required>
                                <?php if (isset($errors['last_name'])): ?>
                                    <span class="form-error"><?php echo htmlspecialchars($errors['last_name']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Account Type Selection -->
                        <div class="form-group">
                            <label>Account Type</label>
                            <div class="account-type-selection">
                                <label class="radio-option">
                                    <input type="radio" name="user_type" value="customer" id="customer_type" checked onchange="toggleSellerFields()">
                                    <span class="radio-custom"></span>
                                    <div class="radio-content">
                                        <strong>Customer</strong>
                                        <span>Buy fresh produce and products</span>
                                    </div>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="user_type" value="seller" id="seller_type" onchange="toggleSellerFields()">
                                    <span class="radio-custom"></span>
                                    <div class="radio-content">
                                        <strong>Seller</strong>
                                        <span>Sell your products on KrinGo</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Seller Fields (Hidden by default) -->
                        <div id="seller_fields" style="display: none;">
                            <div class="form-group">
                                <label for="store_name">Store Name</label>
                                <input type="text" id="store_name" name="store_name"
                                       placeholder="Enter your store name"
                                       value="<?php echo htmlspecialchars($_POST['store_name'] ?? ''); ?>">
                                <?php if (isset($errors['store_name'])): ?>
                                    <span class="form-error"><?php echo htmlspecialchars($errors['store_name']); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="business_license">Business License Number</label>
                                <input type="text" id="business_license" name="business_license"
                                       placeholder="Enter your business license number"
                                       value="<?php echo htmlspecialchars($_POST['business_license'] ?? ''); ?>">
                                <?php if (isset($errors['business_license'])): ?>
                                    <span class="form-error"><?php echo htmlspecialchars($errors['business_license']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email"
                                   placeholder="Enter your email address"
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                   required>
                            <?php if (isset($errors['email'])): ?>
                                <span class="form-error"><?php echo htmlspecialchars($errors['email']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                   placeholder="Enter your phone number"
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                   required>
                            <?php if (isset($errors['phone'])): ?>
                                <span class="form-error"><?php echo htmlspecialchars($errors['phone']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="password-input">
                                <input type="password" id="password" name="password"
                                       placeholder="Create a password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                    👁️
                                </button>
                            </div>
                            <?php if (isset($errors['password'])): ?>
                                <span class="form-error"><?php echo htmlspecialchars($errors['password']); ?></span>
                            <?php endif; ?>
                            <div class="password-requirements">
                                <p>Password must contain:</p>
                                <ul>
                                    <li id="length-check" class="requirement">✓ At least 6 characters</li>
                                    <li id="uppercase-check" class="requirement">✓ One uppercase letter</li>
                                    <li id="number-check" class="requirement">✓ One number</li>
                                </ul>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <div class="password-input">
                                <input type="password" id="confirmPassword" name="confirmPassword"
                                       placeholder="Confirm your password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">
                                    👁️
                                </button>
                            </div>
                            <?php if (isset($errors['confirmPassword'])): ?>
                                <span class="form-error"><?php echo htmlspecialchars($errors['confirmPassword']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms" id="terms"
                                       <?php echo isset($_POST['terms']) ? 'checked' : ''; ?> required>
                                <span class="checkmark"></span>
                                I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                            </label>
                            <?php if (isset($errors['terms'])): ?>
                                <span class="form-error"><?php echo htmlspecialchars($errors['terms']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter" id="newsletter"
                                       <?php echo isset($_POST['newsletter']) ? 'checked' : ''; ?>>
                                <span class="checkmark"></span>
                                Send me exclusive offers and updates
                            </label>
                        </div>

                        <button type="submit" class="auth-button primary">Create Account</button>
                    </form>

                    <div class="auth-divider">
                        <span>OR</span>
                    </div>

                    <div class="social-login">
                        <button class="social-btn google" onclick="socialLogin('google')">
                            <span>🌐</span>
                            Sign up with Google
                        </button>
                        <button class="social-btn facebook" onclick="socialLogin('facebook')">
                            <span>📘</span>
                            Sign up with Facebook
                        </button>
                    </div>

                    <div class="auth-footer">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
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
                    <p>Your trusted source for fresh fruits, quality food, and refreshing drinks.</p>
                    <div class="social-links">
                        <a href="https://github.com/okrinul22" target="_blank">💻 GitHub</a>
                        <a href="http://instagram.com/okrinulhamdi/" target="_blank">📷 Instagram</a>
                        <a href="http://web.facebook.com/okrinul.hamdi.5/" target="_blank">📘 Facebook</a>
                        <a href="http://linkedin.com/in/okrinul-hamdi-63287521a/" target="_blank">💼 LinkedIn</a>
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

    <script src="../public/js/script.js"></script>
    <script src="../public/js/auth.js"></script>
    <script>
        // Toggle seller fields based on account type
        function toggleSellerFields() {
            const sellerFields = document.getElementById('seller_fields');
            const sellerType = document.getElementById('seller_type');

            if (sellerType.checked) {
                sellerFields.style.display = 'block';
                // Make seller fields required
                document.getElementById('store_name').setAttribute('required', '');
                document.getElementById('business_license').setAttribute('required', '');
            } else {
                sellerFields.style.display = 'none';
                // Remove required attribute from seller fields
                document.getElementById('store_name').removeAttribute('required');
                document.getElementById('business_license').removeAttribute('required');
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Check if seller was previously selected (in case of form validation errors)
            const sellerType = document.getElementById('seller_type');
            if (sellerType && sellerType.checked) {
                toggleSellerFields();
            }
        });

        // Social login handler
        function socialLogin(provider) {
            console.log('Initiating social login with:', provider);

            const button = event.target.closest('.social-btn');
            const originalText = button.innerHTML;
            button.innerHTML = `Connecting to ${provider.charAt(0).toUpperCase() + provider.slice(1)}...`;
            button.disabled = true;

            setTimeout(() => {
                alert(`${provider.charAt(0).toUpperCase() + provider.slice(1)} login would be implemented here with OAuth`);
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        }

        // Enhanced form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const firstName = document.getElementById('first_name').value;
            const lastName = document.getElementById('last_name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;

            // Clear previous errors
            document.querySelectorAll('.form-error').forEach(error => error.style.display = 'none');

            let isValid = true;

            // First name validation
            if (!firstName) {
                showFieldError('first_name', 'First name is required');
                isValid = false;
            } else if (firstName.length < 2) {
                showFieldError('first_name', 'First name must be at least 2 characters');
                isValid = false;
            }

            // Last name validation
            if (!lastName) {
                showFieldError('last_name', 'Last name is required');
                isValid = false;
            } else if (lastName.length < 2) {
                showFieldError('last_name', 'Last name must be at least 2 characters');
                isValid = false;
            }

            // Email validation
            if (!email) {
                showFieldError('email', 'Email is required');
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFieldError('email', 'Please enter a valid email address');
                isValid = false;
            }

            // Phone validation
            if (!phone) {
                showFieldError('phone', 'Phone number is required');
                isValid = false;
            } else if (!/^[\d\s\-\+\(\)]+$/.test(phone) || phone.replace(/\D/g, '').length < 10) {
                showFieldError('phone', 'Please enter a valid phone number');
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

            // Confirm password validation
            if (password !== confirmPassword) {
                showFieldError('confirmPassword', 'Passwords do not match');
                isValid = false;
            }

            // Terms validation
            if (!terms) {
                alert('You must agree to the Terms of Service and Privacy Policy');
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

        // Real-time password validation
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const requirements = {
                length: password.length >= 6,
                uppercase: /[A-Z]/.test(password),
                number: /[0-9]/.test(password)
            };

            document.getElementById('length-check').classList.toggle('valid', requirements.length);
            document.getElementById('uppercase-check').classList.toggle('valid', requirements.uppercase);
            document.getElementById('number-check').classList.toggle('valid', requirements.number);
        });
    </script>
</body>
</html>