<?php session_start(); if (!isset($_SESSION['user'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-box">
        <h2>Welcome, <?= $_SESSION['user'] ?>!</h2>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
