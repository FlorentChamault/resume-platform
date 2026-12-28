<?php
include 'functions/db_connect.php';
include 'functions/auth.func.php';
include 'functions/main.func.php';
include 'functions/screens.func.php';
include 'functions/ui.func.php';
include 'functions/delete.func.php';

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

require_same_origin();

if (isset($_POST['logout'])) {
    do_logout();
    header('Location: /');
    exit;
}

$page = requested_screen();

$login_error = null;
if (isset($_POST['login']) && empty($_SESSION['admin_id'])) {
    if (is_ip_blocked(get_client_ip())) {
        http_response_code(403);
        exit('Forbidden');
    }
    $attempted_email = post('email');
    $admin_id = verify_admin($attempted_email, is_string($_POST['password'] ?? null) ? $_POST['password'] : '');
    log_login_attempt($attempted_email, (bool) $admin_id);
    if ($admin_id) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin_id;
        // Retour à l'écran demandé avant la connexion.
        header('Location: ' . url_to($page ?? DEFAULT_SCREEN, isset($_GET['id']) ? ['id' => (int) $_GET['id']] : []));
        exit;
    }
    maybe_autoblock_login_ip(get_client_ip());
    $login_error = 'E-mail ou mot de passe incorrect.';
}

if (empty($_SESSION['admin_id'])) {
    include 'pages/login.php';
    exit;
}

if ($page === null) {
    http_response_code(404);
}

$handler = $page === null ? false : (SCREENS[$page]['handler'] ?? $page);
$is_post = $_SERVER['REQUEST_METHOD'] === 'POST';
try {
    // Un enregistrement touche parfois plusieurs tables : tout passe ou rien.
    // Validé par redirect_to(), annulé dans tous les autres cas.
    if ($is_post) {
        $db->beginTransaction();
    }
    if ($is_post && !$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        form_failed("Envoi trop lourd : rien n'a été enregistré. Choisis un fichier plus léger.");
    }
    if ($handler) {
        include "functions/$handler.func.php";
    }
    if (isset($_POST['delete_item'])) {
        handle_delete();
    }
} catch (PDOException $exception) {
    // Sans ce filet, un enregistrement refusé par la base était annoncé
    // comme réussi.
    error_log("BO, $page : " . $exception->getMessage());
    form_failed("Rien n'a été enregistré : la base a refusé ces valeurs. Vérifie la longueur des textes et les dates, puis recommence.");
}
if ($db->inTransaction()) {
    $db->rollBack();
}

include 'body/head.php';
echo '<main id="contenu">';
include 'pages/' . ($page ?? 'error') . '.php';
echo '</main>';
include 'body/foot.php';
