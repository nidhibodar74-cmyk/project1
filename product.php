<?php
include 'db.php';
session_start();

$category = $_GET['cat'] ?? '';
$subcategory = $_GET['sub'] ?? '';

if (!$category || !$subcategory) {
    echo "<p style='color:red;'>Invalid category or subcategory selected.</p>";
    exit();
}

$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND subcategory = ?");
$stmt->bind_param("ss", $category, $subcategory);
$stmt->execute();
$result = $stmt->get_result();
?>



<?php
// session_start();
$cartMessage = '';
if (isset($_SESSION['cart_success'])) {
    $cartMessage = $_SESSION['cart_success'];
    unset($_SESSION['cart_success']); // remove it so it doesn't show again on refresh
}
?>

<?php
$wishlistMessage = '';
if (isset($_SESSION['wishlist_success'])) {
    $wishlistMessage = $_SESSION['wishlist_success'];
    unset($_SESSION['wishlist_success']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($subcategory) ?> - Products</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fffdfd;
            margin: 0;
            padding: 0;
        }
        .header {
            background:rgb(225, 98, 141);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
        }
        .product-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 30px;
            gap: 20px;
        }
        .product-card {
            width: 250px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background: #ffe4ec;
            text-align: center;
            padding: 15px;
            transition: 0.3s;
        }
        .product-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }
        .product-name {
            font-weight: bold;
            margin: 10px 0 5px;
            font-size: 18px;
        }
        .product-brand {
            font-size: 14px;
            color: #666;
        }
        .price {
            color: rgb(229, 69, 122);
            font-size: 19px;
            font-weight: bold;
            margin: 10px 0;
        }
        .actions {
            margin-top: 8px;
        }
        .actions form {
            display: inline-block;
            margin: 5px;
        }
        .actions button {
            background: rgb(225, 98, 141);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .actions button:hover {
            background: #e91e63;
        }
        .popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #f06292;
    color: white;
    padding: 20px 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    z-index: 9999;
    font-weight: bold;
    font-family: 'Segoe UI', sans-serif;
    font-size: 25px;
    transition: opacity 0.5s ease;
    opacity: 1;
    animation: fadeIn 0.4s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translate(-50%, -60%); }
    to   { opacity: 1; transform: translate(-50%, -50%); }
}



    </style>




    <?php if (!empty($cartMessage)): ?>
    <div id="popup-message" class="popup">
        <?= htmlspecialchars($cartMessage, ENT_QUOTES) ?>
    </div>
    <script>
        // Show popup for 2.5 seconds then fade
        setTimeout(() => {
            const popup = document.getElementById('popup-message');
            popup.style.opacity = '0';
            setTimeout(() => popup.remove(), 500);
        }, 2500);
    </script>
<?php endif; ?>


</head>
<body>
    

    <?php if (!empty($wishlistMessage)): ?>
    <div id="popup-message" class="popup">
        <?= htmlspecialchars($wishlistMessage, ENT_QUOTES) ?>
    </div>
    <script>
        // Show popup for 2.5 seconds then fade
        setTimeout(() => {
            const popup = document.getElementById('popup-message');
            popup.style.opacity = '0';
            setTimeout(() => popup.remove(), 500);
        }, 2500);
    </script>
<?php endif; ?>
    <?php include "header.php" ?>
    <div class="header">
        <?= htmlspecialchars($subcategory) ?> Products - Beauty Emporium
    </div>

    <div class="product-list">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <?php
                        $imagePath = 'admin\uploads/' . htmlspecialchars($row['image']) ;
                        if (!file_exists($imagePath) || empty($row['image'])) {
                            $imagePath = 'images/no-image.png'; // fallback image
                        }
                    ?>
                    <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                         <!-- <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"> -->
                    <div class="name"><?= htmlspecialchars($row['name']) ?></div>
                    <div class="brand">Brand: <?= htmlspecialchars($row['brand']) ?></div>
                    <div class="price">₹<?= number_format($row['price'], 2) ?></div>

                    <div class="actions">
                        <form method="POST" action="add_to_cart.php" style="display:inline-block">
                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                            <button type="submit" title="Add to Cart" style="background:none; border:none; cursor:pointer;">
                                <img src="images/cart_icon.png" alt="Add to Cart" style="width:30px; height:30px;">
                            </button>
                        </form>
                        <form method="POST" action="add_to_wishlist.php" style="display:inline-block">
                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                            <button type="submit" title="Add to Wishlist" style="background:none; border:none; cursor:pointer;">
                                <img src="images/wishlist_icon.png" alt="Add to Wishlist" style="width:30px; height:30px;">
                            </button>
                        </form>
                        <form method="GET" action="place_order.php">
                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="price" value="<?= $row['price'] ?>">
                            <button title="Buy Now">🛍️ Buy Now</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">No products found in this subcategory.</p>
        <?php endif; ?>
    </div>
    
</body>
<?php include "footer.php" ?>
</html>
