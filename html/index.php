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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --accent: #f59e0b;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #6b7280;
            --success: #10b981;
            --danger: #ef4444;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        /* Header Styles */
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .top-bar {
            background: var(--dark);
            color: white;
            padding: 8px 0;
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
            padding: 15px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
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
            padding: 12px 20px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .search-bar button {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            width: 36px;
            height: 36px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-bar button:hover {
            background: var(--secondary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            position: relative;
            cursor: pointer;
            color: var(--dark);
            font-size: 20px;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
        }

        .header-icon:hover {
            color: var(--primary);
            background: #f1f5f9;
        }

        .header-icon span {
            font-size: 14px;
            font-weight: 500;
        }

        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent);
            color: white;
            font-size: 11px;
            width: 18px;
            height: 18px;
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
            gap: 30px;
            padding: 12px 0;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -10px;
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
            padding: 60px 0;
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
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.9;
        }

        .cta-button {
            display: inline-block;
            background: var(--accent);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
            50% { transform: translateY(-15px); }
        }

        /* Categories Section */
        .categories {
            padding: 60px 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 32px;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
            font-size: 16px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .category-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border: 1px solid #e5e7eb;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .category-img {
            height: 180px;
            background: linear-gradient(45deg, #e0f2fe, #fef3c7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: var(--primary);
        }

        .category-content {
            padding: 20px;
        }

        .category-content h3 {
            font-size: 18px;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .category-content p {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 12px;
        }

        /* Featured Products */
        .featured-products {
            padding: 60px 0;
            background: #f8fafc;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border: 1px solid #e5e7eb;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--success);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }

        .product-img {
            height: 200px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .product-img i {
            font-size: 70px;
            color: var(--primary);
        }

        .product-content {
            padding: 20px;
        }

        .product-category {
            color: var(--gray);
            font-size: 13px;
            margin-bottom: 5px;
        }

        .product-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .product-rating {
            color: var(--accent);
            margin-bottom: 12px;
            font-size: 14px;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }

        .current-price {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .original-price {
            font-size: 14px;
            color: var(--gray);
            text-decoration: line-through;
        }

        .add-to-cart {
            width: 100%;
            padding: 10px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 14px;
        }

        .add-to-cart:hover {
            background: var(--secondary);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 50px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-col h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: white;
        }

        .footer-col p {
            color: #9ca3af;
            margin-bottom: 15px;
            font-size: 14px;
            line-height: 1.6;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 8px;
        }

        .footer-links a {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.3s;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: white;
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid #374151;
            color: #9ca3af;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-header .container {
                flex-direction: column;
                gap: 15px;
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
                font-size: 32px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
            
            .header-icon span {
                display: none;
            }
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
                    <a href="#" style="color: white; margin-right: 15px; font-size: 13px; text-decoration: none;">
                        <i class="fas fa-headset"></i> Customer Support
                    </a>
                </div>
            </div>
        </div>
        
        <div class="main-header">
            <div class="container">
                <a href="index.php" class="logo">
                    <i class="fas fa-laptop"></i>
                    <span>TechNova</span>
                </a>
                
                <div class="search-bar">
                    <input type="text" placeholder="Search products...">
                    <button><i class="fas fa-search"></i></button>
                </div>
                
                <div class="header-actions">
                    <a href="login.php" class="header-icon">
                        <i class="fas fa-user"></i>
                        <span>Account</span>
                    </a>
                    <div class="header-icon">
                        <i class="fas fa-heart"></i>
                        <span>Wishlist</span>
                    </div>
                    <div class="header-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Cart</span>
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
                    <li><a href="#"><i class="fas fa-mobile-alt"></i> Phones</a></li>
                    <li><a href="#"><i class="fas fa-tv"></i> TVs</a></li>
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
                <h1>Experience Cutting-Edge Technology</h1>
                <p>Discover the latest electronics with premium quality, exclusive deals, and expert support. Your trusted destination for all tech needs.</p>
                <a href="login.php" class="cta-button">Create Account <i class="fas fa-user-plus"></i></a>
                <div style="margin-top: 25px;">
                    <div style="display: flex; gap: 20px; flex-wrap: wrap; font-size: 14px;">
                        <div><i class="fas fa-shield-alt"></i> 2-Year Warranty</div>
                        <div><i class="fas fa-shipping-fast"></i> Free Shipping</div>
                        <div><i class="fas fa-undo"></i> Easy Returns</div>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <i class="fas fa-laptop" style="font-size: 280px; color: rgba(255,255,255,0.15);"></i>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories">
        <div class="section-title">
            <h2>Shop by Category</h2>
            <p>Find exactly what you're looking for from our extensive collection</p>
        </div>
        <div class="category-grid">
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-laptop"></i>
                </div>
                <div class="category-content">
                    <h3>Computers & Laptops</h3>
                    <p>Powerful machines for work and play</p>
                    <a href="#" style="color: var(--primary); font-weight: 600; font-size: 14px;">Browse →</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="category-content">
                    <h3>Smartphones</h3>
                    <p>Latest models from top brands</p>
                    <a href="#" style="color: var(--primary); font-weight: 600; font-size: 14px;">Browse →</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-headphones"></i>
                </div>
                <div class="category-content">
                    <h3>Audio Equipment</h3>
                    <p>Immersive sound experiences</p>
                    <a href="#" style="color: var(--primary); font-weight: 600; font-size: 14px;">Browse →</a>
                </div>
            </div>
            
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="category-content">
                    <h3>Gaming Gear</h3>
                    <p>Consoles, PCs & accessories</p>
                    <a href="#" style="color: var(--primary); font-weight: 600; font-size: 14px;">Browse →</a>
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
                        <span style="color: var(--gray); margin-left: 5px; font-size: 13px;">(128)</span>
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
                        <span style="color: var(--gray); margin-left: 5px; font-size: 13px;">(89)</span>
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
                    <div class="product-title">SoundMax Wireless</div>
                    <div class="product-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span style="color: var(--gray); margin-left: 5px; font-size: 13px;">(256)</span>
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
                        <span style="color: var(--gray); margin-left: 5px; font-size: 13px;">(73)</span>
                    </div>
                    <div class="product-price">
                        <div class="current-price">$79.99</div>
                    </div>
                    <button class="add-to-cart"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                </div>
            </div>
        </div>
    </section>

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
                    <li><a href="login.php">Login</a></li>
                    <li><a href="login.php">Sign Up</a></li>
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
            <p style="margin-top: 5px; font-size: 12px;">Prices and availability are subject to change.</p>
        </div>
    </footer>

    <script>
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

        // Search functionality
        document.querySelector('.search-bar button').addEventListener('click', function() {
            const searchTerm = document.querySelector('.search-bar input').value;
            if (searchTerm.trim()) {
                alert('Searching for: ' + searchTerm);
            }
        });

        // Add Enter key support for search
        document.querySelector('.search-bar input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('.search-bar button').click();
            }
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
    </script>
</body>
</html>
