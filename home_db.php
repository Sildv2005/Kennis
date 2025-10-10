<?php
header('Content-Type: application/json');
require_once 'cms_Jesse/db_connectie.php';


$type = isset($_GET['type']) ? $_GET['type'] : '';

switch ($type) {
    case 'leaderboard':
        $sql = "SELECT player_name AS name, coins AS score FROM scores ORDER BY coins DESC";
        $result = $mysqli->query($sql);

        if (!$result) {
            echo json_encode(['error' => 'Query failed: ' . $mysqli->error]);
            exit;
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'question_log':
        $sql = "
            SELECT q.question_text AS question,
                   c.choice_text AS answer,
                   c.is_correct AS correct
            FROM choices c
            JOIN questions q ON c.question_id = q.id
            ORDER BY c.id DESC
        ";

        $result = $mysqli->query($sql);

        if (!$result) {
            echo json_encode(['error' => 'Query failed: ' . $mysqli->error]);
            exit;
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $row['correct'] = $row['correct'] == 1;
            $data[] = $row;
        }

        echo json_encode($data);
        break;

    default:
        echo json_encode(['error' => 'Invalid type parameter']);
}

$mysqli->close();
?>