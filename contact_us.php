<?php
include 'db.php';
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $msg = trim($_POST["message"]);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($msg)) {
        $stmt = $conn->prepare("INSERT INTO contact_us (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $msg);
        if ($stmt->execute()) {
            $message = "<p class='success'>Your message has been sent successfully!</p>";
        } else {
            $message = "<p class='error'>Something went wrong. Please try again.</p>";
        }
    } else {
        $message = "<p class='error'>Please fill in all the fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - Beauty Emporium</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f5;
            margin: 0;
            padding: 0;
        }
        .contact-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.3);
        }
        h2 {
            text-align: center;
            color: #d63384;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        textarea {
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            resize: vertical;
        }
        textarea {
            height: 120px;
        }
        .btn-submit {
            margin-top: 20px;
            padding: 12px;
            background-color: #d63384;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }
        .btn-submit:hover {
            background-color: #c2185b;
        }
        .success {
            color: green;
            text-align: center;
            margin-top: 15px;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>
 <?php include "header.php"?>
<div class="contact-container">
    <h2>Contact Us</h2>
    <?php echo $message; ?>
    <form method="POST" action="">
        <label for="name">Your Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Your Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="subject">Subject:</label>
        <input type="text" name="subject" id="subject" required>

        <label for="message">Message:</label>
        <textarea name="message" id="message" required></textarea>

        <button type="submit" class="btn-submit">Send Message</button>
    </form>
</div>
 <?php include "footer.php"?>
</body>
</html>
