<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AutoSparesHub | Premium Auto Parts</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'poppins', sans-serif;
    }

    body {
        background: #0a0a0a;
        color: #fff;
        overflow-x: hidden;
        line-height: 1.6;
    }

    /* Navbar */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 40px;
        background: rgba(10, 10, 10, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .navbar.scrolled {
        padding: 15px 40px;
        background: rgba(10, 10, 10, 0.98);
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        text-decoration: none;
    }

    .logo img {
        width: 32px;
        height: 32px;
        filter: brightness(0) invert(1);
    }

    .nav-center {
        display: flex;
        align-items: center;
        gap: 40px;
    }

    .nav-links {
        list-style: none;
        display: flex;
        gap: 35px;
        align-items: center;
    }

    .nav-links li a {
        color: #e0e0e0;
        text-decoration: none;
        font-weight: 500;
        font-size: 15px;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-links li a:hover {
        color: #ff4444;
        background: rgba(255, 68, 68, 0.1);
    }

    .nav-links li a.active {
        color: #ff4444;
        background: rgba(255, 68, 68, 0.15);
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .search-container {
        position: relative;
    }

    .search-container input {
        padding: 10px 16px 10px 45px;
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        outline: none;
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        font-size: 14px;
        width: 200px;
        transition: all 0.3s ease;
    }

    .search-container input:focus {
        border-color: #ff4444;
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 0 3px rgba(255, 68, 68, 0.1);
    }

    .search-container input::placeholder {
        color: #888;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 16px;
    }

    .nav-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #e0e0e0;
        font-size: 18px;
    }

    .nav-icon:hover {
        background: rgba(255, 68, 68, 0.2);
        color: #ff4444;
        transform: translateY(-2px);
    }

    .login-button {
        background: none;
        border: none;
        font-size: 16px;
        color: #fff;
        padding: 16px 32px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .login-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 68, 68, 0.4);
    }

    .cart-badge {
        position: relative;
    }

    .cart-badge::after {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ff4444;
        color: white;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        font-size: 22px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Hero Section */
    .hero {
        position: relative;
        height: 100vh;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 0 40px;
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
    }

    .hero-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
        opacity: 0.3;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg,
                rgba(10, 10, 10, 0.8) 0%,
                rgba(26, 26, 26, 0.6) 50%,
                rgba(255, 68, 68, 0.1) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
        animation: fadeInUp 1s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-content h4 {
        font-size: 16px;
        font-weight: 500;
        color: #ff4444;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .hero-content h1 {
        font-size: 64px;
        font-weight: 900;
        margin-bottom: 20px;
        line-height: 1.1;
        background: linear-gradient(135deg, #fff 0%, #ff4444 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-content p {
        font-size: 18px;
        color: #b0b0b0;
        margin-bottom: 40px;
        font-weight: 300;
        line-height: 1.6;
    }

    .cta-container {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .cta-primary {
        background: linear-gradient(135deg, #ff4444 0%, #cc3333 100%);
        color: white;
        padding: 16px 32px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(255, 68, 68, 0.3);
    }

    .cta-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 68, 68, 0.4);
    }

    .cta-secondary {
        background: transparent;
        color: #fff;
        padding: 16px 32px;
        font-size: 16px;
        font-weight: 500;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .cta-secondary:hover {
        border-color: #ff4444;
        color: #ff4444;
        background: rgba(255, 68, 68, 0.1);
    }

    /* Features Section */
    .features-section {
        padding: 100px 40px;
        background: #111;
        position: relative;
    }

    .features-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent 0%, #ff4444 50%, transparent 100%);
    }

    .features-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .features-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .features-header h2 {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #fff;
    }

    .features-header p {
        font-size: 18px;
        color: #888;
        max-width: 600px;
        margin: 0 auto;
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
    }

    .feature {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        padding: 30px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.02) 100%);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .feature::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, #ff4444 0%, #cc3333 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .feature:hover::before {
        transform: scaleX(1);
    }

    .feature:hover {
        background: linear-gradient(135deg, rgba(255, 68, 68, 0.1) 0%, rgba(255, 68, 68, 0.05) 100%);
        border-color: rgba(255, 68, 68, 0.3);
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff4444 0%, #cc3333 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        flex-shrink: 0;
    }

    .feature-content h3 {
        font-size: 20px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 8px;
    }

    .feature-content p {
        font-size: 14px;
        color: #aaa;
        line-height: 1.5;
    }

    /*Category Section*/
    .category-section {
        padding: 60px 40px;
        background-color: #000;
        color: #fff;
    }

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .category-header h2 {
        font-size: 24px;
    }

    .shop-button {
        background: linear-gradient(135deg, #ff4444 0%, #cc3333 100%);
        color: white;
        padding: 16px 32px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(255, 68, 68, 0.3);
    }

    .shop-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 68, 68, 0.4);
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .category-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
    }

    /*Footer*/
    .footer {
        background: #000;
        color: #fff;
        padding: 80px 40px 40px;
        position: relative;
        align-items: center;
        text-align: center;
    }

    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent 0%, #ff4444 50%, transparent 100%);
    }

    .footer-container {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1.5fr;
        gap: 60px;
        max-width: 1200px;
        margin: 0 auto;
        align-items: start;

    }

    .footer-about,
    .footer-links,
    .footer-contact {
        margin-bottom: 20px;

    }

    .footer h3 {
        margin-bottom: 15px;
        font-size: 18px;
        color: #f44336;
        position: relative;
    }

    .footer p,
    .footer a {
        color: #ddd;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .footer-links ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .footer-links ul li {
        margin-bottom: 10px;
    }

    .footer-links ul li a {
        color: #ddd;
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-links ul li a:hover {
        color: #f44336;
    }

    .footer-bottom {
        margin-top: 20px;
        align-items: center;
        text-align: center;
    }

    /* Responsive stuff */
    @media (max-width: 768px) {
        .navbar {
            padding: 15px 20px;
        }

        .nav-center {
            gap: 20px;
        }

        .nav-links {
            gap: 20px;
        }

        .search-container input {
            width: 150px;
        }

        .hero {
            padding: 0 20px;
        }

        .hero-content h1 {
            font-size: 48px;
        }

        .cta-container {
            flex-direction: column;
            align-items: flex-start;
        }

        .features {
            grid-template-columns: 1fr;
        }

        .features-section {
            padding: 60px 20px;
        }
    }

    .cart-count {
    position: absolute;    /* Positions it over the cart icon */
    top: -8px;            /* Places it above the icon */
    right: -8px;          /* Places it to the right of the icon */
    background: #ff4444;  /* Red background matching your theme */
    color: white;         /* White text for contrast */
    border-radius: 50%;   /* Makes it a circle */
    width: 20px;          /* Fixed size */
    height: 20px;         /* Fixed size */
    font-size: 12px;      /* Small readable text */
    font-weight: 600;     /* Bold text */
    display: flex;        /* Centers the number */
    align-items: center;  /* Vertical centering */
    justify-content: center; /* Horizontal centering */
    }

    @media (max-width: 480px) {
        .nav-links {
            display: none;
        }

        .hero-content h1 {
            font-size: 36px;
        }

        .hero-content p {
            font-size: 16px;
        }
    }
</style>

<body>
    <!-- navbar -->
    <nav class="navbar" id="navbar">
        <a href="#" class="logo">
            <img src="https://img.icons8.com/ios-filled/50/FFFFFF/car.png" alt="Autospareshub Logo" />
            <span>Autospareshub</span>
        </a>

        <div class="nav-center">
            <ul class="nav-links">
                <li><a href="{{ Route('store') }}" class="active">Shop Parts</a></li>
            </ul>
        </div>

       @auth
    <div class="nav-actions">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="nav-icon" style="background: none; border: none; color: inherit; cursor: pointer;" title="Logout">
                Logout
            </button>
        </form>
    </div>
@endauth
        @guest
            <div class="nav-actions">
                <a href="{{ Route('login') }}" class="nav-icon login-button">Login</a>
            </div>
        @endguest
        <a href="{{ route('cart.index') }}" class="cart-badge">
            🛒
            @if (session('cart') && count(session('cart')) > 0)
                <span class="cart-count">{{ count(session('cart')) }}</span>
            @endif
        </a>
    </nav>
    <!-- hero section -->
    </section>
    <section class="hero">
        <video autoplay muted loop playsinline class="hero-video">
            <source src="/images/82b6a5647fc37b8dd4d5abb77f62bfdb_720w.mp4" type="video/mp4" />
        </video>

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h4>Premium Auto Parts</h4>
            <h1>Build Your Dream Car Today</h1>
            <p>Discover Zambia's largest marketplace for genuine auto parts. Connect with trusted vendors, find rare components, and get your vehicle running perfectly with our multivendor platform.</p>

            <div class="cta-container">
               <a href="{{ route('store') }}" class="cta-primary">Shop Now</a>
               <a href="{{ route('business.register') }}" class="cta-secondary">Become a Vendor</a>
            </div>
        </div>
    </section>
    <!-- features section -->
    <section class="features-section">
        <div class="features-container">
            <div class="features-header">
                <h2>Why Choose Autospareshub?</h2>
                <p>We're committed to providing the best auto parts and service experience in the industry</p>
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature-content">
                        <h3>Multi-Vendor Marketplace</h3>
                        <p>Compare prices and availability from multiple trusted vendors. Get the best deals and find rare parts from Zambia's largest auto parts network.</p>
                    </div>
                </div>

                <div class="feature">
                    <div class="feature-content">
                        <h3>Quality Tested Parts</h3>
                        <p>Every part sold on our platform undergoes rigorous quality checks. Buy with confidence knowing you're getting genuine, reliable components</p>
                    </div>
                </div>

                <div class="feature">
                    <div class="feature-content">
                        <h3>Customer Service</h3>
                        <p>Our dedicated support team is available around the clock to help with orders, technical advice, and any questions about your auto parts.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category section-->
    <section class="category-section">
        <div class="category-header">
            <h2></h2>
            <a href="{{ route('store') }}" class="shop-button">Shop All Parts</a>
        </div>
        <div class="category-grid">
            <img src="{{ asset('images/image-1.jpeg') }}" alt="Category 1" class="category-image">
            <img src="{{ asset('images/image-2.jpeg') }}" alt="Category 2" class="category-image">
            <img src="{{ asset('images/image-3.jpeg') }}" alt="Category 3" class="category-image">
            <img src="{{ asset('images/image-4.jpeg') }}" alt="Category 4" class="category-image">
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <h3>About Autospareshub</h3>
                <p>Providing premium auto parts and exceptional service for your vehicle needs. Your satisfaction is our
                    priority.</p>
            </div>
            <div class="footer-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('store') }}">Shop Parts</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>Contact Us</h3>
                <p>Email: mtb@autospareshub.com</p>
                <p>Phone: +260774824415</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Autospareshub. All rights reserved.</p>
        </div>
    </footer>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>
