<?php
// Point de réception du bookmarklet Job Board (voir views_job_board.php,
// carte "Capturer une annonce en 1 clic") : POST top-level classique
// (pas de fetch/XHR) depuis n'importe quel site -> aucun souci CORS. Pas
// de scraping : l'utilisateur navigue normalement, en étant connecté, ce
// script ne fait que récupérer ce que son navigateur lui envoie.
require "functions/db_connect.php";
require "functions/auth.func.php";

if (empty($_SESSION['admin_id'])) {
    // Pas connecté au bo dans ce navigateur -> la capture est perdue,
    // documenté dans l'aide du bookmarklet (rester connecté avant de
    // capturer). On redirige vers le login plutôt que de stocker en
    // session une donnée qu'un visiteur non authentifié aurait postée.
    header('Location: index.php');
    exit;
}

$_SESSION['quick_add_job'] = [
    'url' => trim($_POST['url'] ?? ''),
    'title' => trim($_POST['title'] ?? ''),
    'text' => trim($_POST['text'] ?? ''),
];

header('Location: index.php?page=views_job_board');
exit;
