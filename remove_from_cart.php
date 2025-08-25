<?php
session_start();
$productId = $_POST['product_id'];
unset($_SESSION['cart'][$productId]);

header("Location: cart.php");
exit();
