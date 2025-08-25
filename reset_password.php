<?php include 'db.php';

$token = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newpass = password_hash($_POST['newpass'], PASSWORD_DEFAULT);
    $conn->query("UPDATE users SET password='$newpass', reset_token=NULL WHERE reset_token='$token'");
    echo "Password reset successful! <a href='login.php'>Login</a>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles.css">
    <title>Reset Password</title>
</head>
<body>
    <div class="form-box">
        <h2>Reset Password</h2>
        <form method="POST">
            <input type="password" name="newpass" placeholder="New Password" required><br>
            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html>
