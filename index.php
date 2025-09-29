<?php
session_start();
$pdo = new PDO("mysql:host=127.0.0.1;dbname=kennisquiz;charset=utf8mb4", "root", "");

// Leaderboard ophalen
$leaderboard = $pdo->query("SELECT player_name, coins FROM scores ORDER BY coins DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

// Paginering
$perPage = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;

// Totale aantal vragen tellen
$totalQuestions = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
$totalPages = ceil($totalQuestions / $perPage);

// Vragen ophalen voor deze pagina
$stmt = $pdo->prepare("SELECT id, question_text FROM questions LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch answered questions for current player
$player = $_SESSION['username'] ?? 'Speler1';
$stmt = $pdo->prepare("SELECT answered_questions FROM scores WHERE player_name = ?");
$stmt->execute([$player]);
$results = $stmt->fetchAll(PDO::FETCH_COLUMN);
$answered = [];
foreach ($results as $answeredFromDb) {
    if ($answeredFromDb) {
        $parts = explode(',', $answeredFromDb);
        $parts = array_map('intval', $parts);
        $answered = array_merge($answered, $parts);
    }
}
$answered = array_unique($answered);
$_SESSION['answered'] = $answered;

// Find next unanswered question
$nextUnanswered = null;
for ($i = 1; $i <= $totalQuestions; $i++) {
    if (!in_array($i, $answered)) {
        $nextUnanswered = $i;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <title>Kennisquiz</title>
  <link rel="stylesheet" href="style.css?v=2.0">
  <style>
    .page-layout {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      margin: 0 auto;
      max-width: 1000px;
    }
    .arrow {
      font-size: 40px;
      padding: 20px;
      background: #007bff;
      color: #fff;
      border-radius: 50%;
      text-decoration: none;
      transition: background 0.2s;
    }
    .arrow:hover {
      background: #0056b3;
    }
    .arrow.disabled {
      background: #ccc;
      pointer-events: none;
    }
    .questions {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 15px;
      width: 100%;
    }
    .question-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      height: 100px;
      border-radius: 12px;
      font-size: 18px;
      font-weight: bold;
      color: #000;
      background: #ffc107;
      text-decoration: none;
      transition: transform 0.2s;
    }
    .question-btn:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }
    .leaderboard {
      background: #fff;
      border-radius: 20px;
      padding: 20px;
      max-width: 800px;
      margin: 20px auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .leaderboard h4 {
      margin-top: 0;
      border-bottom: 2px solid #eee;
      padding-bottom: 10px;
    }

    header {
  background: #e72b76; /* roze balk */
  height: 80px;
  width: 100%;
  display: flex;
  align-items: center;
  padding: 0 20px;
}

header .home-link {
  color: #fff;
  font-size: 20px;
  font-weight: bold;
  text-decoration: none;
  transition: opacity 0.2s;
}

header .home-link:hover {
  opacity: 0.8;
}

  </style>
</head>
<body>

<header>
  <a href="home.html" class="home-link">Home</a>
</header>


<!-- Leaderboard -->
<div class="leaderboard">
  <h4>Leaderboard</h4>
  <ol>
    <?php foreach($leaderboard as $row): ?>
      <li><?= htmlspecialchars($row['player_name']) ?> - <?= $row['coins'] ?> coins</li>
    <?php endforeach; ?>
  </ol>
</div>

<!-- Vragen + paginering -->
<div class="page-layout">
  <!-- Pijl links -->
  <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>" class="arrow">←</a>
  <?php else: ?>
    <span class="arrow disabled">←</span>
  <?php endif; ?>

  <!-- Vraagknoppen -->
  <div class="questions">
    <?php foreach($questions as $q): ?>
      <?php
      $class = 'question-btn';
      if (in_array($q['id'], $answered)) {
          $class .= ' question-green';
      } elseif ($q['id'] == $nextUnanswered) {
          $class .= ' question-orange';
      } else {
          $class .= ' question-red';
      }
      ?>
      <a href="quiz.php?id=<?= $q['id'] ?>" class="<?= $class ?>">
        Vraag <?= $q['id'] ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Pijl rechts -->
  <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>" class="arrow">→</a>
  <?php else: ?>
    <span class="arrow disabled">→</span>
  <?php endif; ?>
</div>

</body>
</html>
