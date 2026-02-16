<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IvoryAisle Wedding Venues</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="loading-screen" id="loadingScreen">
        <div class="loader">
            <div class="loader-circle"></div>
            <div class="loader-text">IA</div>
        </div>
    </div>

    <div class="login-container">
        <div class="login-left">
            <div class="login-header">
                <a href="/" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Home</span>
                </a>
            </div>

            <div class="login-content">
                <div class="login-badge">
                    <i class="fas fa-heart"></i>
                    <span>Welcome Back</span>
                </div>

                <h1 class="login-title">
                    Sign In to
                    <span class="login-title-emphasis">IvoryAisle</span>
                </h1>

                <p class="login-description">
                    Continue your journey to finding the perfect wedding venue
                </p>

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" name="email" class="form-input" 
                                   placeholder="your.email@example.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" class="form-input" 
                                   id="password" placeholder="Enter your password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember" class="form-checkbox">
                            <span class="checkbox-custom"></span>
                            <span class="checkbox-text">Remember me</span>
                        </label>
                        <a href="#" class="forgot-link">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn-login">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="divider">
                        <span class="divider-line"></span>
                        <span class="divider-text">Or continue with</span>
                        <span class="divider-line"></span>
                    </div>

                    <div class="social-login">
                        <button type="button" class="btn-social">
                            <i class="fab fa-google"></i>
                            <span>Google</span>
                        </button>
                        <button type="button" class="btn-social">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </button>
                    </div>

                    <p class="signup-text">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="signup-link">Create Account</a>
                    </p>
                </form>
            </div>

            <div class="login-footer">
                <p>&copy; 2025 IvoryAisle. All rights reserved.</p>
            </div>
        </div>

        <div class="login-right">
            <div class="visual-slider">
                <div class="visual-slide active">
                    <img src="{{ asset('assets/img/login.png') }}" alt="Wedding Venue">
                </div>
                <div class="visual-slide">
                    <img src="{{ asset('assets/img/login2.jpg') }}" alt="Wedding Ceremony">
                </div>
                <div class="visual-slide">
                    <img src="{{ asset('assets/img/login3.jpg') }}" alt="Wedding Reception">
                </div>
            </div>

            <div class="visual-overlay"></div>

            <div class="visual-content">
                <div class="testimonial-card">
                    <div class="testimonial-quote">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <p class="testimonial-text">
                        "IvoryAisle helped us discover the most beautiful venue for our special day. The booking process was seamless and stress-free."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Sarah & Michael</h4>
                            <p>Married in Bali, 2024</p>
                        </div>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>

                <div class="visual-stats">
                    <div class="stat-item">
                        <div class="stat-number">150+</div>
                        <div class="stat-label">Premium Venues</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">1,200+</div>
                        <div class="stat-label">Happy Couples</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Satisfaction Rate</div>
                    </div>
                </div>
            </div>

            <div class="slider-dots">
                <span class="slider-dot active" onclick="changeSlide(0)"></span>
                <span class="slider-dot" onclick="changeSlide(1)"></span>
                <span class="slider-dot" onclick="changeSlide(2)"></span>
            </div>
        </div>
    </div>

    <style>
        /* CSS Variables */
        :root {
            --primary-black: #000000;
            --primary-white: #FFFFFF;
            --soft-gray: #F8F8F8;
            --text-gray: #666666;
            --border-gray: #E5E5E5;
            --dark-bg: #1a1a1a;
            --playfair: 'Playfair Display', serif;
            --montserrat: 'Montserrat', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--montserrat);
            overflow: hidden;
        }

        /* Loading Screen */
        .loading-screen {
            position: fixed;
            inset: 0;
            background: var(--primary-white);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }

        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            position: relative;
            width: 80px;
            height: 80px;
        }

        .loader-circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 3px solid var(--border-gray);
            border-top-color: var(--primary-black);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loader-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: var(--playfair);
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-black);
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Login Container */
        .login-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* Left Section */
        .login-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--primary-white);
            overflow-y: auto;
        }

        .login-header {
            padding: 2rem 3rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.938rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: var(--primary-black);
            transform: translateX(-3px);
        }

        .login-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 3rem;
            max-width: 500px;
            margin: 0 auto;
            width: 100%;
        }

        .login-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.5rem;
            background: var(--soft-gray);
            border: 1px solid var(--border-gray);
            border-radius: 50px;
            color: var(--primary-black);
            font-family: var(--montserrat);
            font-size: 0.813rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            width: fit-content;
        }

        .login-title {
            font-family: var(--playfair);
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 400;
            line-height: 1.2;
            color: var(--primary-black);
            margin-bottom: 1rem;
        }

        .login-title-emphasis {
            display: block;
            font-weight: 600;
        }

        .login-description {
            font-family: var(--montserrat);
            font-size: 1rem;
            font-weight: 300;
            line-height: 1.6;
            color: var(--text-gray);
            margin-bottom: 2.5rem;
        }

        /* Form Styles */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.938rem;
            font-weight: 500;
            color: var(--primary-black);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1.25rem;
            color: var(--text-gray);
            font-size: 1rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem 1rem 3rem;
            border: 2px solid var(--border-gray);
            border-radius: 12px;
            font-family: var(--montserrat);
            font-size: 1rem;
            color: var(--primary-black);
            background: var(--primary-white);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-black);
        }

        .form-input::placeholder {
            color: #AAAAAA;
        }

        .toggle-password {
            position: absolute;
            right: 1.25rem;
            background: none;
            border: none;
            color: var(--text-gray);
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .toggle-password:hover {
            color: var(--primary-black);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: -0.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.938rem;
            color: var(--text-gray);
        }

        .form-checkbox {
            display: none;
        }

        .checkbox-custom {
            width: 20px;
            height: 20px;
            border: 2px solid var(--border-gray);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .form-checkbox:checked + .checkbox-custom {
            background: var(--primary-black);
            border-color: var(--primary-black);
        }

        .form-checkbox:checked + .checkbox-custom::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: var(--primary-white);
            font-size: 0.75rem;
        }

        .forgot-link {
            font-size: 0.938rem;
            color: var(--text-gray);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: var(--primary-black);
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 1rem 2rem;
            background: var(--primary-black);
            color: var(--primary-white);
            border: none;
            border-radius: 50px;
            font-family: var(--montserrat);
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-login:hover {
            background: var(--dark-bg);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: var(--border-gray);
        }

        .divider-text {
            font-size: 0.875rem;
            color: var(--text-gray);
            font-weight: 400;
        }

        .social-login {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-social {
            padding: 1rem;
            background: var(--primary-white);
            color: var(--primary-black);
            border: 2px solid var(--border-gray);
            border-radius: 12px;
            font-family: var(--montserrat);
            font-weight: 500;
            font-size: 0.938rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-social:hover {
            border-color: var(--primary-black);
            transform: translateY(-2px);
        }

        .signup-text {
            text-align: center;
            font-size: 0.938rem;
            color: var(--text-gray);
            margin-top: 1.5rem;
        }

        .signup-link {
            color: var(--primary-black);
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.3s ease;
        }

        .signup-link:hover {
            text-decoration: underline;
        }

        .login-footer {
            padding: 1.5rem 3rem;
            text-align: center;
            font-size: 0.875rem;
            color: var(--text-gray);
            border-top: 1px solid var(--border-gray);
        }

        /* Right Section */
        .login-right {
            flex: 1.2;
            position: relative;
            overflow: hidden;
        }

        .visual-slider {
            position: absolute;
            inset: 0;
        }

        .visual-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .visual-slide.active {
            opacity: 1;
        }

        .visual-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.6);
        }

        .visual-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.3) 100%);
            z-index: 1;
        }

        .visual-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
        }

        .testimonial-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem;
            border-radius: 16px;
            max-width: 450px;
            animation: fadeInUp 0.8s ease;
        }

        .testimonial-quote {
            color: var(--primary-black);
            font-size: 2rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }

        .testimonial-text {
            font-family: var(--montserrat);
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.7;
            color: var(--primary-black);
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--border-gray);
        }

        .author-info h4 {
            font-family: var(--playfair);
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--primary-black);
            margin-bottom: 0.25rem;
        }

        .author-info p {
            font-size: 0.875rem;
            color: var(--text-gray);
        }

        .rating {
            display: flex;
            gap: 0.25rem;
        }

        .rating i {
            color: var(--primary-black);
            font-size: 0.875rem;
        }

        .visual-stats {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 1.5rem 2rem;
            border-radius: 12px;
            text-align: center;
            min-width: 140px;
        }

        .stat-number {
            font-family: var(--playfair);
            font-size: 2rem;
            font-weight: 600;
            color: var(--primary-black);
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-family: var(--montserrat);
            font-size: 0.813rem;
            font-weight: 500;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .slider-dots {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.75rem;
            z-index: 3;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dot.active {
            background: var(--primary-white);
            transform: scale(1.2);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .login-container {
                flex-direction: column;
            }

            .login-right {
                display: none;
            }

            .login-left {
                height: 100vh;
            }
        }

        @media (max-width: 768px) {
            .login-header {
                padding: 1.5rem 2rem;
            }

            .login-content {
                padding: 1.5rem 2rem;
            }

            .login-footer {
                padding: 1.5rem 2rem;
            }

            .social-login {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .login-title {
                font-size: 2rem;
            }

            .login-content {
                padding: 1rem 1.5rem;
            }
        }
    </style>

    <script>
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('loadingScreen').classList.add('hidden');
            }, 800);
        });

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        let currentSlide = 0;
        const slides = document.querySelectorAll('.visual-slide');
        const dots = document.querySelectorAll('.slider-dot');

        function changeSlide(index) {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));
            
            currentSlide = index;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            changeSlide(currentSlide);
        }, 5000);

    </script>
</body>
</html>