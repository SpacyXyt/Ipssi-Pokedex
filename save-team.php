<?php
// Step 7: POST save-team.php (the "Enregistrer l'équipe" form) -> saves the team, then redirects.
// Levels: ★ easy, ★★ medium.

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// TODO ★ Read the team name sent by the form ($_POST['name']), without the spaces around it.
//        If it is empty or longer than 40 characters, or if the team is empty:
//        redirect to my-teams.php?error=1 and stop.
//        Instructions: step 7 page, section « Lire et valider ».
$name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
$team = getTeam();
if ($name === '' || mb_strlen($name, 'UTF-8') > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit;
}

$db = getDb();
$db->beginTransaction();
try {
    $insertTeam = $db->prepare('INSERT INTO team (name) VALUES (:name)');
    $insertTeam->execute(['name' => $name]);
    $teamId = (int) $db->lastInsertId();
    $insertMember = $db->prepare('INSERT INTO team_member (team_id, pokemon_id, position) VALUES (:team_id, :pokemon_id, :position)');
    foreach (array_values($team) as $position => $pokemonId) {
        $insertMember->execute(['team_id' => $teamId, 'pokemon_id' => $pokemonId, 'position' => $position + 1]);
    }
    $db->commit();
} catch (Throwable $error) {
    $db->rollBack();
    throw $error;
}
header('Location: my-teams.php?saved=' . $teamId);
exit;

