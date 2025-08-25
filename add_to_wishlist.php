<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];
    $_SESSION['wishlist'][$productId] = true;

    // Set success message
    $_SESSION['wishlist_success'] = "Product added to wishlist successfully!";
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
