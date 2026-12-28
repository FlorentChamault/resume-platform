<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Même logique bcrypt/legacy SHA1 que verify_admin() (auth.func.php),
// dupliquée volontairement plutôt qu'appelée par email : ici on vérifie
// contre l'admin déjà identifié par session (id_admin), pas par email.
function verify_admin_password($id_admin, $password)
{
    global $db;
    $req = $db->prepare("SELECT password FROM admin WHERE id_admin = :id");
    $req->execute(['id' => $id_admin]);
    $stored = $req->fetchColumn();
    if ($stored === false) {
        return false;
    }
    if (str_starts_with($stored, '$2y$')) {
        return password_verify($password, $stored);
    }
    return hash_equals($stored, sha1($password));
}

if (isset($_POST['update_account'])) {
    $name = post('name');
    $email = post('email');

    if ($name === '' || $email === '') {
        form_failed("Le nom et l'e-mail sont obligatoires.");
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        form_failed('Adresse e-mail invalide.');
    } elseif (!verify_admin_password($_SESSION['admin_id'], (string) ($_POST['current_password_account'] ?? ''))) {
        form_failed('Mot de passe actuel incorrect.');
    } else {
        save_row('admin', 'id_admin', $_SESSION['admin_id'], ['name' => $name, 'email' => $email]);
        flash('success', 'Compte enregistré.');
        redirect_to('views_account');
    }
}

if (isset($_POST['update_password'])) {
    $new_password = (string) ($_POST['new_password'] ?? '');

    if (!verify_admin_password($_SESSION['admin_id'], (string) ($_POST['current_password'] ?? ''))) {
        form_failed('Mot de passe actuel incorrect.');
    } elseif (strlen($new_password) < 8) {
        form_failed('Le nouveau mot de passe doit faire au moins 8 caractères.');
    } elseif ($new_password !== ($_POST['confirm_password'] ?? '')) {
        form_failed('La confirmation ne correspond pas au nouveau mot de passe.');
    } else {
        save_row('admin', 'id_admin', $_SESSION['admin_id'], ['password' => password_hash($new_password, PASSWORD_BCRYPT)]);
        flash('success', 'Mot de passe changé.');
        redirect_to('views_account');
    }
}
