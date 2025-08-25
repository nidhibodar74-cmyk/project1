<?php
include 'db.php';
session_start();

if (!isset($_GET['cat'])) {
    echo "<p style='color:red;'>No category selected.</p>";
    exit();
}

$category = $_GET['cat'];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($category) ?> - Subcategories</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .header {
            background: #e91e63;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
        }
        .subcategories {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 30px;
            gap: 20px;
        }
        .sub-box {
            width: 200px;
            height: 100px;
            background: #ffe4ec;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            box-shadow: 0 2px 5px #ccc;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
        }
        .sub-box:hover {
            background: #f8bbd0;
        }
    </style>
</head>
<body>
    <?php include "header.php" ?>
    <div class="header">
        <?= htmlspecialchars($category) ?> - Subcategories
    </div>

    <div class="subcategories">
        <?php
        $stmt = $conn->prepare("SELECT name FROM subcategories WHERE category = ?");
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo "<p>No subcategories found for this category.</p>";
        } else {
            while ($row = $result->fetch_assoc()) {
                echo "<a class='sub-box' href='product.php?cat=" . urlencode($category) . "&sub=" . urlencode($row['name']) . "'>" . htmlspecialchars($row['name']) . "</a>";
            }
        }
        ?>
    </div>
</body>
<?php include "footer.php" ?>
</html>
