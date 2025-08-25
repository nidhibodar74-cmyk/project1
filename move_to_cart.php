<?php
session_start();
$productId = $_POST['product_id'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['cart'][$productId])) {
    $_SESSION['cart'][$productId] = 1;
}
unset($_SESSION['wishlist'][$productId]);

header("Location: wishlist.php");
exit();
