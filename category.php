<?php
include "header.php";
$cat = $_GET['cat'];
// Fetch products from database by category (you must have a 'products' table)
$result = $conn->query("SELECT * FROM products WHERE category='$cat'");
echo "<h2 style='text-align:center;'>$cat Products</h2>";
echo "<div style='display:flex; flex-wrap:wrap; justify-content:center;'>";

while($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; margin:10px; width:200px; text-align:center; padding:10px; border-radius:10px; background:#fff;'>
            <img src='images/{$row['image']}' style='width:100%; height:150px; object-fit:contain;'><br>
            <b>{$row['name']}</b><br>
            ₹{$row['price']}<br>
            <a href='cart.php?add={$row['id']}'>🛒</a> 
            <a href='wishlist.php?add={$row['id']}'>❤️</a><br>
            <a href='buy.php?product={$row['id']}'><button>Buy Now</button></a>
        </div>";
}
echo "</div>";
include 'footer.php'

?>
