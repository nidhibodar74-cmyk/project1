<?php
session_start();
include 'db.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo "<p style='text-align:center; color:red;'>Cart is empty. <a href='index.php'>Go Shopping</a></p>";
    exit();
}

$productIds = array_keys($cart);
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

$total = 0;
foreach ($products as $product) {
    $total += $product['price'] * $cart[$product['id']];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Beauty Emporium</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fffafc;
            padding: 20px;
        }
        h2 {
            color: #d81b60;
            text-align: center;
        }
        .checkout-container {
            max-width: 800px;
            margin: 30px auto;
            background: #ffe4ec;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
        }
        .billing-form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #d81b60;
        }
        .billing-form input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .bill-summary {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        .bill-summary table {
            width: 100%;
            border-collapse: collapse;
        }
        .bill-summary th, .bill-summary td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .total {
            text-align: right;
            font-weight: bold;
            font-size: 18px;
            color: #e91e63;
        }
        .btn-group {
            text-align: center;
            margin-top: 25px;
        }
        .btn-group button {
            background-color: #e91e63;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            margin: 10px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-group button:hover {
            background-color: #c2185b;
        }
    </style>
</head>
<body>
    <?php include "header.php"?>

<h2>🧾 Checkout & Billing</h2>

<div class="checkout-container">
    <form class="billing-form" id="billForm">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" required>

        <label>Delivery Address</label>
        <input type="text" name="address" required>

        <div class="bill-summary">
            <h3>Order Summary</h3>
            <table>
                <tr>
                    <th>Product</th>
                    <th>Brand</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['brand']) ?></td>
                        <td><?= $cart[$product['id']] ?></td>
                        <td>₹<?= number_format($product['price'] * $cart[$product['id']], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <p class="total">Total: ₹<?= number_format($total, 2) ?></p>
        </div>

        <div class="btn-group">
            <button type="button" onclick="window.print()">🖨 Print Bill</button>
            <button type="submit" onclick="return confirm('Order Placed Successfully!')">✅ Confirm Order</button>
        </div>
    </form>
</div>

</body>
<?php include "footer.php"?>
</html>
