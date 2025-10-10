<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: /login_systeem/login.php'); // Redirect to login page if not logged in
    exit();
}
else {
    header('Location: /login_systeem/profile.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        Welcome to the Home Page! <br>
        Go to your <a href='/login_systeem/profile.php'>Profile</a>
    </div>
</body>
</html>
