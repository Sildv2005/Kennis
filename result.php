<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=kennisquiz;charset=utf8mb4", "root", "");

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
// Check if player exists
$stmt = $pdo->prepare("SELECT coins, answered_questions FROM scores WHERE player_name = ?");
$stmt->execute([$player]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    // Update existing
    $current_answered = $row['answered_questions'] ?? '';
    $answered_list = [];
    if ($current_answered) {
        $parts = explode(',', $current_answered);
        $answered_list = array_filter(array_map('intval', $parts));
    }
    if (!in_array((int)$question_id, $answered_list)) {
        $answered_list[] = (int)$question_id;
    }
    $new_answered = implode(',', $answered_list);
    $new_coins = $row['coins'] + $coins;
    $stmt = $pdo->prepare("UPDATE scores SET coins = ?, answered_questions = ? WHERE player_name = ?");
    $stmt->execute([$new_coins, $new_answered, $player]);
} else {
    // Insert new
    $stmt = $pdo->prepare("INSERT INTO scores (player_name, coins, answered_questions) VALUES (?, ?, ?)");
    $stmt->execute([$player, $coins, $question_id]);
}

header("Location: index.php");
exit;
