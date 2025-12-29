<?php
session_start();
require_once 'config.php';

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn = getDatabaseConnection();
    $stmt = $conn->prepare("SELECT id, name, price, image, category FROM products WHERE id = ? AND active = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($product = $result->fetch_assoc()) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1,
                'category' => $product['category']
            ];
        }
    }
    $stmt->close();
    $conn->close();
    header("Location: products.php");
    exit;
}

// Count items in cart
$totalItems = array_sum(array_column($_SESSION['cart'], 'quantity'));

// Fetch products from DB
$conn = getDatabaseConnection();
$result = $conn->query("SELECT id, name, price, image, category FROM products WHERE active=1");
$products = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - ShopVibe</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header id="products-header">
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="index.php" class="logo">
                    <span class="logo-text">ShopVibe</span>
                </a>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php" class="active">Products</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
                <div class="nav-actions">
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
            </div>
        </div>
    </nav>
</header>

<section id="products-page-hero" class="page-hero">
    <div class="container">
        <h1>Our Products</h1>
        <p>Discover our amazing collection</p>
    </div>
</section>

<section id="products-list-section" class="products-page">
    <div class="container">
        <div class="products-layout">
            <aside class="filters-sidebar">
                <h3>Filters</h3>
                <div class="filter-group">
                    <h4>Category</h4>
                    <label><input type="checkbox" name="category" value="electronics"> Electronics</label>
                    <label><input type="checkbox" name="category" value="fashion"> Fashion</label>
                    <label><input type="checkbox" name="category" value="home"> Home & Living</label>
                    <label><input type="checkbox" name="category" value="sports"> Sports</label>
                </div>
                <div class="filter-group">
                    <h4>Price Range</h4>
                    <label><input type="checkbox" name="price" value="0-50"> Under $50</label>
                    <label><input type="checkbox" name="price" value="50-100"> $50 - $100</label>
                    <label><input type="checkbox" name="price" value="100-200"> $100 - $200</label>
                    <label><input type="checkbox" name="price" value="200+"> Over $200</label>
                </div>
                <button class="btn-secondary" onclick="applyFilters()">Apply Filters</button>
            </aside>

            <div class="products-content">
                <div class="products-header">
                    <p id="productsCount">Showing all products</p>
                    <select id="sortSelect" onchange="sortProducts()">
                        <option value="featured">Featured</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name">Name: A to Z</option>
                    </select>
                </div>

                <div class="products-grid" id="productsGrid">
                    <?php foreach($products as $product): ?>
                    <div class="product-card" 
                         data-category="<?= htmlspecialchars($product['category']) ?>" 
                         data-price="<?= $product['price'] ?>" 
                         data-name="<?= htmlspecialchars($product['name']) ?>">
                        <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" width="220" height="220">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p>$<?= number_format($product['price'],2) ?></p>
                        <a href="products.php?action=add&id=<?= $product['id'] ?>" class="btn-small btn-primary">Add to Cart</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<footer id="products-footer" class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>About ShopVibe</h4>
                <p>Your premier destination for quality products and exceptional shopping experiences.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="products.php">Products</a></li>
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
<script src="js/products.js"></script>
</body>
</html>
