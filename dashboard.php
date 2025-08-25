<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Beauty Emporium - User Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f5;
        }
        .header {
            background:rgb(225, 98, 141);
            color: white;
            padding: 10px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .logo img {
            height: 80px;
            margin-right: 10px;
        }
        .user-info {
            text-align: right;
        }
        .user-info span {
            display: block;
            font-size: 14px;
        }
        .user-actions a {
            color: white;
            margin-left: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .categories {
            padding: 30px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }
        .category-box {
            width: 180px;
            height: 200px;
            background: #ffe4ec;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 0 10px #aaa;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
        }
        .category-box:hover {
            background:rgb(235, 141, 174);
        }
        .category-box {
    width: 220px;
    height: 220px;
    background: #ffe4ec;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding: 20px 15px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 18px;
    text-decoration: none;
    color: #333;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: 0.3s ease;
    text-align: center;
}

.category-box:hover {
    background: linear-gradient(135deg, #f8b7d1, #f06ea9);
    color: white;
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(240, 110, 169, 0.4);
}

.category-box img {
    width: 180px;
    height: 150px;
    border-radius: 15px;
    object-fit: cover;
    border: 3px solid #e1628d;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    margin-bottom: 12px;
    background-color: white;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category-box img:hover {
    transform: scale(1.08);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
}



    </style>
</head>
<body>

<?php include "header.php"; ?>

<h2 style="text-align:center; margin-top: 20px;">Shop by Category</h2>

<div class="categories">
    <a class="category-box" href="subcategories.php?cat=Skin Care">
        <img src="images\skincare\skincare.jpg" alt="Skin Care">
        Skin Care
    </a>
    <a class="category-box" href="subcategories.php?cat=Hair Care">
        <img src="images\hairCare\haircare.jpg" alt="Hair Care">
        Hair Care
    </a>
    <a class="category-box" href="subcategories.php?cat=Makeup">
        <img src="images\makeup\makeup.jpg" alt="Makeup">
        Makeup
    </a>
    <a class="category-box" href="subcategories.php?cat=Baby Care">
        <img src="images\Baby Care\babycare.jpg" alt="Baby Care">
        Baby Care
    </a>
    <a class="category-box" href="subcategories.php?cat=Bath Shower">
        <img src="images\bath & shower\bath.jpg" alt="Bath & Shower">
        Bath & Shower
    </a>
    <a class="category-box" href="subcategories.php?cat=Fragrances">
        <img src="images\Fragrance&Deos\fragrance.jpg" alt="Fragrances">
        Fragrances
    </a>
</div>

</body>
</html>
