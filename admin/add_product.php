<?php
include 'db.php';
session_start();

// Check admin login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
    
}
 include 'header.php';


// Handle product insert
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];

    // Create image folder structure
    $targetDir = "uploads/" . $category . "/" . $subcategory . "/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $path = $targetDir . basename($img);

    if (move_uploaded_file($tmp, $path)) {
        $relativePath = $category . "/" . $subcategory . "/" . basename($img);

        $stmt = $conn->prepare("INSERT INTO products (name, brand, price, category, subcategory, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsss", $name, $brand, $price, $category, $subcategory, $relativePath);

        if ($stmt->execute()) {
            $_SESSION['product_add_success'] = "Product added successfully!";
            header("Location: view_product.php");
            exit();

            exit();
        } else {
            $msg = "Failed to add product.";
        }
    } else {
        $msg = "Image upload failed.";
    }
}
?>

<?php


?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Admin</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            text-align: center;
            color: #e91e63;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #e91e63;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #c2185b;
        }
        .message {
            color: green;
            text-align: center;
            margin-top: 10px;
        }
        

    </style>
    <script>
        function updateSubcategories() {
            const subcategoryMap = {
                "Skin Care": ["bodylotion", "cream&moisturizers", "facewash-scrubs", "Lipbalm", "serum", "sunscreen", "toner"],
                "Hair Care": ["conditioner", "hairmask", "oils", "serum", "Shampoo", "wax&gel"],
                "Makeup": ["blush-contour", "eyeshedow", "foundation", "kajal-eyeliner", "lipstick", "nails-accessories", "primers&compacts"],
                "Baby Care": ["lotion", "powder", "shampoos and oils", "soaps and massageoils"],
                "Bath Shower": ["bodywash", "scrubs", "soaps"],
                "Fragrances": ["Attars", "cologne", "deos and roll-ons", "eau-de-toilette", "fragrance-sets", "spray and mist"]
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
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Add New Product</h2>
    <?php if (!empty($msg)) echo "<p class='message'>$msg</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Brand</label>
        <input type="text" name="brand" required>

        <label>Price (₹)</label>
        <input type="number" name="price" step="0.01" required>

        <label>Category</label>
        <select name="category" id="category" onchange="updateSubcategories()" required>
            <option value="">--Select Category--</option>
            <option value="Skin Care">Skin Care</option>
            <option value="Hair Care">Hair Care</option>
            <option value="Makeup">Makeup</option>
            <option value="Baby Care">Baby Care</option>
            <option value="Bath Shower">Bath Shower</option>
            <option value="Fragrances">Fragrances</option>
        </select>

        <label>Subcategory</label>
        <select name="subcategory" id="subcategory" required>
            <option value="">--Select Subcategory--</option>
        </select>

        <label>Product Image</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit">Add Product</button>
    </form>
</div>


</body>
</html>
<?php include 'footer.php'; ?>

