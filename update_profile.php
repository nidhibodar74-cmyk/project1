<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = $error = '';

// Fetch current user data
$result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $new_pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // Basic validations
    if (empty($name) || empty($email)) {
        $error = "Name and Email are required.";
    } elseif (!empty($new_pass) && $new_pass !== $confirm_pass) {
        $error = "Passwords do not match.";
    } else {
        // Prepare password update if new password is given
        $update_query = "UPDATE users SET name=?, email=?";
        $params = [$name, $email];
        $types = "ss";

        if (!empty($new_pass)) {
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_query .= ", password=?";
            $params[] = $hashed_pass;
            $types .= "s";
        }

        $update_query .= " WHERE id=?";
        $params[] = $user_id;
        $types .= "i";

        $stmt = $conn->prepare($update_query);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $_SESSION['user'] = $name;
            $_SESSION['user_email'] = $email;
            $success = "Profile updated successfully.";
        } else {
            $error = "Failed to update profile. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile - Beauty Emporium</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-box">
        <h2>Update Profile</h2>

        <?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($user['name']) ?>" required><br>
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($user['email']) ?>" required><br>
            <input type="password" name="password" placeholder="New Password (leave blank to keep current)"><br>
            <input type="password" name="confirm_password" placeholder="Confirm New Password"><br>
            <button type="submit">Update</button>
        </form>

        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>
