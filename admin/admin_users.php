<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Pagination settings
$limit = 5;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search handling
$search = $_GET['search'] ?? '';
$search_sql = $search ? "WHERE name LIKE '%$search%' OR email LIKE '%$search%'" : "";

// Count total users (for pagination)
$total_result = $conn->query("SELECT COUNT(*) AS total FROM users $search_sql");
$total_users = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_users / $limit);

// Fetch users for current page
$users = $conn->query("SELECT id, name, email, role FROM users $search_sql LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fff0f5;
            margin: 0;
        }
        .header {
            background-color: rgb(225, 98, 141);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .container {
            padding: 40px;
            
        }
        h3 {
            color: #e91e63;
        }
        form.search-bar {
            text-align: right;
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 8px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            padding: 8px 14px;
            background-color: rgb(225, 98, 141);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #f8a1bb;
        }
        a.btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .edit { background-color: rgb(225, 98, 141); }
        .delete { background-color: rgb(225, 98, 141); }

        .pagination {
            margin-top: 25px;
            text-align: center;
        }
        .pagination a {
            margin: 0 5px;
            padding: 8px 12px;
            background-color: rgb(225, 98, 141);
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .pagination .current {
            background-color: #f8a1bb;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php include "header.php"?>
<!-- <div class="header">
    <h2>Manage Users</h2>
    <a href="admin_dashboard.php" style="color: white;">← Back to Dashboard</a>
</div> -->

<div class="container">
    <div style="text-align: right; margin-bottom: 10px;">
    <a href="export_users.php" style="padding: 8px 14px; background-color:rgb(220, 83, 156); color: white; border-radius: 5px; text-decoration: none;">⬇ Export to Excel</a>
</div>

    <h3>Registered Users</h3>
    

    <form method="get" class="search-bar">
        <input type="text" name="search" placeholder="Search name or email" value="<?= htmlspecialchars($search) ?>">
        <input type="submit" value="Search">
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php if ($users->num_rows > 0): ?>
            <?php while($row = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= $row['role'] ?></td>
                    <td>
                        <a class="btn edit" href="edit_users.php?id=<?= $row['id'] ?>">Edit</a>
                        <a class="btn delete" href="delete_users.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No users found.</td></tr>
        <?php endif; ?>
    </table>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a class="<?= $i == $page ? 'current' : '' ?>" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</div>

</body>
<?php include "footer.php"?>

</html>
