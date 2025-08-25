<?php
include 'db.php';
session_start();

$email = $_COOKIE['admin_email'] ?? '';
$pass = $_COOKIE['admin_pass'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if ($user && $user['role'] === 'admin' && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if (isset($_POST['remember'])) {
            setcookie("admin_email", $email, time() + (86400 * 7));
            setcookie("admin_pass", $pass, time() + (86400 * 7));
        } else {
            setcookie("admin_email", "", time() - 3600);
            setcookie("admin_pass", "", time() - 3600);
        }

        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Only admin users can log in here.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Beauty Emporium</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: url('images/b1.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
        }

        .form-box {
            width: 400px;
            background: #fff0f5;
            margin: 80px auto;
            padding: 30px;
            border: 2px solid #f8bbd0;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(233, 30, 99, 0.2);
        }

        .form-box h2 {
            text-align: center;
            color: #e91e63;
        }

        .form-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .form-box button {
            width: 100%;
            padding: 12px;
            background-color: #e91e63;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .form-box button:hover {
            background-color: #d81b60;
        }

        .form-box a {
            text-decoration: none;
            color: #e91e63;
        }

        .form-box a:hover {
            text-decoration: underline;
        }

        .form-box p {
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

        .client-error {
            color: red;
            text-align: center;
            margin-top: 5px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Admin Login</h2>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

        <form method="POST" onsubmit="return validateForm();">
            <input type="email" name="email" id="email" placeholder="Admin Email" value="<?= htmlspecialchars($email) ?>" required>
            <input type="password" name="password" id="password" placeholder="Password" value="<?= htmlspecialchars($pass) ?>" required>
            
            <input type="checkbox" onclick="togglePassword()"> Show Password<br><br>
            <label><input type="checkbox" name="remember" <?= isset($_COOKIE['admin_email']) ? 'checked' : '' ?>> Remember Me</label>

            <div id="clientError" class="client-error"></div>

            <button type="submit">Login as Admin</button>
        </form>

        <p><a href="admin_register.php">Register as Admin</a></p>
    </div>

    <script>
        function togglePassword() {
            var input = document.getElementById("password");
            input.type = input.type === "password" ? "text" : "password";
        }

        function validateForm() {
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const errorBox = document.getElementById("clientError");

            errorBox.style.display = "none";
            errorBox.innerText = "";

            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

            if (!emailPattern.test(email)) {
                errorBox.innerText = "Please enter a valid email address.";
            } else if (password.length < 6) {
                errorBox.innerText = "Password must be at least 6 characters.";
            }

            if (errorBox.innerText !== "") {
                errorBox.style.display = "block";
                return false;
            }

            return true;
        }
    </script>
</body>
</html>
