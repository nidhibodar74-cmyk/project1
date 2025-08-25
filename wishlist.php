<?php
include 'db.php';
session_start();

$wishlist = $_SESSION['wishlist'] ?? [];

$productIds = array_keys($wishlist);
$products = [];

if (!empty($productIds)) {
    $in = str_repeat('?,', count($productIds) - 1) . '?';
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($in)");
    $stmt->execute($productIds);
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f5;
            margin: 0;
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #e91e63;
            margin-bottom: 30px;
        }
        .wishlist-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 20px;
        }
        .card {
            background: #ffe4ec;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }
        .details {
            margin-top: 10px;
        }
        .details h3 {
            margin: 10px 0 5px;
            font-size: 18px;
            color: #d81b60;
        }
        .details p {
            font-size: 14px;
            color: #444;
            margin: 2px 0;
        }
        .price {
            color: #e91e63;
            font-weight: bold;
            margin-top: 5px;
        }
        .actions {
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
        }
        .actions form {
            display: inline;
        }
        .actions button {
            background: #e91e63;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .actions button:hover {
            background: #c2185b;
        }
        
    </style>
</head>
<body>

    <?php include "header.php" ?>
    <h2>❤️ My Wishlist</h2>
    <?php if (empty($products)): ?>
        <p style="text-align:center;">Your wishlist is empty.</p>
    <?php else: ?>
    <div class="wishlist-container">
        <?php foreach ($products as $product): ?>
        <div class="card">
            <img src="admin\uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="details">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p>Brand: <?= htmlspecialchars($product['brand']) ?></p>
                <p class="price">₹<?= number_format($product['price'], 2) ?></p>
            </div>
            <div class="actions">
                <form action="remove_from_wishlist.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit">Remove</button>
                </form>
                <form action="move_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit">Move to Cart</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</body>
<?php include "footer.php" ?>
</html>
