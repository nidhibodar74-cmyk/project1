<?php
include 'db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['step'] === 'verify_email') {
    $email = trim($_POST['email']);
    $_SESSION['reset_email'] = $email;

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $_SESSION['allow_reset'] = true;
    } else {
        $error = "Email not found.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['step'] === 'reset_password') {
    if (isset($_SESSION['allow_reset']) && $_SESSION['allow_reset']) {
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        if ($new !== $confirm) {
            $error = "Passwords do not match.";
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $email = $_SESSION['reset_email'];
            $conn->query("UPDATE users SET password='$hashed' WHERE email='$email'");

            unset($_SESSION['reset_email']);
            unset($_SESSION['allow_reset']);
            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles.css">
    <title>Forgot Password</title>
</head>
<body>
    <div class="form-box">
        <h2>Forgot Password</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <?php if (!isset($_SESSION['allow_reset'])): ?>
        <!-- Step 1: Enter email -->
        <form method="POST">
            <input type="hidden" name="step" value="verify_email">
            <input type="email" name="email" placeholder="Enter your email" required><br>
            <button type="submit">Verify Email</button>
        </form>
        <?php else: ?>
        <!-- Step 2: Enter new password -->
        <form method="POST">
            <input type="hidden" name="step" value="reset_password">
            <input type="password" name="new_password" placeholder="New Password" required><br>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required><br>
            <button type="submit">Set New Password</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
