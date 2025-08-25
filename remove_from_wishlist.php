<?php
session_start();
$productId = $_POST['product_id'];
unset($_SESSION['wishlist'][$productId]);

header("Location: wishlist.php");
exit();
