<?php
require 'db_connectie.php';
require '../login_systeem/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
session_start();

// Rol ophalen van de ingelogde gebruiker
if (isset($_SESSION['email'])) {
    $stmt = $mysqli->prepare("SELECT role FROM user_info WHERE email = ?");
    $stmt->bind_param("s", $_SESSION['email']);
    $stmt->execute();
    $result = $stmt->get_result();
    $role = $result->num_rows > 0 ? $result->fetch_assoc()['role'] : 'guest';
} else {
    $role = 'guest';
}

$isAdmin = ($role === 'admin');
$isLeraar = ($role === 'leraar');
$isLeerling = ($role === 'leerling');

$perPage = 10; 
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;

// Verwijderen van vragen
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete_questions'])) {
    $ids = $_POST['qids'] ?? [];
    if ($ids) {
        $placeholders = implode(',', array_fill(0,count($ids),'?'));
        $types = str_repeat('i', count($ids));

        // Antwoorden verwijderen
        $stmt = $mysqli->prepare("DELETE FROM choices WHERE question_id IN ($placeholders)");
        $stmt->bind_param($types, ...array_map('intval',$ids));
        $stmt->execute();

        // Vragen verwijderen
        $stmt = $mysqli->prepare("DELETE FROM questions WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...array_map('intval',$ids));
        $stmt->execute();

        $msg="Geselecteerde vragen + antwoorden verwijderd.";
    }
}

// Totaal aantal vragen
$totalQuestionsRes = $mysqli->query("SELECT COUNT(*) as total FROM questions");
$totalQuestions = $totalQuestionsRes->fetch_assoc()['total'];
$totalPages = ceil($totalQuestions / $perPage);

// Vragen ophalen met paginering
$qsql = "SELECT q.id,q.question_text,c.name as category 
         FROM questions q 
         LEFT JOIN categories c ON q.category_id=c.id 
         ORDER BY q.id DESC
         LIMIT $perPage OFFSET $offset";
$vragen = $mysqli->query($qsql)->fetch_all(MYSQLI_ASSOC);

// Antwoorden ophalen
$antwoorden = [];
$res = $mysqli->query("SELECT * FROM choices");
while($row=$res->fetch_assoc()) {
    $antwoorden[$row['question_id']][]=$row;
}

// Rollen bijwerken + e-mail versturen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_roles']) && $isAdmin) {
    foreach ($_POST['role'] as $uid => $newRole) {
        // Huidige rol ophalen
        $stmt = $mysqli->prepare("SELECT username, email, role FROM user_info WHERE id=?");
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && $user['role'] !== $newRole) {
            // Rol bijwerken
            $update = $mysqli->prepare("UPDATE user_info SET role=? WHERE id=?");
            $update->bind_param("si", $newRole, $uid);
            $update->execute();

            // E-mail via PHPMailer (same setup as password recovery)
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'julianmensink25@gmail.com';
                $mail->Password = "czbv txac pkxj eazg";
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Recipients
                $mail->setFrom('julianmensink25@gmail.com', 'Kennisquiz CMS');
                $mail->addAddress($user['email'], $user['username']);

                // Mail content
                $mail->isHTML(true);
                $mail->Subject = 'Jouw gebruikersrol is gewijzigd';
                $mail->Body = "
                    <p>Hallo <strong>{$user['username']}</strong>,</p>
                    <p>Je gebruikersrol in het Kennisquiz CMS is gewijzigd naar: <strong>{$newRole}</strong>.</p>
                    <p>Dit betekent dat je mogelijk nieuwe functies tot je beschikking hebt in het systeem.<br>
                    Log opnieuw in om de wijzigingen te bekijken.</p>
                    <p>Met vriendelijke groet,<br>Het Kennisquiz-team</p>
                ";
                $mail->AltBody = "Hallo {$user['username']},\n\nJe gebruikersrol in het Kennisquiz CMS is gewijzigd naar: {$newRole}.\n\nLog opnieuw in om de wijzigingen te bekijken.\n\nMet vriendelijke groet,\nHet Kennisquiz-team";

                $mail->send();
            } catch (Exception $e) {
                error_log("Fout bij verzenden naar {$user['email']}: {$mail->ErrorInfo}");
            }
        }
    }
    $msg = "Gebruikersrollen bijgewerkt en mails verzonden naar betrokken gebruikers.";
}
?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <title>Kennisquiz CMS</title>
  <link rel="stylesheet" href="style_cms.css">
