<?php
session_start(); // MUST be at the top
require_once 'config.php';

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn = getDatabaseConnection();
    $stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE id = ? AND active = 1");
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
                'quantity' => 1
            ];
        }
    }
    $stmt->close();
    $conn->close();
    
    header("Location: products.php"); // redirect after adding
    exit;
}

// Count items in cart
$totalItems = array_sum(array_column($_SESSION['cart'], 'quantity'));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Products</title>
</head>
<body>
<h1>Products</h1>
<p>Items in Cart: <?= $totalItems ?></p>

<?php
$conn = getDatabaseConnection();
$result = $conn->query("SELECT id, name, price, image FROM products WHERE active=1");
while($product = $result->fetch_assoc()):
?>
<div>
    <img src="<?= $product['image'] ?>" width="100">
    <h3><?= htmlspecialchars($product['name']) ?></h3>
    <p>$<?= number_format($product['price'],2) ?></p>
    <a href="products.php?action=add&id=<?= $product['id'] ?>">Add to Cart</a>
</div>
<?php endwhile; ?>

<a href="cart.php">Go to Cart</a>
</body>
</html>
