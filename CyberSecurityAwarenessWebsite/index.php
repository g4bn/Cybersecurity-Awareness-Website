<?php
require 'db.php';
session_start();

$mode = isset($_GET['mode']) && $_GET['mode'] === 'register' ? 'register' : 'login';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $message = "Both fields are required.";
    } else {
        if ($mode === 'register') {
            // Check if username already exists
            $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $check->bind_param("s", $username);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $message = "Username already exists.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $hashed);
                if ($stmt->execute()) {
                    $message = "Registration successful! You can now login.";
                } else {
                    $message = "Something went wrong. Please try again.";
                }
                $stmt->close();
            }
            $check->close();
        } else {
            // LOGIN MODE
            $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->bind_result($id, $hashed_password);
                $stmt->fetch();

                if (password_verify($password, $hashed_password)) {
                    $_SESSION['user_id'] = $id;
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $message = "Invalid password.";
                }
            } else {
                $message = "User not found.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($mode) ?> | CyberSec</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2><?= $mode === 'register' ? 'Register' : 'Login' ?></h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit"><?= $mode === 'register' ? 'Register' : 'Login' ?></button>
    </form>
    <?php if ($message): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <div class="toggle-link">
        <?php if ($mode === 'register'): ?>
            Already have an account? <a href="index.php?mode=login">Login here</a>
        <?php else: ?>
            No account? <a href="index.php?mode=register">Register here</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
