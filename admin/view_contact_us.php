<?php
include 'db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Handle delete request
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $conn->query("DELETE FROM contact_us WHERE id = $delete_id");
    header("Location: view_contact_us.php");
    exit();
}

$result = $conn->query("SELECT * FROM contact_us ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Contact Messages</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f5;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 40px auto;
            width: 90%;
            max-width: 1000px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.3);
        }
        h2 {
            text-align: center;
            color: #d63384;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #eee;
            text-align: left;
        }
        th {
            background-color: #f8d7da;
            color: #721c24;
        }
        tr:nth-child(even) {
            background-color: #fff5f7;
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
 <?php include "header.php"?>
<div class="container">
    
    <h2>Contact Messages</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['subject']); ?></td>
                    <td><?= nl2br(htmlspecialchars($row['message'])); ?></td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <a href="?delete=<?= $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this message?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#dc3545;">No messages found.</p>
    <?php endif; ?>
</div>
 <?php include "footer.php"?>
</body>
</html>
