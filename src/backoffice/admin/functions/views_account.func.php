<?php

// get_current_admin() vit dans main.func.php (chargé sur toutes les pages,
// utilisé aussi par le dropdown du topbar) -> pas redéfini ici.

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
    $admin = get_current_admin();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $current_password = $_POST['current_password_account'] ?? '';

    if (empty($name) || empty($email)) {
        flash('error', 'Le nom et l\'email sont obligatoires.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Adresse email invalide.');
    } elseif (!verify_admin_password($admin->id_admin, $current_password)) {
        flash('error', 'Mot de passe actuel incorrect.');
    } else {
        global $db;
        $req = $db->prepare("UPDATE admin SET name = :name, email = :email WHERE id_admin = :id");
        $req->execute(['name' => $name, 'email' => $email, 'id' => $admin->id_admin]);
        flash('success', 'Informations du compte mises à jour.');
    }
    header('Location: index.php?page=views_account');
    exit;
}

if (isset($_POST['update_password'])) {
    $admin = get_current_admin();
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!verify_admin_password($admin->id_admin, $current_password)) {
        flash('error', 'Mot de passe actuel incorrect.');
    } elseif (strlen($new_password) < 8) {
        flash('error', 'Le nouveau mot de passe doit faire au moins 8 caractères.');
    } elseif ($new_password !== $confirm_password) {
        flash('error', 'La confirmation ne correspond pas au nouveau mot de passe.');
    } else {
        global $db;
        $hash = password_hash($new_password, PASSWORD_BCRYPT);
        $req = $db->prepare("UPDATE admin SET password = :password WHERE id_admin = :id");
        $req->execute(['password' => $hash, 'id' => $admin->id_admin]);
        flash('success', 'Mot de passe mis à jour.');
    }
    header('Location: index.php?page=views_account');
    exit;
}
