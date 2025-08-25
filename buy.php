<?php
include 'db.php';
session_start();

$product_id = $_GET['product_id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { font-family: Arial; background: #fff0f6; padding: 30px; }
        .form-container {
            max-width: 500px; margin: auto; background: white; padding: 30px;
            border-radius: 10px; box-shadow: 0 0 10px #ccc;
        }
        h2 { text-align: center; color: #e91e63; }
        label { font-weight: bold; margin-top: 10px; display: block; }
        input, textarea {
            width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #e91e63; color: white; border: none; margin-top: 20px;
            padding: 10px 20px; border-radius: 6px; cursor: pointer;
        }
        button:hover { background: #c2185b; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Billing Details</h2>
        <form method="POST" action="place_order.php">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="hidden" name="price" value="<?= $product['price'] ?>">

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone</label>
            <input type="text" name="phone" required>

            <label>Address</label>
            <textarea name="address" required></textarea>

            <label>Quantity</label>
            <input type="number" name="quantity" value="1" min="1" required>

            <button type="submit">Place Order</button>
        </form>
    </div>
</body>
</html>
