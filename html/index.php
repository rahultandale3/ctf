<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova | Premium Electronics Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --accent: #f59e0b;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #6b7280;
            --success: #10b981;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        /* Header Styles */
        header {
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .top-bar {
            background: var(--dark);
            color: white;
            padding: 10px 0;
            font-size: 14px;
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .main-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .logo i {
            color: var(--accent);
        }

        .search-bar {
            flex: 1;
            max-width: 500px;
            margin: 0 30px;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 50px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .search-bar button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-bar button:hover {
            background: var(--secondary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .header-icon {
            position: relative;
            cursor: pointer;
            color: var(--dark);
            font-size: 22px;
            transition: color 0.3s;
        }

        .header-icon:hover {
            color: var(--primary);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--accent);
            color: white;
            font-size: 12px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Navigation */
        nav {
            background: white;
            border-top: 1px solid #e5e7eb;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 35px;
            padding: 15px 0;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: 16px;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .hero .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-content {
            flex: 1;
            max-width: 600px;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .cta-button {
            display: inline-block;
            background: var(--accent);
            color: white;
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .hero-image {
            flex: 1;
            text-align: center;
        }

        .hero-image img {
            max-width: 100%;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Categories Section */
        .categories {
            padding: 80px 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 36px;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            position: relative;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .category-img {
            height: 200px;
            background: linear-gradient(45deg, #e0f2fe, #fef3c7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: var(--primary);
        }

        .category-content {
            padding: 25px;
        }

        .category-content h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .category-content p {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 15px;
        }

        /* Featured Products */
        .featured-products {
            padding: 80px 0;
            background: #f8fafc;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--success);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .product-img {
            height: 220px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .product-img i {
            font-size: 80px;
            color: var(--primary);
        }

        .product-content {
            padding: 25px;
        }

        .product-category {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 5px;
        }

        .product-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .product-rating {
            color: var(--accent);
            margin-bottom: 15px;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .current-price {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
        }

        .original-price {
            font-size: 16px;
            color: var(--gray);
            text-decoration: line-through;
        }

        .add-to-cart {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .add-to-cart:hover {
            background: var(--secondary);
        }

        /* Login Modal */
        .login-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 450px;
            padding: 40px;
            position: relative;
            animation: modalSlide 0.3s ease-out;
        }

        @keyframes modalSlide {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: var(--gray);
        }

        .modal-title {
            text-align: center;
            margin-bottom: 30px;
            color: var(--dark);
        }

        .modal-title h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input {
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .login-btn {
            background: var(--primary);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }

        .login-btn:hover {
            background: var(--secondary);
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
            color: var(--gray);
            font-size: 14px;
        }

        .form-footer a {
            color: var(--primary);
            text-decoration: none;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-col h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: white;
        }

        .footer-col p {
            color: #9ca3af;
            margin-bottom: 20px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .copyright {
            text-align: center;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 1px solid #374151;
            color: #9ca3af;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-header .container {
                flex-direction: column;
                gap: 20px;
            }
            
            .search-bar {
                max-width: 100%;
                margin: 10px 0;
            }
            
            .hero .container {
                flex-direction: column;
                text-align: center;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 20px;
            }
        }

        /* CTF Hidden Elements */
        .ctf-hint {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--dark);
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-size: 12px;
            max-width: 300px;
            opacity: 0.9;
            z-index: 1000;
            display: none;
        }

        .ctf-trigger {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: var(--accent);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="top-bar">
            <div class="container">
                <div class="top-message">
                    <i class="fas fa-shipping-fast"></i> Free shipping on orders over $99
                </div>
                <div class="top-links">
                    <a href="#" style="color: white; margin-right: 15px;"><i class="fas fa-headset"></i> Support</a>
                    <a href="#" style="color: white;"><i class="fas fa-map-marker-alt"></i> Store Locator</a>
                </div>
            </div>
        </div>
        
        <div class="main-header">
            <div class="container">
                <a href="/" class="logo">
                    <i class="fas fa-laptop"></i>
                    <span>TechNova</span>
                </a>
                
                <div class="search-bar">
                    <input type="text" placeholder="Search for products, brands, and categories...">
                    <button><i class="fas fa-search"></i></button>
                </div>
                
                <div class="header-actions">
                    <div class="header-icon" onclick="toggleLoginModal()">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="header-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="header-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">3</span>
                    </div>
                </div>
            </div>
        </div>
        
        <nav>
            <div class="nav-container">
                <ul class="nav-links">
                    <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="#"><i class="fas fa-laptop"></i> Laptops</a></li>
                    <li><a href="#"><i class="fas fa-mobile-alt"></i> Smartphones</a></li>
                    <li><a href="#"><i class="fas fa-tv"></i> TVs & Monitors</a></li>
                    <li><a href="#"><i class="fas fa-headphones"></i> Audio</a></li>
                    <li><a href="#"><i class="fas fa-gamepad"></i> Gaming</a></li>
                    <li><a href="#"><i class="fas fa-bolt"></i> Smart Home</a></li>
                    <li><a href="#"><i class="fas fa-percent"></i> Deals</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Experience the Future of Technology Today</h1>
                <p>Discover the latest innovations in electronics with exclusive deals, premium quality, and expert support. Shop with confidence at TechNova.</p>
                <button class="cta-button">Shop Now <i class="fas fa-arrow-right"></i></button>
                <div style="margin-top: 30px;">
                    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                        <div><i class="fas fa-shield-alt"></i> 2-Year Warranty</div>
                        <div><i class="fas fa-shipping-fast"></i> Free Shipping</div>
                        <div><i class="fas fa-undo"></i> 30-Day Returns</div>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <i class="fas fa-laptop" style="font-size: 300px; color: rgba(255,255,255,0.1);"></i>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories">
        <div class="section-title">
            <h2>Shop by Category</h2>
            <p>Find exactly what you need from our wide range of electronics</p>
        </div>
        <div class="category-grid">
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-laptop"></i>
                </div>
                <div class="category-content">
                    <h3>Laptops & Computers</h3>
                    <p>From gaming rigs to business laptops</p>
                    <a href="#" style="color: var(--primary); font-weight: 600;">Shop Now →</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="category-content">
                    <h3>Smartphones</h3>
                    <p>Latest models from top brands</p>
                    <a href="#" style="color: var(--primary); font-weight: 600;">Shop Now →</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-headphones"></i>
                </div>
                <div class="category-content">
                    <h3>Audio & Headphones</h3>
                    <p>Immerse yourself in sound</p>
                    <a href="#" style="color: var(--primary); font-weight: 600;">Shop Now →</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="category-content">
                    <h3>Gaming</h3>
                    <p>Consoles, PCs & accessories</p>
                    <a href="#" style="color: var(--primary); font-weight: 600;">Shop Now →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Best sellers and new arrivals</p>
        </div>
        <div class="product-grid">
            <div class="product-card">
                <div class="product-badge">BEST SELLER</div>
                <div class="product-img">
                    <i class="fas fa-laptop"></i>
                </div>
                <div class="product-content">
                    <div class="product-category">Laptops</div>
                    <div class="product-title">Quantum X Pro Laptop</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span style="color: var(--gray); margin-left: 5px;">(128 reviews)</span>
                    </div>
                    <div class="product-price">
                        <div class="current-price">$1,299.99</div>
                        <div class="original-price">$1,599.99</div>
                    </div>
                    <button class="add-to-cart"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-badge" style="background: var(--primary);">NEW</div>
                <div class="product-img">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="product-content">
                    <div class="product-category">Smartphones</div>
                    <div class="product-title">Nexus 12 Pro Max</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span style="color: var(--gray); margin-left: 5px;">(89 reviews)</span>
                    </div>
                    <div class="product-price">
                        <div class="current-price">$999.99</div>
                    </div>
                    <button class="add-to-cart"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-img">
                    <i class="fas fa-headphones"></i>
                </div>
                <div class="product-content">
                    <div class="product-category">Audio</div>
                    <div class="product-title">SoundMax Wireless Headphones</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span style="color: var(--gray); margin-left: 5px;">(256 reviews)</span>
                    </div>
                    <div class="product-price">
                        <div class="current-price">$249.99</div>
                        <div class="original-price">$299.99</div>
                    </div>
                    <button class="add-to-cart"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-img">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="product-content">
                    <div class="product-category">Gaming</div>
                    <div class="product-title">GameForce Pro Controller</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span style="color: var(--gray); margin-left: 5px;">(73 reviews)</span>
                    </div>
                    <div class="product-price">
                        <div class="current-price">$79.99</div>
                    </div>
                    <button class="add-to-cart"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Modal -->
    <div id="loginModal" class="login-modal">
        <div class="modal-content">
            <span class="close-modal" onclick="toggleLoginModal()">&times;</span>
            <div class="modal-title">
                <h2>Welcome Back</h2>
                <p>Sign in to your TechNova account</p>
            </div>
            
            <form id="loginForm" class="login-form" method="POST" action="">
                <div class="form-group">
                    <label for="username">Email or Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your email or username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="login-btn">Sign In</button>
                
                <div class="form-footer">
                    <p>Don't have an account? <a href="#">Sign up here</a></p>
                    <p><a href="#">Forgot password?</a></p>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h3>TechNova</h3>
                <p>Your trusted partner for premium electronics since 2010. We deliver innovation, quality, and exceptional customer service.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Return Policy</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Customer Service</h3>
                <ul class="footer-links">
                    <li><a href="#">Track Your Order</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Warranty Information</a></li>
                    <li><a href="#">Repair Services</a></li>
                    <li><a href="#">Product Support</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Contact Info</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Tech Street, Silicon Valley, CA</p>
                <p><i class="fas fa-phone"></i> (555) 123-4567</p>
                <p><i class="fas fa-envelope"></i> support@technova.com</p>
                <p><i class="fas fa-clock"></i> Mon-Fri: 9AM-8PM, Sat: 10AM-6PM</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2024 TechNova Electronics. All rights reserved.</p>
            <p style="margin-top: 10px; font-size: 12px;">Prices and availability are subject to change.</p>
        </div>
    </footer>

    <!-- CTF Hidden Elements -->
    <div class="ctf-trigger" onclick="toggleHint()">
        <i class="fas fa-question"></i>
    </div>
    
    <div id="ctfHint" class="ctf-hint">
        <strong>💡 CTF Challenge Hint</strong><br>
        <p>This e-commerce site has an employee portal. Check standard disclosure files like <code>robots.txt</code> to find hidden administrative interfaces.</p>
        <p><small>Hint: Look for what websites expose about their structure.</small></p>
    </div>

    <script>
        // Login Modal Functions
        function toggleLoginModal() {
            const modal = document.getElementById('loginModal');
            modal.style.display = modal.style.display === 'flex' ? 'none' : 'flex';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('loginModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        // Login Form Submission (CTF Feature)
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Simple validation for CTF
            if (username && password) {
                alert('Login functionality is part of the CTF challenge. Hint: Check robots.txt file for admin portal.');
                toggleLoginModal();
            }
        });

        // CTF Hint Toggle
        function toggleHint() {
            const hint = document.getElementById('ctfHint');
            hint.style.display = hint.style.display === 'block' ? 'none' : 'block';
        }

        // Cart animation
        const cartButtons = document.querySelectorAll('.add-to-cart');
        cartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const cartCount = document.querySelector('.cart-count');
                let count = parseInt(cartCount.textContent);
                cartCount.textContent = count + 1;
                
                // Animation
                this.innerHTML = '<i class="fas fa-check"></i> Added!';
                this.style.background = 'var(--success)';
                
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Cart';
                    this.style.background = '';
                }, 1500);
            });
        });

        // Product hover effects
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.product-img i');
                icon.style.transform = 'scale(1.1)';
                icon.style.transition = 'transform 0.3s';
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.product-img i');
                icon.style.transform = 'scale(1)';
            });
        });

        // Smooth scrolling for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Search functionality
        document.querySelector('.search-bar button').addEventListener('click', function() {
            const searchTerm = document.querySelector('.search-bar input').value;
            if (searchTerm) {
                alert('Search functionality demo. You searched for: ' + searchTerm);
            }
        });

        // Add Enter key support for search
        document.querySelector('.search-bar input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('.search-bar button').click();
            }
        });
    </script>
</body>
</html>
