<?php include 'db.php'; session_start();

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
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param("sss", $name, $email, $hashed);
        if ($stmt->execute()) {
            header("Location: login.php");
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
    <title>Register - Beauty Emporium</title>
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
        .form-box input {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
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
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Register</h2>
        <?php if (!empty($error)) echo "<div class='error-message'>$error</div>"; ?>

        <form id="registerForm" method="POST" onsubmit="return validateForm()">
            <input type="text" name="name" id="name" placeholder="Full Name" required>
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>

            <div id="clientError" class="error-message" style="display:none;"></div>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>

    <script>
        function validateForm() {
            const name = document.getElementById("name").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const confirm = document.getElementById("confirm_password").value;
            const errorBox = document.getElementById("clientError");

            errorBox.style.display = "none";
            errorBox.innerText = "";

            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

            if (name.length < 3) {
                errorBox.innerText = "Name must be at least 3 characters.";
            } else if (!emailPattern.test(email)) {
                errorBox.innerText = "Please enter a valid email address.";
            } else if (password.length < 6) {
                errorBox.innerText = "Password must be at least 6 characters.";
            } else if (password !== confirm) {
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