</head>
<body>
<div class="container">
  <aside class="sidebar">
    <div class="brand">
      <img src="LOGO_SCB.jpg" alt="Logo">
      <div>Kennisquiz CMS</div>
    </div>

    <nav class="nav">
      <button class="nav-link-btn" onclick="window.location.href='../home.html'">Home</button>
      <?php if($isAdmin || $isLeraar): ?>
        <a href="#import">XML Import</a>
        <a href="#view">Vragen inzien</a>
        <a href="#delete">Vragen verwijderen</a>
      <?php endif; ?>

      <?php if($isAdmin): ?>
        <a href="#users">Leraren beheren</a>
      <?php endif; ?>
    </nav>
  </aside>

  <main class="content">
    <?php if(!empty($msg)): ?>
      <div class="card msg-success"><?=$msg?></div>
    <?php endif; ?>

    <?php if($isAdmin || $isLeraar): ?>
    <section id="import" class="card">
      <h3>XML Vragen importeren</h3>
      <form method="post" action="import_xml.php" enctype="multipart/form-data">
        <input type="file" name="xmlfile" accept=".xml" required>
        <button type="submit">Importeer XML</button>
      </form>
    </section>

    <section id="view" class="card">
      <h3>Bestaande vragen</h3>
      <?php foreach($vragen as $v): ?>
        <div class="vraagblok">
          <strong><?=htmlspecialchars($v['question_text'])?></strong> 
          <span class="small">(Categorie: <?=htmlspecialchars($v['category'])?>)</span>
          <ul>
            <?php foreach($antwoorden[$v['id']]??[] as $a): ?>
              <li class="<?= $a['is_correct'] ? 'correct-answer' : '' ?>">
                <?=htmlspecialchars($a['choice_text'])?>
                <?= $a['is_correct'] ? '(correct)' : ''?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>

      <div class="pagination">
        <?php for($i=1;$i<=$totalPages;$i++): ?>
          <a href="?page=<?=$i?>#view" class="<?= $i==$page?'active':''?>"><?=$i?></a>
        <?php endfor; ?>
      </div>
    </section>

    <section id="delete" class="card">
      <h3>Vragen verwijderen</h3>
      <form method="post">
        <?php foreach($vragen as $v): ?>
          <div class="vraagblok">
            <input type="checkbox" name="qids[]" value="<?=$v['id']?>">
            <strong><?=htmlspecialchars($v['question_text'])?></strong> 
            <span class="small">(Categorie: <?=htmlspecialchars($v['category'])?>)</span>
            <ul>
              <?php foreach($antwoorden[$v['id']]??[] as $a): ?>
                <li class="<?= $a['is_correct'] ? 'correct-answer' : '' ?>">
                  <?=htmlspecialchars($a['choice_text'])?>
                  <?= $a['is_correct'] ? '(correct)' : '' ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
        <button name="delete_questions">Verwijder geselecteerde</button>
      </form>

      <div class="pagination">
        <?php for($i=1;$i<=$totalPages;$i++): ?>
          <a href="?page=<?=$i?>#delete" class="<?= $i==$page?'active':''?>"><?=$i?></a>
        <?php endfor; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if($isAdmin): ?>
    <section id="users" class="card">
      <h3>Leraren beheren</h3>
      <?php
        $usersPerPage = 10;
        $pageUsers = isset($_GET['page_users']) ? max(1, intval($_GET['page_users'])) : 1;
        $offsetUsers = ($pageUsers - 1) * $usersPerPage;

        $totalUsersRes = $mysqli->query("SELECT COUNT(*) AS total FROM user_info");
        $totalUsers = $totalUsersRes->fetch_assoc()['total'];
        $totalPagesUsers = ceil($totalUsers / $usersPerPage);

        $res = $mysqli->query("SELECT id, username, email, role FROM user_info ORDER BY username LIMIT $usersPerPage OFFSET $offsetUsers");
      ?>

      <form method="post">
        <table class="table">
          <thead><tr><th>Naam</th><th>Email</th><th>Rol</th><th>Actie</th></tr></thead>
          <tbody>
            <?php while($u = $res->fetch_assoc()): ?>
              <tr>
                <td><?=htmlspecialchars($u['username'])?></td>
                <td><?=htmlspecialchars($u['email'])?></td>
                <td><?=htmlspecialchars($u['role'])?></td>
                <td>
                  <select name="role[<?=$u['id']?>]">
                    <option value="leerling" <?=$u['role']=='leerling'?'selected':''?>>Leerling</option>
                    <option value="leraar" <?=$u['role']=='leraar'?'selected':''?>>Leraar</option>
                    <option value="admin" <?=$u['role']=='admin'?'selected':''?>>Admin</option>
                  </select>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <button type="submit" name="update_roles">Rollen bijwerken</button>
      </form>

      <div class="pagination">
        <?php for($i=1;$i<=$totalPagesUsers;$i++): ?>
          <a href="?page_users=<?=$i?>#users" class="<?= $i==$pageUsers ? 'active' : '' ?>"><?=$i?></a>
        <?php endfor; ?>
      </div>
    </section>
    <?php endif; ?>
  </main>
</div>
<script src="script_cms.js"></script>
</body>
</html>
