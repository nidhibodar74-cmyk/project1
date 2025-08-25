<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];
    $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + 1;

    // Set session message
    $_SESSION['cart_success'] = "Product added to cart successfully!";
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
