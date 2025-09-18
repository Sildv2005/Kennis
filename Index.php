<?php
$pdo = new PDO("mysql:host=localhost;dbname=kennisquiz;charset=utf8mb4", "root", "");

// Leaderboard ophalen
$leaderboard = $pdo->query("SELECT player_name, coins FROM scores ORDER BY coins DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

// Alle vragen ophalen
$questions = $pdo->query("SELECT id, question_text FROM questions LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <title>Kennisquiz</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .question-btn { width: 100%; margin-bottom: 10px; }
    .leaderboard { background: #f8f9fa; padding: 15px; border-radius: 8px; }
  </style>
</head>
<body class="container py-4">
  <h1 class="mb-4">Kennisquiz</h1>

  <div class="row">
    <!-- Vraag knoppen -->
    <div class="col-md-8">
      <h3>Vragen</h3>
      <?php foreach($questions as $q): ?>
        <a href="quiz.php?id=<?= $q['id'] ?>" class="btn btn-primary question-btn">
          Vraag <?= $q['id'] ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Leaderboard -->
    <div class="col-md-4 leaderboard">
      <h4>Leaderboard</h4>
      <ol>
        <?php foreach($leaderboard as $row): ?>
          <li><?= htmlspecialchars($row['player_name']) ?> - <?= $row['coins'] ?> coins</li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</body>
</html>
