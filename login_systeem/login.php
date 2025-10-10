<?php
require 'connect.php';
require './vendor/autoload.php';
use RobThree\Auth\TwoFactorAuth;

session_start();

$message = '';

// Rate Limiting Check
if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 5) {
    if (isset($_SESSION['block_time']) && (time() - $_SESSION['block_time']) <= 5) {
        die('You have been locked out of your account for 60 seconds due to multiple failed login attempts.');
    } else {
        unset($_SESSION['login_attempts'], $_SESSION['block_time']);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $mfa_code = $_POST['mfa_code'] ?? ''; // MFA code input by user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Hashing the password for logging

    // Check login credentials
    $stmt = runQuery("SELECT id, username, password, mfa_secret, role, email FROM user_info WHERE username = ? OR email = ?", "ss", $login, $login);
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Check for MFA
            if (!empty($user['mfa_secret'])) {
                if (!empty($mfa_code)) {
                    $tfa = new TwoFactorAuth('Zorg & Welzijn');
                    if (!$tfa->verifyCode($user['mfa_secret'], $mfa_code, 2)) {
                        $message = "Incorrect 2FA code.";
                    } else {
                        $_SESSION['user_logged_in'] = true;
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['role'] = $user['role'];
                        session_regenerate_id(true);
                        header("Location: /login_systeem/profile.php");
                        exit();
                    }
                } else {
                    $message = "2FA code is required.";
                }
            } else {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];
		$_SESSION['email'] = $user['email'];
                session_regenerate_id(true);
                header("Location: /login_systeem/profile.php");
                exit();
            }
        } else {
            $message = "Incorrect login information.";
        }
    } else {
        $message = "Incorrect login information.";
    }
    
    // Increment or set login attempts if failed
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
    if ($_SESSION['login_attempts'] >= 5) {
        $_SESSION['block_time'] = time(); // Set the block time
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="background_cl">
            <div class="padding">
                <h1>Login</h1>
                <?php if (!empty($message)): ?>
                    <p><?= htmlspecialchars($message) ?></p>
                <?php endif; ?>
                <form method="post">
                    <div class="center_right">
                        Username/Email: <input type="text" name="login" required><br><br>
                        Password: <input type="password" name="password" required><br><br>
                        MFA Code (if applicable): <input type="text" name="mfa_code"><br><br>
                    </div>
                    <input type="submit" value="Login" class="button">
                </form>
                <p>Don't have an account? <a href="/login_systeem/register.php">Register here</a></p>
            </div>
        </div>
    </div>
</body>
</html>
