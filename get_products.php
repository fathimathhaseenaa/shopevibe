<?php
require_once 'config.php';
header('Content-Type: application/json');

$conn = getDatabaseConnection();
$result = $conn->query("SELECT id, name, description, price, category, image, stock, active FROM products WHERE active = 1");

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

echo json_encode($products);
$conn->close();
?>
