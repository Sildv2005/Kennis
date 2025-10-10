<?php
require 'connect.php';
session_start();

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $email = $_POST['email'] ?? '';
    $registerWithMfa = isset($_POST['register_with_mfa']); // Check if MFA registration was requested

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (empty($username)) {
        $message = "Username is required.";
    } elseif (empty($email)) {
        $message = "Email is required.";
    } else {
        $stmt = runQuery("SELECT * FROM user_info WHERE username = ? OR email = ?", "ss", $username, $email);
        if ($stmt->get_result()->num_rows > 0) {
            $message = "Username or email already in use.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = runQuery("INSERT INTO user_info (username, password, email) VALUES (?, ?, ?)", "sss", $username, $hashed_password, $email);
            if ($stmt->affected_rows > 0) {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = $stmt->insert_id; // Assumes AUTO_INCREMENT on the ID field
                if ($registerWithMfa) {
                    header("Location: /login_systeem/setup_mfa.php");
                } else {
                    header("Location: /login_systeem/profile.php");
                }
                exit();
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="background_cl">
            <div class="padding">
                <h1>Register</h1>
                <div><?= htmlspecialchars($message) ?></div>
                <form method="post">
                    <div class="center_right">
                        Username: <input type="text" name="username" required><br><br>
                        Password: <input type="password" name="password" required><br><br>
                        Confirm Password: <input type="password" name="confirm_password" required><br><br>
                        Email: <input type="text" name="email" required><br><br>
                        <input type="submit" value="Register" class="button">
                        <input type="submit" name="register_with_mfa" value="Register with MFA" class="button">
                    </div>
                </form>
                <p>Already have an account? <a href="/login_systeem/login.php">Login here</a>.</p>
            </div>
        </div>
    </div>
</body>
</html>
