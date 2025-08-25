<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Orders</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #fce4ec;
            color: #333;
        }

        .page-header {
            background-color:rgb(225, 101, 142);
            color: white;
            padding: 30px 40px;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .orders-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .order-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(233, 30, 99, 0.1);
            transition: all 0.3s ease-in-out;
            border-top: 5px solid #ec407a;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(233, 30, 99, 0.2);
        }

        .order-card h3 {
            margin-top: 0;
            color: #e91e63;
            font-size: 22px;
        }

        .order-details p {
            margin: 8px 0;
            line-height: 1.5;
        }

        .order-details strong {
            color: #444;
        }

        .total {
            color: #c2185b;
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }

        .no-orders {
            text-align: center;
            font-size: 20px;
            color: #999;
            margin-top: 100px;
        }

        @media screen and (max-width: 600px) {
            .orders-container {
                grid-template-columns: 1fr;
                padding: 10px;
            }

            .order-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<?php include "header.php"; ?></br>

<div class="page-header">
    📦 Admin - Customer Orders
</div>

<?php if ($result->num_rows > 0): ?>
    <div class="orders-container">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="order-card">
                <h3>Order #<?= $row['id'] ?></h3>
                <div class="order-details">
                    <p><strong>Name:</strong> <?= htmlspecialchars($row['customer_name']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
                    <p><strong>Address:</strong><br><?= nl2br(htmlspecialchars($row['address'])) ?></p>
                    <p><strong>Quantity:</strong> <?= htmlspecialchars($row['quantity']) ?></p>
                    <p class="total">Total: ₹<?= number_format($row['total'], 2) ?></p>
                    <p><strong>Date:</strong> <?= date("d M Y, h:i A", strtotime($row['order_date'])) ?></p>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="no-orders">No orders have been placed yet.</div>
<?php endif; ?>

<?php include "footer.php"; ?>

</body>
</html>
