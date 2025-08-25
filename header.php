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
        .icon {
            font-size: 20px;
            margin-left: 15px;
            cursor: pointer;
        }
        .categories {
            padding: 30px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .category-box {
            width: 180px;
            height: 180px;
            background: #ffe4ec;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 0 10px #aaa;
            text-decoration: none;
            color: #333;
        }
        .category-box:hover {
            background:rgb(235, 141, 174);
        }
        .actions {
            margin-top: 8px;
        }
        .actions button {
            background: #d64a79;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            margin: 5px;
            cursor: pointer;
        }
        .actions button:hover {
            background:rgb(227, 29, 108);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="images\logo5.png" alt="Logo" >
            Beauty Emporium
        </div>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['user'] ?? 'Guest'); ?></span>
            <span><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></span>
            <div class="user-actions">
                <!-- <div class="actions"> -->
            <a href="feedback.php" title="Feedback" style="margin-left: 15px;">
    <img src="images/feed2.png" alt="Feedback" style="width:55px; height:55px; vertical-align:middle;">
</a>

            <a href="dashboard.php" title="Dashboard" style="margin-left: 15px;">
    <img src="images/h1.png" alt="Dashboard" style="width:65px; height:65px; vertical-align:middle;">
</a>



    <a href="cart.php" title="Cart" style="margin-left: 15px;">
    <img src="images/cart1.png" alt="Cart" style="width:50px; height:50px; vertical-align:middle;">
</a>
<a href="wishlist.php" title="Wishlist" style="margin-left: 10px;">
    <img src="images/heart1.png" alt="Wishlist" style="width:40px; height:40px; vertical-align:middle;">
</a>

    
<!-- </div> -->
                <a href="update_profile.php">Update Profile</a>
                <a href="logout.php">Logout</a>
                <!-- <a href="cart.php" class="icon" title="Cart">🛒</a> -->
                <!-- <a href="wishlist.php" class="icon" title="Wishlist">❤️</a> -->
                 



            </div>
        </div>
    </div>
    </body>
