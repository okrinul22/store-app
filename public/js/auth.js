// Authentication JavaScript

// Form validation and submission
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirmPassword');

    // Toggle password visibility
    window.togglePassword = function(fieldId) {
        const field = document.getElementById(fieldId);
        const toggleBtn = field.nextElementSibling;

        if (field.type === 'password') {
            field.type = 'text';
            toggleBtn.textContent = '👁️‍🗨️';
        } else {
            field.type = 'password';
            toggleBtn.textContent = '👁️';
        }
    };

    // Email validation
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Phone validation
    function validatePhone(phone) {
        const phoneRegex = /^[\d\s\-\+\(\)]+$/;
        return phoneRegex.test(phone) && phone.replace(/\D/g, '').length >= 10;
    }

    // Password validation
    function validatePassword(password) {
        const requirements = {
            length: password.length >= 6,
            uppercase: /[A-Z]/.test(password),
            number: /[0-9]/.test(password)
        };

        // Update requirement indicators
        const lengthCheck = document.getElementById('length-check');
        const uppercaseCheck = document.getElementById('uppercase-check');
        const numberCheck = document.getElementById('number-check');

        if (lengthCheck) {
            lengthCheck.classList.toggle('valid', requirements.length);
        }
        if (uppercaseCheck) {
            uppercaseCheck.classList.toggle('valid', requirements.uppercase);
        }
        if (numberCheck) {
            numberCheck.classList.toggle('valid', requirements.number);
        }

        return requirements.length && requirements.uppercase && requirements.number;
    }

    // Show form error
    function showFieldError(field, message) {
        const formGroup = field.closest('.form-group');
        formGroup.classList.add('error');
        const errorElement = formGroup.querySelector('.form-error');
        if (errorElement) {
            errorElement.textContent = message;
        }
    }

    // Clear form error
    function clearFieldError(field) {
        const formGroup = field.closest('.form-group');
        formGroup.classList.remove('error');
        const errorElement = formGroup.querySelector('.form-error');
        if (errorElement) {
            errorElement.textContent = '';
        }
    }

    // Real-time validation
    if (registerForm) {
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');

        // Email validation on input
        emailInput.addEventListener('input', function() {
            if (this.value && !validateEmail(this.value)) {
                showFieldError(this, 'Please enter a valid email address');
            } else {
                clearFieldError(this);
            }
        });

        // Phone validation on input
        phoneInput.addEventListener('input', function() {
            if (this.value && !validatePhone(this.value)) {
                showFieldError(this, 'Please enter a valid phone number');
            } else {
                clearFieldError(this);
            }
        });

        // Password validation on input
        passwordInput.addEventListener('input', function() {
            validatePassword(this.value);
            if (this.value && !validatePassword(this.value)) {
                showFieldError(this, 'Password does not meet requirements');
            } else {
                clearFieldError(this);
            }

            // Check confirm password if it has value
            if (confirmPasswordInput.value) {
                validateConfirmPassword();
            }
        });

        // Confirm password validation
        function validateConfirmPassword() {
            if (confirmPasswordInput.value !== passwordInput.value) {
                showFieldError(confirmPasswordInput, 'Passwords do not match');
                return false;
            } else {
                clearFieldError(confirmPasswordInput);
                return true;
            }
        }

        confirmPasswordInput.addEventListener('input', validateConfirmPassword);
    }

    // Login form submission
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const rememberMe = document.getElementById('remember').checked;

            let isValid = true;

            // Validate email
            if (!email) {
                showFieldError(document.getElementById('email'), 'Email is required');
                isValid = false;
            } else if (!validateEmail(email)) {
                showFieldError(document.getElementById('email'), 'Please enter a valid email address');
                isValid = false;
            }

            // Validate password
            if (!password) {
                showFieldError(document.getElementById('password'), 'Password is required');
                isValid = false;
            } else if (password.length < 6) {
                showFieldError(document.getElementById('password'), 'Password must be at least 6 characters');
                isValid = false;
            }

            if (isValid) {
                // Show loading state
                const submitBtn = this.querySelector('.auth-button');
                const originalText = submitBtn.textContent;

                submitBtn.textContent = 'Logging in...';
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');

                // Simulate API call
                setTimeout(() => {
                    // Store user data (in real app, this would be from server)
                    const userData = {
                        email: email,
                        loginTime: new Date().toISOString(),
                        rememberMe: rememberMe
                    };

                    if (rememberMe) {
                        localStorage.setItem('userData', JSON.stringify(userData));
                    } else {
                        sessionStorage.setItem('userData', JSON.stringify(userData));
                    }

                    // Show success message
                    showMessage('Login successful! Redirecting...', 'success');

                    // Redirect to home page
                    setTimeout(() => {
                        window.location.href = 'home.html';
                    }, 1500);
                }, 2000);
            }
        });

        // Clear errors on input
        loginForm.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    }

    // Register form submission
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;
            const newsletter = document.getElementById('newsletter').checked;

            let isValid = true;

            // Validate first name
            if (!firstName) {
                showFieldError(document.getElementById('firstName'), 'First name is required');
                isValid = false;
            }

            // Validate last name
            if (!lastName) {
                showFieldError(document.getElementById('lastName'), 'Last name is required');
                isValid = false;
            }

            // Validate email
            if (!email) {
                showFieldError(document.getElementById('email'), 'Email is required');
                isValid = false;
            } else if (!validateEmail(email)) {
                showFieldError(document.getElementById('email'), 'Please enter a valid email address');
                isValid = false;
            }

            // Validate phone
            if (!phone) {
                showFieldError(document.getElementById('phone'), 'Phone number is required');
                isValid = false;
            } else if (!validatePhone(phone)) {
                showFieldError(document.getElementById('phone'), 'Please enter a valid phone number');
                isValid = false;
            }

            // Validate password
            if (!password) {
                showFieldError(document.getElementById('password'), 'Password is required');
                isValid = false;
            } else if (!validatePassword(password)) {
                showFieldError(document.getElementById('password'), 'Password does not meet requirements');
                isValid = false;
            }

            // Validate confirm password
            if (password !== confirmPassword) {
                showFieldError(document.getElementById('confirmPassword'), 'Passwords do not match');
                isValid = false;
            }

            // Validate terms
            if (!terms) {
                showMessage('You must agree to the Terms of Service and Privacy Policy', 'error');
                isValid = false;
            }

            if (isValid) {
                // Show loading state
                const submitBtn = this.querySelector('.auth-button');
                const originalText = submitBtn.textContent;

                submitBtn.textContent = 'Creating Account...';
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');

                // Simulate API call
                setTimeout(() => {
                    // Store user data (in real app, this would be from server)
                    const userData = {
                        firstName: firstName,
                        lastName: lastName,
                        email: email,
                        phone: phone,
                        registrationTime: new Date().toISOString(),
                        newsletter: newsletter
                    };

                    localStorage.setItem('userData', JSON.stringify(userData));

                    // Show success message
                    showMessage('Account created successfully! Redirecting...', 'success');

                    // Redirect to login page
                    setTimeout(() => {
                        window.location.href = 'login.html';
                    }, 1500);
                }, 2000);
            }
        });

        // Clear errors on input
        registerForm.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    }

    // Show message function
    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        messageDiv.textContent = message;

        const authForm = document.querySelector('.auth-form');
        if (authForm) {
            authForm.insertBefore(messageDiv, authForm.firstChild);

            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
        }
    }

    // Social login handlers
    const socialButtons = document.querySelectorAll('.social-btn');
    socialButtons.forEach(button => {
        button.addEventListener('click', function() {
            const provider = this.classList.contains('google') ? 'Google' : 'Facebook';

            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = `Connecting to ${provider}...`;
            this.disabled = true;

            // Simulate social login
            setTimeout(() => {
                showMessage(`${provider} login successful! Redirecting...`, 'success');

                // Store mock user data
                const userData = {
                    name: 'Social User',
                    provider: provider,
                    loginTime: new Date().toISOString()
                };

                localStorage.setItem('userData', JSON.stringify(userData));

                setTimeout(() => {
                    window.location.href = 'home.html';
                }, 1500);
            }, 1500);
        });
    });

    // Forgot password handler
    const forgotPasswordLink = document.querySelector('.forgot-password');
    if (forgotPasswordLink) {
        forgotPasswordLink.addEventListener('click', function(e) {
            e.preventDefault();

            const email = prompt('Enter your email address for password reset:');
            if (email && validateEmail(email)) {
                showMessage(`Password reset link sent to ${email}`, 'success');
            } else if (email) {
                showMessage('Please enter a valid email address', 'error');
            }
        });
    }

    // Check if user is already logged in
    function checkAuthStatus() {
        const userData = localStorage.getItem('userData') || sessionStorage.getItem('userData');
        if (userData) {
            const user = JSON.parse(userData);
            console.log('User already logged in:', user);

            // Update navigation to show logged in state
            const authButtons = document.querySelector('.auth-buttons');
            if (authButtons) {
                authButtons.innerHTML = `
                    <span class="user-info">Welcome, ${user.firstName || user.email}!</span>
                    <button class="logout-btn" onclick="logout()">Logout</button>
                    <div class="cart-icon">
                        <span>🛒 Cart (${localStorage.getItem('cartCount') || 0})</span>
                    </div>
                `;
            }
        }
    }

    // Logout function
    window.logout = function() {
        localStorage.removeItem('userData');
        sessionStorage.removeItem('userData');
        showMessage('Logged out successfully', 'success');
        setTimeout(() => {
            window.location.href = 'home.html';
        }, 1000);
    };

    // Initialize auth status check
    checkAuthStatus();

    // Form animations
    const formGroups = document.querySelectorAll('.form-group');
    formGroups.forEach((group, index) => {
        group.style.opacity = '0';
        group.style.transform = 'translateY(20px)';
        group.style.transition = `opacity 0.5s ease ${index * 0.1}s, transform 0.5s ease ${index * 0.1}s`;

        setTimeout(() => {
            group.style.opacity = '1';
            group.style.transform = 'translateY(0)';
        }, 500);
    });

    // Smooth scroll for any anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});