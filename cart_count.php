<?php
session_start();
$totalItems = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
echo $totalItems;
