<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}
include 'header.php';
// Handle filters
$category = $_GET['category'] ?? '';
$subcategory = $_GET['subcategory'] ?? '';

$query = "SELECT * FROM products";
$params = [];
$types = "";

if ($category && $subcategory) {
    $query .= " WHERE category = ? AND subcategory = ?";
    $params = [$category, $subcategory];
    $types = "ss";
} elseif ($category) {
    $query .= " WHERE category = ?";
    $params = [$category];
    $types = "s";
}
$query .= " ORDER BY id DESC";

// Prepare and execute query
$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>


<?php
$successMsg = '';
if (isset($_SESSION['product_update_success'])) {
    $successMsg = $_SESSION['product_update_success'];
    unset($_SESSION['product_update_success']);
}
?>
<?php 


$successMsg = '';
if (isset($_SESSION['product_add_success'])) {
    $successMsg = $_SESSION['product_add_success'];
    unset($_SESSION['product_add_success']);
}

?>

<?php
$deleteMsg = '';
if (isset($_SESSION['product_delete_success'])) {
    $deleteMsg = $_SESSION['product_delete_success'];
    unset($_SESSION['product_delete_success']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - View Products</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #e91e63;
        }

        .top-link, .filter-form {
            text-align: center;
            margin-bottom: 20px;
        }

        .top-link a {
            background: rgb(225, 98, 141);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .filter-form select {
            padding: 8px 12px;
            margin: 0 5px;
            border-radius: 5px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: #ffe4ec;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-details {
            margin-top: 10px;
            text-align: left;
        }

        .product-details h3 {
            font-size: 18px;
            color: #333;
            margin: 5px 0;
        }

        .product-details p {
            font-size: 14px;
            color: #555;
        }

        .price {
            color: #e91e63;
            font-weight: bold;
        }

        .actions a {
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 4px;
            margin-right: 5px;
        }

        .edit {
            background-color: rgb(225, 98, 141);
            color: white;
        }

        .delete {
            background-color: rgb(225, 98, 141);
            color: white;
        }

        .edit:hover {
            background: rgb(225, 98, 141);
        }

        .delete:hover {
            background: rgb(225, 98, 141);
        }
        .filter-form {
    text-align: center;
    margin-bottom: 30px;
}

.filter-form select {
    padding: 10px 15px;
    margin: 0 8px;
    border: 1px solid #e91e63;
    border-radius: 8px;
    font-size: 15px;
    background-color: #fff0f6;
    color: rgb(225, 98, 141);
    transition: border-color 0.3s ease;
}

.filter-form select:focus {
    outline: none;
    border-color: #ad1457;
}

.filter-form button {
    padding: 10px 18px;
    background-color: rgb(225, 98, 141);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    font-size: 15px;
    transition: background-color 0.3s ease;
    margin-left: 5px;
}

.filter-form button:hover {
    background-color: #c2185b;
}
.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #f06292;
    color: white;
    padding: 20px 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    z-index: 9999;
    font-weight: bold;
    font-family: 'Segoe UI', sans-serif;
    font-size: 18px;
    transition: opacity 0.5s ease;
    opacity: 1;
    animation: fadeIn 0.4s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translate(-50%, -60%); }
    to   { opacity: 1; transform: translate(-50%, -50%); }
}

    </style>
    <script>
        const subcategories = {
            "Skin Care": ["bodylotion", "cream&moisturizers", "facewash-scrubs","Lipbalm","serum","sunscreen","toner"],
        "Hair Care": ["conditioner","hairmask","oils","serum","Shampoo", "wax&gel", ],
        "Makeup": ["blush-contour", "eyeshedow", "foundation", "kajal-eyeliner","lipstick","nails-accessories","primers&compacts"],
        "Baby Care": ["lotion", "powder", "shampoos and oils","soaps and massageoils"],
        "Bath Shower": ["bodywash", "scrubs", "soaps"],
        "Fragrances": ["Attars", "cologne", "deos and roll-ons","eau-de-toilette","fragrance-sets","spray and mist"]
        
        };

        function updateSubcategories() {
            const category = document.getElementById('category').value;
            const subSelect = document.getElementById('subcategory');
            subSelect.innerHTML = '<option value="">--Select Subcategory--</option>';

            if (subcategories[category]) {
                subcategories[category].forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub;
                    opt.text = sub;
                    subSelect.appendChild(opt);
                });
            }
        }
    </script>
</head>
<body>
>

    <div class="filter-form">
        
    <div class="top-link">
        <a href="add_product.php">➕ Add New Product</a>
    </div>
        <form method="GET">
            <select id="category" name="category" onchange="updateSubcategories()" required>
                <option value="">--Select Category--</option>
                <?php
                $categories = ["Skin Care", "Hair Care", "Makeup", "Baby Care", "Bath & Shower", "Fragrances"];
                foreach ($categories as $cat) {
                    echo "<option value='$cat'" . ($cat == $category ? ' selected' : '') . ">$cat</option>";
                }
                ?>
            </select>

            <select id="subcategory" name="subcategory">
                <option value="">--Select Subcategory--</option>
            </select>
<!-- 
            <button type="submit">Filter</button> -->
                        <button type="submit" title="filter" style="background:none; border:none; cursor:pointer;">
            <img src="images\search.jpg.png" alt="filter" style="width:32px; height:32px;">
        </button>

        </form>
    </div>

    <script>
        // Pre-fill subcategory if already selected
        window.onload = function () {
            updateSubcategories();
            const selectedSub = "<?= $subcategory ?>";
            if (selectedSub) {
                document.getElementById("subcategory").value = selectedSub;
            }
        };
    </script>

    <h2>Manage Products <?= $category ? "→ $category" : "" ?> <?= $subcategory ? "→ $subcategory" : "" ?></h2>

    <div class="product-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                    <div class="product-details">
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                        <p><strong>Brand:</strong> <?= htmlspecialchars($row['brand']) ?></p>
                        <p><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?> → <?= htmlspecialchars($row['subcategory']) ?></p>
                        <p class="price">₹<?= number_format($row['price'], 2) ?></p>
                        <div class="actions">
                            <a class="edit" href="edit_product.php?id=<?= $row['id'] ?>">✏️ Edit</a>
                            <a class="delete" href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this product?')">🗑 Delete</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color:gray;">No products found.</p>
        <?php endif; ?>
    </div>
            <?php if (!empty($successMsg)): ?>
    <div id="popup-message" class="popup">
        <?= htmlspecialchars($successMsg, ENT_QUOTES) ?>
    </div>
    <script>
        setTimeout(() => {
            const popup = document.getElementById('popup-message');
            popup.style.opacity = '0';
            setTimeout(() => popup.remove(), 500);
        }, 2500);
    </script>
<?php endif; ?>



<?php if (!empty($successMsg)): ?>
    <div id="popup-message" class="popup">
        <?= htmlspecialchars($successMsg, ENT_QUOTES) ?>
    </div>
    <script>
        setTimeout(() => {
            const popup = document.getElementById('popup-message');
            popup.style.opacity = '0';
            setTimeout(() => popup.remove(), 500);
        }, 2500);
    </script>
<?php endif; ?>

<?php if (!empty($deleteMsg)): ?>
    <div id="popup-message" class="popup popup-delete">
        <?= htmlspecialchars($deleteMsg, ENT_QUOTES) ?>
    </div>
    <script>
        setTimeout(() => {
            const popup = document.getElementById('popup-message');
            popup.style.opacity = '0';
            setTimeout(() => popup.remove(), 500);
        }, 2500);
    </script>
<?php endif; ?>

</body>
<?php
include 'footer.php';
?>
</html>