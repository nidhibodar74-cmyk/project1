<?php
include 'db.php';
session_start();

$email = $_COOKIE['user_email'] ?? '';
$pass = $_COOKIE['user_pass'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_id'] = $user['id'];

        if (isset($_POST['remember'])) {
            setcookie("user_email", $email, time() + (86400 * 7));
            setcookie("user_pass", $pass, time() + (86400 * 7));
        } else {
            setcookie("user_email", "", time() - 3600);
            setcookie("user_pass", "", time() - 3600);
        }

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Beauty Emporium</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .form-box {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: #fff0f5;
            border: 2px solid #f8bbd0;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(233, 30, 99, 0.1);
            font-family: 'Segoe UI', sans-serif;
        }
        .form-box h2 {
            color: #e91e63;
            text-align: center;
        }
        .form-box input[type="email"],
        .form-box input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            margin-bottom: 5px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        .form-box button {
            width: 100%;
            padding: 12px;
            background-color: #e91e63;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 15px;
        }
        .form-box button:hover {
            background-color: #d81b60;
        }
        .form-box label {
            font-size: 14px;
            color: #333;
        }
        .form-box p {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .form-box a {
            color: #e91e63;
            text-decoration: none;
        }
        .form-box a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<div class='error-message'>$error</div>"; ?>
        <form id="loginForm" method="POST" novalidate onsubmit="return validateForm()">
            <input type="email" name="email" id="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>
            <div id="emailError" class="error-message" style="display:none;">Please enter a valid email.</div>

            <input type="password" name="password" id="password" placeholder="Password" value="<?= htmlspecialchars($pass) ?>" required>
            <div id="passError" class="error-message" style="display:none;">Password must be at least 6 characters.</div>

            <label><input type="checkbox" onclick="togglePassword()">Show_Password</label><br><br>
            <label><input type="checkbox" name="remember" <?= isset($_COOKIE['user_email']) ? 'checked' : '' ?>> Remember Me</label>

            <button type="submit">Login</button>
        </form>

        <p><a href="forgot_password.php">Forgot Password?</a></p>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            input.type = input.type === "password" ? "text" : "password";
        }

        function validateForm() {
            let valid = true;

            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value.trim();
            const emailError = document.getElementById("emailError");
            const passError = document.getElementById("passError");

            emailError.style.display = "none";
            passError.style.display = "none";

            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

            if (!emailPattern.test(email)) {
                emailError.style.display = "block";
                valid = false;
            }

            if (password.length < 6) {
                passError.style.display = "block";
                valid = false;
            }

            return valid;
        }
    </script>
</body>
</html>
