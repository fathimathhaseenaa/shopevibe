<?php
session_start();

// Remove item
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cart - ShopVibe</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Your Cart</h1>

<?php if(empty($_SESSION['cart'])): ?>
<p>Your cart is empty. <a href="products.php">Shop Now</a></p>
<?php else: ?>
<form method="post">
<table border="1" cellpadding="10">
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>
</tr>
<?php
$total = 0;
foreach($_SESSION['cart'] as $id => $item):
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
?>
<tr>
<td><?= htmlspecialchars($item['name']) ?></td>
<td>$<?= number_format($item['price'],2) ?></td>
<td><input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="0"></td>
<td>$<?= number_format($subtotal,2) ?></td>
<td><a href="cart.php?action=remove&id=<?= $id ?>">Remove</a></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" align="right"><strong>Total:</strong></td>
<td colspan="2"><strong>$<?= number_format($total,2) ?></strong></td>
</tr>
</table>
<br>
<button type="submit">Update Cart</button>
<a href="products.php">Continue Shopping</a>
</form>
<?php endif; ?>
</body>
</html>
