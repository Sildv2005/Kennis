<?php
$pdo = new PDO("mysql:host=localhost;dbname=kennisquiz;charset=utf8mb4", "root", "");
$id = $_GET['id'] ?? 1;

// Vraag ophalen
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

// Antwoorden ophalen
$stmt = $pdo->prepare("SELECT * FROM choices WHERE question_id = ?");
$stmt->execute([$id]);
$choices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <title>Vraag <?= $id ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
<body class="container py-4">
  <h2>Vraag <?= $id ?></h2>
  <p><?= nl2br(htmlspecialchars($question['question_text'])) ?></p>

  <p><b>Tijd resterend:</b> <span id="timer">20</span> sec</p>

  <form id="quizForm" method="post" action="result.php">
    <?php foreach($choices as $c): ?>
      <div class="form-check">
        <input type="radio" class="form-check-input" name="choice" value="<?= $c['id'] ?>" required>
        <label class="form-check-label"><?= htmlspecialchars($c['choice_text']) ?></label>
      </div>
    <?php endforeach; ?>
    <input type="hidden" name="question_id" value="<?= $id ?>">
    <button type="submit" class="btn btn-success mt-3">Bevestig</button>
  </form>
</body>
</html>
