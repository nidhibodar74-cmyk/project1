<?php
include 'db.php';
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($pass !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->bind_param("sss", $name, $email, $hashed);

        if ($stmt->execute()) {
            header("Location: admin_login.php");
            exit();
        } else {
            $error = "Email already exists.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Register - Beauty Emporium</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: url('images/b1.jpg') no-repeat center center fixed;
            background-size: cover;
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
        .error, .client-error {
            color: red;
            text-align: center;
            margin: 10px 0;
        }
        .client-error {
            display: none;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Admin Registration</h2>
        <?php if ($error) echo "<div class='error'>$error</div>"; ?>
        
        <form method="POST" onsubmit="return validateForm();">
            <input type="text" name="name" id="name" placeholder="Full Name" required>
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
            
            <div id="clientError" class="client-error"></div>
            
            <button type="submit">Register as Admin</button>
        </form>
        <p>Already registered? <a href="admin_login.php">Login here</a></p>
    </div>

    <script>
        function validateForm() {
            const email = document.getElementById("email").value.trim();
            const pass = document.getElementById("password").value;
            const confirm = document.getElementById("confirm_password").value;
            const errorBox = document.getElementById("clientError");

            errorBox.style.display = "none";
            errorBox.innerText = "";

            const emailRegex = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

            if (!emailRegex.test(email)) {
                errorBox.innerText = "Please enter a valid email.";
            } else if (pass.length < 6) {
                errorBox.innerText = "Password must be at least 6 characters.";
            } else if (pass !== confirm) {
                errorBox.innerText = "Passwords do not match.";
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
