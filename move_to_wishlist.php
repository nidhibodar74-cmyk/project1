<?php
session_start();
$productId = $_POST['product_id'];

// Add to wishlist
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}
$_SESSION['wishlist'][$productId] = true;

// Remove from cart
unset($_SESSION['cart'][$productId]);

header("Location: cart.php");
exit();
