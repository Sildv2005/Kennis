<?php
require 'connect.php';
require './vendor/autoload.php';  // Make sure the autoload path is correct
use RobThree\Auth\TwoFactorAuth;

session_start();

// Ensure the user is logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    echo "You must be logged in to view this page.";
    exit;
}

// Fetch user details and MFA status
$userId = $_SESSION['user_id'] ?? 0;
$stmt = $conn->prepare("SELECT username, email, mfa_secret, `role` FROM user_info WHERE id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

// Handle MFA removal request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove_mfa']) && !empty($_POST['mfa_code'])) {
    $tfa = new TwoFactorAuth('Zorg & Welzijn');
    if ($tfa->verifyCode($user['mfa_secret'], $_POST['mfa_code'], 2)) {  // 2 = window for code verification
        // Code is correct, remove MFA
        $stmt = $conn->prepare("UPDATE user_info SET mfa_secret = NULL WHERE id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user['mfa_secret'] = NULL;  // Update current session data
        echo "<p>MFA has been successfully removed.</p>";
    } else {
        echo "<p>Incorrect MFA code.</p>";
    }
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="background_cl">
            <div class="padding">
                <h1>User Profile</h1>
                <div>
                <a>Welcome, <?= htmlspecialchars($user['username']) ?></a><br><br>
                <a>Email: <?= htmlspecialchars($user['email']) ?></a><br><br>
                <a>Role: <?= htmlspecialchars($user['role']) ?> </a><br><br>
            </div>

                <?php if (empty($user['mfa_secret'])): ?>
                    <!-- No MFA setup, provide setup button -->
                    <p><a class="button" href="/login_systeem/setup_mfa.php">Setup Multi-factor Authentication</a></p>
                <?php else: ?>
                    <!-- MFA is set up, provide removal form -->
                    <form method="post">
                        <label for="mfa_code">Enter your MFA code to remove MFA:</label><br><br>
                        <input type="text" id="mfa_code" name="mfa_code" required><br><br>
                        <button type="submit" class="button" name="remove_mfa" class="button">Remove MFA</button><br><br>
                    </form>
                <?php endif; ?>

                <div>
                    <a class="button" href='/login_systeem/modify_information.php'>Modify Information</a>
                    <a class="button" href="../cms_Jesse/">CMS</a>
                    <a class="button" href="../home.php">Home</a>
                </div>
                <p><a href="/login_systeem/logout.php">Logout</a></p>
            </div>
        </div>
    </div>
</body>

</html>