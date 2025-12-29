<?php
session_start();
require_once 'config.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Remove item from cart
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $id = intval($id);
        $qty = intval($qty);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

$cartItems = $_SESSION['cart'];
$totalItems = array_sum(array_column($cartItems, 'quantity'));
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

$shipping = 0; // Set shipping logic if needed
$tax = 0;      // Set tax logic if needed
$totalWithExtras = $total + $shipping + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart - ShopVibe</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header id="cart-header">
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="index.php" class="logo"><span class="logo-text">ShopVibe</span></a>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php" class="active">Products</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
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
                    <a href="login.php" class="btn-primary">Login</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<section id="cart-page-hero" class="page-hero">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p>Review your items before checkout</p>
    </div>
</section>

<section id="cart-section" class="cart-page">
    <div class="container">
        <div class="cart-layout">
            <div class="cart-items">
                <?php if (empty($cartItems)): ?>
                    <p>Your cart is empty. <a href="products.php">Shop Now</a></p>
                <?php else: ?>
                    <form method="post">
                        <?php foreach($cartItems as $id => $item):
                            $subtotal = $item['price'] * $item['quantity'];
                        ?>
                        <div class="cart-item">
                            <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="100">
                            <div class="item-info">
                                <h4><?= htmlspecialchars($item['name']) ?></h4>
                                <p>Price: $<?= number_format($item['price'],2) ?></p>
                                <p>Quantity: <input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="0"></p>
                                <p>Subtotal: $<?= number_format($subtotal,2) ?></p>
                                <a href="cart.php?action=remove&id=<?= $id ?>">Remove</a>
                            </div>
                        </div>
                        <hr>
                        <?php endforeach; ?>
                        <button type="submit" class="btn-small btn-primary">Update Cart</button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row"><span>Subtotal:</span> <span>$<?= number_format($total,2) ?></span></div>
                <div class="summary-row"><span>Shipping:</span> <span>$<?= number_format($shipping,2) ?></span></div>
                <div class="summary-row"><span>Tax:</span> <span>$<?= number_format($tax,2) ?></span></div>
                <hr>
                <div class="summary-row total"><span>Total:</span> <span>$<?= number_format($totalWithExtras,2) ?></span></div>
                <a href="checkout.php" class="btn-large btn-primary">Proceed to Checkout</a>
                <a href="products.php" class="btn-large btn-outline">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

<footer id="cart-footer" class="footer">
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
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Customer Service</h4>
                <ul>
                    <li><a href="shipping.php">Shipping Info</a></li>
                    <li><a href="returns.php">Returns</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms of Service</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <form class="newsletter-form">
                    <input type="email" placeholder="Your email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
