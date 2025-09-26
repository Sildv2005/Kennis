<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=kennisquiz;charset=utf8mb4", "root", "8BF54eq$%gpXTBZ4");

session_start();
$choice_id = $_POST['choice'] ?? null;
$question_id = $_POST['question_id'] ?? null;
$player = $_SESSION['username'] ?? 'Speler1';

// Check of antwoord correct was
$stmt = $pdo->prepare("SELECT is_correct FROM choices WHERE id = ?");
$stmt->execute([$choice_id]);
$correct = $stmt->fetchColumn();

$coins = $correct ? 10 : 0;

// Score bijwerken
$stmt = $pdo->prepare("INSERT INTO scores (player_name, coins, answered_questions)
                       VALUES (?, ?, ?)
                       ON DUPLICATE KEY UPDATE coins = coins + VALUES(coins)");
$stmt->execute([$player, $coins, $question_id]);

header("Location: index.php");
exit;
