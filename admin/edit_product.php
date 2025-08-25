<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

include 'header.php';

$id = $_GET['id'] ?? 0;

// Fetch product info
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];

    if (!empty($_FILES['image']['name'])) {
        $img = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $img);
        $stmt = $conn->prepare("UPDATE products SET name=?, brand=?, price=?, category=?, subcategory=?, image=? WHERE id=?");
        $stmt->bind_param("ssdsssi", $name, $brand, $price, $category, $subcategory, $img, $id);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, brand=?, price=?, category=?, subcategory=? WHERE id=?");
        $stmt->bind_param("ssdssi", $name, $brand, $price, $category, $subcategory, $id);
    }
    $stmt->execute();
    $_SESSION['product_update_success'] = "Product updated successfully!";
header("Location: view_product.php");
exit();

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #e91e63;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: rgb(225, 98, 141);
            color: white;
            padding: 10px 20px;
            border: none;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #c2185b;
        }
    </style>
    <script>
        function updateSubcategories() {
            const subcategoryMap = {
                "Skin Care": ["bodylotion", "cream&moisturizers", "facewash-scrubs", "Lipbalm", "serum", "sunscreen", "toner"],
                "Hair Care": ["conditioner", "hairmask", "oils", "serum", "Shampoo", "wax&gel"],
                "Makeup": ["blush-contour", "eyeshedow", "foundation", "kajal-eyeliner", "lipstick", "nails-accessories", "primers&compacts"],
                "Baby Care": ["lotion", "powder", "shampoos&oils", "soaps&massageoils"],
                "Bath Shower": ["bodywash", "scrubs", "soaps"],
                "Fragrances": ["Attars", "cologne", "deos&roll-ons", "eau-de-toilette", "fragrance-sets", "spray&mist"]
            };

            const category = document.getElementById('category').value;
            const subcategorySelect = document.getElementById('subcategory');
            subcategorySelect.innerHTML = '<option value="">--Select Subcategory--</option>';

            if (subcategoryMap[category]) {
                subcategoryMap[category].forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub;
                    option.textContent = sub;
                    subcategorySelect.appendChild(option);
                });
            }

            // Set previous subcategory value if present
            const previous = "<?= $product['subcategory'] ?>";
            if (previous) {
                subcategorySelect.value = previous;
            }
        }

        window.onload = updateSubcategories;
    </script>
</head>
<body>
<div class="form-container">
    <h2>Edit Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <label>Brand</label>
        <input type="text" name="brand" value="<?= htmlspecialchars($product['brand']) ?>" required>

        <label>Price (₹)</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

        <label>Category</label>
        <select name="category" id="category" onchange="updateSubcategories()" required>
            <option value="">--Select Category--</option>
            <?php
            $categories = ["Skin Care", "Hair Care", "Makeup", "Baby Care", "Bath Shower", "Fragrances"];
            foreach ($categories as $cat) {
                $selected = ($product['category'] == $cat) ? "selected" : "";
                echo "<option value='$cat' $selected>$cat</option>";
            }
            ?>
        </select>

        <label>Subcategory</label>
        <select name="subcategory" id="subcategory" required>
            <option value="">--Select Category--</option>
            <!-- Options are populated by JS -->
        </select>

        <label>Product Image (Upload to replace)</label>
        <input type="file" name="image">
        <p><small>Current Image:</small> <br>
            <img src="uploads/<?= htmlspecialchars($product['image']) ?>" width="100" height="100">
        </p>

        <button type="submit">Update Product</button>
    </form>
</div>
</body>
<?php include "footer.php"; ?>
</html>
