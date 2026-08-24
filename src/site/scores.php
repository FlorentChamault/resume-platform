<?php
include 'functions.php';

header('Content-Type: application/json');

$req = $db->query("SELECT player_name, score FROM game_scores ORDER BY score DESC LIMIT 10");
echo json_encode($req->fetchAll(PDO::FETCH_ASSOC));
