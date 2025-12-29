<?php
require_once 'config.php';
session_start();

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit;
}

$successMessage = "";
$errorMessage = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $conn = getDatabaseConnection();

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert into orders
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, address, total) VALUES (?, ?, ?, ?)");
        if (!$stmt) throw new Exception("Orders prepare failed: " . $conn->error);
        $stmt->bind_param("sssd", $name, $email, $address, $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        // Insert each item
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt_item) throw new Exception("Order items prepare failed: " . $conn->error);

        foreach ($_SESSION['cart'] as $product_id => $item) {
            $stmt_item->bind_param("iisdi", $order_id, $product_id, $item['name'], $item['price'], $item['quantity']);
            $stmt_item->execute();
        }

        $conn->commit();
        $stmt->close();
        $stmt_item->close();
        $conn->close();

        // Clear cart
        $_SESSION['cart'] = [];
        $successMessage = "Your order has been placed successfully!";

    } catch (Exception $e) {
        $conn->rollback();
        $errorMessage = "Checkout failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - ShopVibe</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
    <div class="container">
        <a href="index.html" class="logo">ShopVibe</a>
    </div>
</header>

<main class="container">
    <h1>Checkout</h1>

    <?php if ($successMessage): ?>
        <p class="success"><?= $successMessage ?></p>
        <a href="products.php" class="btn-primary">Continue Shopping</a>
    <?php elseif ($errorMessage): ?>
        <p class="error"><?= $errorMessage ?></p>
    <?php else: ?>
        <h2>Order Summary</h2>
        <ul>
            <?php $total = 0; ?>
            <?php foreach ($_SESSION['cart'] as $item): ?>
                <li><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?> - $<?= number_format($item['price'] * $item['quantity'], 2) ?></li>
                <?php $total += $item['price'] * $item['quantity']; ?>
            <?php endforeach; ?>
        </ul>
        <p><strong>Total: $<?= number_format($total, 2) ?></strong></p>

        <h2>Shipping Information</h2>
        <form method="post" class="checkout-form">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="address">Shipping Address</label>
                <textarea name="address" id="address" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn-primary">Place Order</button>
        </form>
    <?php endif; ?>
</main>

</body>
</html>
