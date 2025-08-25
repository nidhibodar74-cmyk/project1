<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM products WHERE id=$id");
}
$_SESSION['product_delete_success'] = "Product deleted successfully!";
header("Location: view_product.php");
exit();

?>
