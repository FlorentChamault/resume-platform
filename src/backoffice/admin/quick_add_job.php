<?php
// Point de réception du favori « Ajouter à mes candidatures » (voir
// views_job_board.php, « Capturer une annonce ») : POST top-level classique
// (pas de fetch/XHR) depuis n'importe quel site -> aucun souci CORS. Pas
// de scraping : l'utilisateur navigue normalement, en étant connecté, ce
// script ne fait que récupérer ce que son navigateur lui envoie.
require "functions/db_connect.php";
require "functions/auth.func.php";

// Chromium traite un cookie sans SameSite comme "Lax" : passé 2 minutes,
// il ne l'envoie plus sur un POST venant d'un autre site -> session vue
// comme déconnectée et capture perdue, alors que l'admin est bien connecté.
// On renvoie donc une seule fois le même POST depuis le bo lui-même
// (same-site, cookie envoyé). Rien n'est stocké tant que la session n'est
// pas vérifiée ci-dessous.
if (empty($_SESSION['admin_id']) && $_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['relayed'])) {
    // Sans cookie reçu, session_start() vient d'en émettre un nouveau : le
    // laisser partir écraserait la vraie session de l'admin.
    header_remove('Set-Cookie');
    header('Cache-Control: no-store');
    ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Capture de l'annonce</title></head>
<body>
<form method="post" action="quick_add_job.php">
    <input type="hidden" name="relayed" value="1">
    <?php foreach (['url', 'title', 'text'] as $field): ?>
    <input type="hidden" name="<?= $field ?>" value="<?= htmlspecialchars((string) ($_POST[$field] ?? '')) ?>">
    <?php endforeach; ?>
    <button type="submit">Ajouter l'annonce à mes candidatures</button>
</form>
<script>document.forms[0].submit();</script>
</body>
</html>
    <?php
    exit;
}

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

header('Location: index.php?page=views_job_board&new=1');
exit;
