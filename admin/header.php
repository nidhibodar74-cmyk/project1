<!-- admin_header.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Beauty Emporium Admin Panel</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #fef5f8;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgb(225, 98, 141);
            padding: 15px 30px;
            color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .admin-logo-container {
            display: flex;
            align-items: center;
        }

        .admin-logo-container img.logo {
            height: 60px;
            margin-right: 15px;
        }

        .admin-title {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-size: 16px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #ffdde7;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 15px;
            }

            .nav-links {
                margin-top: 10px;
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-links a {
                margin-left: 0;
            }
        }
        .table {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(214, 51, 132, 0.2);
}

.table th, .table td {
    padding: 12px;
    border: 1px solid #f3c2d3;
}

    </style>
</head>
<body>

<div class="admin-header">
    <div class="admin-logo-container">
        <img src="images/logo5.png" alt="Beauty Emporium" class="logo">
        <div class="admin-title">Beauty Emporium Admin</div>
    </div>

    <div class="nav-links">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="view_product.php">View Products</a>
        <a href="admin_login.php">Logout</a>
    </div>
</div>
