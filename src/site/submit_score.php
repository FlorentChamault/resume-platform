<?php
include 'functions.php';

header('Content-Type: application/json');

$player_name = trim(strip_tags($_POST['player_name'] ?? ''));
$player_name = substr($player_name, 0, 50);
if ($player_name === '') {
    $player_name = 'Anonyme';
}

$score = filter_var($_POST['score'] ?? null, FILTER_VALIDATE_INT);

// Score physiquement impossible vu la progression de vitesse du jeu ->
// rejeté silencieusement plutôt que de polluer le classement.
if ($score === false || $score < 0 || $score > 100000) {
    http_response_code(400);
    echo json_encode(['ok' => false]);
    exit;
}

$req = $db->prepare("INSERT INTO game_scores (player_name, score, ip) VALUES (:player_name, :score, :ip)");
$req->execute([
    'player_name' => $player_name,
    'score' => $score,
    'ip' => get_client_ip(),
]);

echo json_encode(['ok' => true]);
