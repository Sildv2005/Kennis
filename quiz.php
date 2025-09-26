<?php
session_start();
$pdo = new PDO("mysql:host=127.0.0.1;dbname=kennisquiz;charset=utf8mb4", "root", "8BF54eq$%gpXTBZ4");

// Totale aantal vragen ophalen
$total = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();

// Determine player name from session or default
$player = $_SESSION['username'] ?? 'Speler1';

// Fetch answered questions from database for this player
$stmt = $pdo->prepare("SELECT answered_questions FROM scores WHERE player_name = ?");
$stmt->execute([$player]);
$results = $stmt->fetchAll(PDO::FETCH_COLUMN);

$answered = [];
foreach ($results as $answeredFromDb) {
    if ($answeredFromDb) {
        // answered_questions might be stored as comma-separated or JSON, assuming comma-separated
        $parts = explode(',', $answeredFromDb);
        $parts = array_map('intval', $parts);
        $answered = array_merge($answered, $parts);
    }
}
$answered = array_unique($answered);

// Sessie-array voor beantwoorde vragen
$_SESSION['answered'] = $answered;

// Random vraag selecteren die nog niet is beantwoord
if (!isset($_GET['id'])) {
    $used = $_SESSION['answered'];
    if (!empty($used)) {
        $placeholders = implode(',', array_fill(0, count($used), '?'));
        $stmt = $pdo->prepare("SELECT id FROM questions WHERE id NOT IN ($placeholders) ORDER BY RAND() LIMIT 1");
        $stmt->execute($used);
    } else {
        $stmt = $pdo->query("SELECT id FROM questions ORDER BY RAND() LIMIT 1");
    }
    $id = $stmt->fetchColumn();
} else {
    $id = $_GET['id'];
}

// Vraag ophalen
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

// Antwoorden ophalen
$stmt = $pdo->prepare("SELECT * FROM choices WHERE question_id = ?");
$stmt->execute([$id]);
$choices = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Vooruitgang
$current = count($_SESSION['answered']);

// Kleuren voor meerkeuzevragen
$colors = ["button-blue", "button-purple", "button-orange", "button-gray"];
shuffle($colors);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <title>Vraag <?= $id ?></title>
  <link rel="stylesheet" href="style.css?v=2.0">
  <script>
    let timer = 20;
    function countdown() {
      if (timer > 0) {
        document.getElementById("timer").innerText = timer;
        timer--;
        setTimeout(countdown, 1000);
      } else {
        document.getElementById("quizForm").submit();
      }
    }
    window.onload = countdown;
  </script>
</head>
<body>

<header></header>

<div class="quiz-container">

  <!-- Bovenbalk -->
  <div class="quiz-header" style="width:100%; display:flex; justify-content:space-between; margin-bottom:20px;">
    <div class="progress">
      <?= $current ?>/<?= $total ?> vragen beantwoord
    </div>
    <div class="timer">⏱ <span id="timer">20</span> sec</div>
  </div>

  <!-- Question Indicators -->
  <div class="question-indicators">
    <?php for($i=1; $i<=$total; $i++): ?>
      <?php
      if (in_array($i, $_SESSION['answered'])) {
        $class = 'answered';
      } elseif ($i == $id) {
        $class = 'current';
      } else {
        $class = 'future';
      }
      ?>
      <span class="indicator <?= $class ?>"></span>
    <?php endfor; ?>
  </div>

  <!-- Vraag -->
  <div class="quiz-question" style="text-align:center; margin-bottom:30px;">
    <h2><?= htmlspecialchars($question['question_text']) ?></h2>
  </div>

  <!-- Antwoorden -->
  <form id="quizForm" method="post" action="result.php" class="quiz-answers" style="width:100%; display:flex; flex-direction:column; align-items:center;">
   <?php 
foreach($choices as $c): 
    if (count($choices) == 2 && 
        (strtolower($choices[0]['choice_text']) === "waar" || strtolower($choices[1]['choice_text']) === "niet waar")) {
        // Waar/Niet waar
        $class = (strtolower($c['choice_text']) === "waar") ? "button-green" : "button-red";
    } else {
        // Meerkeuze → ALLE knoppen blauw
        $class = "button-blue";
    }
?>
  <button type="submit" name="choice" value="<?= $c['id'] ?>" 
          class="answer-btn <?= $class ?>" style="width:50%; margin-bottom:10px;">
    <?= htmlspecialchars($c['choice_text']) ?>
  </button>
<?php endforeach; ?>

    <input type="hidden" name="question_id" value="<?= $id ?>">
  </form>

</div>

</body>
</html>
