<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db.php';
// session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Count totals
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];
$totalSales = $conn->query("SELECT SUM(total) FROM orders")->fetch_row()[0];

$totalemail = $conn->query("SELECT COUNT(*) FROM feedback")->fetch_row()[0];
$totalname = $conn->query("SELECT COUNT(*) FROM contact_us")->fetch_row()[0];
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Beauty Emporium</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f5;
        }
        .header {
            background-color: rgb(225, 98, 141);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            margin: 0;
        }
        .admin-info {
            font-size: 14px;
        }
        .container {
            padding: 40px;
            text-align: center;
        }
        .dashboard-links a {
            display: inline-block;
            height: 90px;
            margin: 20px;
            padding: 20px 30px;
            background: #ffe4ec;
            color: #333;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            box-shadow: 0 0 10px #ccc;
            transition: background 0.3s;
        }
        .dashboard-links a:hover {
            background: #f8a1bb;
        }
    </style>
</head>
<body>
        <?php include 'header.php'?>
    <div class="header">
        <h2>Admin Dashboard</h2>
        <div class="admin-info">
            Logged in as: <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
            <!-- <a href="logout.php" style="color: white; text-decoration: underline;">Logout</a> -->
        </div>
    </div>

    <div class="container">
        <p>Welcome Admin, <?= htmlspecialchars($_SESSION['user']) ?>. Choose an action below:</p>

        <div class="dashboard-links">
            
                
            </a>
            <a href="view_product.php">📦 View Products
                <p><?= $totalProducts ?></p>
            </a>
                
            </a>
            <a href="admin_users.php">👤 Manage Users
                <p><?= $totalUsers ?></p>
            </a>
            <a href="orders.php">🧾 View Orders
                
                <p><?= $totalOrders ?></p>
            </a>
            
            </a>
            <a href="view_sales.php">📩 View sale
                <p>₹<?= $totalSales ?? 0 ?></p>
            </a><br>

            <a href="view_contact_us.php">📩 View Message
                <p><?= $totalname ?></p></a>
             <!-- <a href="add_product.php">➕ Add Product    -->
            <a href="admin_feedback.php">💬 View Feedback
                <p><?= $totalemail ?></p></a>
            
            
        </div>
    </div>

</body>
</html>
