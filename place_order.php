<?php
// place_order.php
include 'db.php';
session_start();

if (!isset($_GET['product_id']) || !isset($_GET['price'])) {
    echo "<script>alert('Invalid product. Redirecting...'); window.location='dashboard.php';</script>";
    exit();
}

$product_id = $_GET['product_id'];
$price = $_GET['price'];

// Show billing form
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
?>
<!DOCTYPE html>
<html>
<head>

    <title>Place Order</title>
    <style>
        body { font-family: Arial; background: #fff0f5; padding: 30px; }
        form {
            max-width: 500px; margin: auto; background: white;
            padding: 30px; border-radius: 10px; box-shadow: 0 0 10px pink;
        }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea {
            width: 100%; padding: 8px; margin-top: 5px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            background: #e91e63; color: white; border: none;
            padding: 10px 20px; margin-top: 20px; border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #c2185b; }
    </style>
</head>
<body>
    <?php include "header.php" ?>
    <form method="POST" action="place_order.php?product_id=<?= $product_id ?>&price=<?= $price ?>">
        <h2 style="color:#e91e63;">Billing Information</h2>
        <input type="hidden" name="product_id" value="<?= $product_id ?>">
        <input type="hidden" name="price" value="<?= $price ?>">

        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Address</label>
        <textarea name="address" required></textarea>

        <label>Quantity</label>
        <input type="number" name="quantity" value="1" min="1" required>

        <button type="submit">Place Order</button>
    </form>
</body>
<?php include "footer.php" ?>
</html>

<?php
} else {
    // POST request - process order
    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $total = $price * $quantity;

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address,quantity, total) VALUES (?, ?, ?,?, ?)");
    $stmt->bind_param("sssid", $customer_name, $phone, $address,$quantity, $total);

    if ($stmt->execute()) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            
            <title>Order Confirmation</title>
            <style>
                body { font-family: 'Segoe UI', sans-serif; background: #fff8fb; padding: 50px; text-align: center; }
                .bill {
                    background: white; display: inline-block; padding: 30px; border-radius: 10px;
                    box-shadow: 0 0 10px rgba(255, 105, 180, 0.3); text-align: left; max-width: 500px;
                }
                h2 { color: #e91e63; }
                .bill p { margin: 10px 0; font-size: 16px; }
                .total { font-size: 18px; font-weight: bold; color: #d81b60; }
                button {
                    background: #e91e63; color: white; border: none; padding: 10px 20px;
                    margin-top: 20px; border-radius: 5px; cursor: pointer;
                }
                button:hover { background: #c2185b; }
            </style>
            <script>
                function printBill() {
                    window.print();
                }
                setTimeout(function() {
                    window.location = 'order_success.php';
                }, 7000); // 7-second redirect
            </script>
        </head>
        <body>
            <?php include "header.php" ?>
            
            <div class="bill">
                <h2>🎉 Order Placed Successfully!</h2>
                <p><strong>Customer:</strong> <?= htmlspecialchars($customer_name) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
                <p><strong>Address:</strong> <?= nl2br(htmlspecialchars($address)) ?></p>
                <p><strong>Quantity:</strong> <?= htmlspecialchars($quantity) ?></p>
                <p class="total">Total: ₹<?= number_format($total, 2) ?></p>
                <button onclick="printBill()">🖨️ Print Bill</button>
            </div>
            <p style="color:gray; margin-top:20px;">Redirecting to Thank You page...</p>
        </body>
        
        </html>
        <?php include "footer.php" ?>
        <?php
    } else {
        echo "<script>alert('Failed to place order.'); window.history.back();</script>";
    }
}
?>
