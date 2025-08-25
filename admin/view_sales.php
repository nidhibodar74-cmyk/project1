<?php
include 'header.php';
include '../db.php';

// Fetch all orders
$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
?>
<style>
    .table {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(214, 51, 132, 0.2);
    padding:20px;
}

.table th, .table td {
    padding: 12px;
    border: 1px solid #f3c2d3;
}
.title{
     background: rgb(225, 98, 141);
            color: white;
            padding: 10px 20px;
            /* margin:10px; */
            font-size: 30px;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            border-radius: 5px;
}

</style>
<div class="dashboard-container">
    <div class="title">Sales Report</div>
    <table class="table table-bordered" style="width: 100%; background: #fff; border-collapse: collapse;">
        <thead style="background: rgb(225, 98, 141);; color: #fff;">
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Quantity</th>
                <th>Total (₹)</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr style="text-align: center;">
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['address'])) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td>₹<?= $row['total'] ?></td>
                    <td><?= date("d-m-Y H:i", strtotime($row['order_date'])) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">No orders found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
