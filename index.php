<?php
session_start();
$totalItems = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopVibe - Premium E-Commerce Store</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header id="main-header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <a href="index.html" class="logo">
                        <span class="logo-text">ShopVibe</span>
                    </a>
                    <ul class="nav-menu">
                        <li><a href="index.html" class="active">Home</a></li>
                        <li><a href="products.html">Products</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                    <a href="cart.php" class="cart-icon">
                   <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                     <circle cx="9" cy="21" r="1"></circle>
               <circle cx="20" cy="21" r="1"></circle>
                 <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
              </svg>
            <span class="cart-count"><?= $totalItems ?></span>
              </a>

                        <a href="login.html" class="btn-primary">Login</a>
                    </div>
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <section id="hero-section" class="hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&search_term=shopping,retail,store,fashion" alt="Shopping Background">
        </div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Discover Premium Products</h1>
                <p class="hero-subtitle">Shop the latest trends with exclusive deals and fast shipping worldwide</p>
                <div class="hero-actions">
                    <a href="products.html" class="btn-large btn-primary">Shop Now</a>
                    <a href="#featured" class="btn-large btn-outline">View Collections</a>
                </div>
            </div>
        </div>
    </section>

    <section id="featured" class="featured-products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Handpicked items just for you</p>
            </div>
            <div class="products-grid" id="featuredProducts">
                <!-- Products will be loaded via JavaScript -->
            </div>
        </div>
    </section>

    <section id="categories-section" class="categories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle">Find what you are looking for</p>
            </div>
            <div class="categories-grid">
                <a href="products.html?category=electronics" class="category-card">
                    <img src="https://images.pexels.com/photos/356056/pexels-photo-356056.jpeg?search_term=electronics,technology,gadgets,devices" alt="Electronics">
                    <h3>Gents colection</h3>
                </a>
                <a href="products.html?category=fashion" class="category-card">
                    <img src="https://images.pexels.com/photos/1926769/pexels-photo-1926769.jpeg?search_term=fashion,clothing,apparel,style" alt="Fashion">
                    <h3>Fashion</h3>
                </a>
                <a href="products.html?category=home" class="category-card">
                    <img src="https://images.pexels.com/photos/1350789/pexels-photo-1350789.jpeg?search_term=home,decor,furniture,interior" alt="Home & Living">
                    <h3>womens</h3>
                </a>
                <a href="products.html?category=sports" class="category-card">
                    <img src="https://images.pexels.com/photos/3764011/pexels-photo-3764011.jpeg?search_term=sports,fitness,exercise,workout" alt="Sports">
                    <h3>Sports</h3>
                </a>
            </div>
        </div>
    </section>

    <section id="benefits-section" class="benefits">
        <div class="container">
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 7h-9"></path>
                            <path d="M14 17H5"></path>
                            <circle cx="17" cy="17" r="3"></circle>
                            <circle cx="7" cy="7" r="3"></circle>
                        </svg>
                    </div>
                    <h3>Fast Shipping</h3>
                    <p>Free delivery on orders over $50</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <h3>Secure Payment</h3>
                    <p>100% secure transactions</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 6v6l4 2"></path>
                        </svg>
                    </div>
                    <h3>24/7 Support</h3>
                    <p>Always here to help you</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="23 4 23 10 17 10"></polyline>
                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                        </svg>
                    </div>
                    <h3>Easy Returns</h3>
                    <p>30-day return policy</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="main-footer" class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>About ShopVibe</h4>
                    <p>Your premier destination for quality products and exceptional shopping experiences.</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="products.html">Products</a></li>
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="contact.html">Contact</a></li>
                        <li><a href="faq.html">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Customer Service</h4>
                    <ul>
                        <li><a href="shipping.html">Shipping Info</a></li>
                        <li><a href="returns.html">Returns</a></li>
                        <li><a href="privacy.html">Privacy Policy</a></li>
                        <li><a href="terms.html">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Newsletter</h4>
                    <p>Subscribe for exclusive deals</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email" required>
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>AI vibe coded development by <a href="https://biela.dev/" target="_blank">Biela.dev</a>, powered by <a href="https://teachmecode.ae/" target="_blank">TeachMeCode® Institute</a></p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>