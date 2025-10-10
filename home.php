<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: /login_systeem/login.php'); // Redirect to login page if not logged in
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Kennisquiz</title>
  <link rel="stylesheet" href="home_style.css" />
</head>
<body>
  <div class="navbar">
    <img class="logo" src="cms_Jesse/LOGO_SCB.jpg" alt="logo">
    <div class="nav-buttons">
      <button onclick="window.location.href='cms_Jesse/cms.php'">cms</button>
      <button onclick="window.location.href='login_systeem/profile.php'">profiel</button>
      <button onclick="window.location.href='login_systeem/logout.php'">logout</button>
    </div>
  </div>

  <div class="container">
    <div class="left">
      <div class="box" id="leaderboard-box">
        <div class="leaderboard">
          <h2>Leaderboard</h2>
          <div id="leaderboard-list"></div>
        </div>
      </div>

      <div class="box" id="question-log-box">
        <div class="question-log">
          <h2>Vragen Log</h2>
          <div id="question-log-list"></div>
        </div>
      </div>
    </div>

    <div class="right box">
      <button class="play_button" onclick="window.location.href='index.php'">quiz</button>
    </div>
  </div>

  <script src="home_script.js"></script>
</body>
</html>
