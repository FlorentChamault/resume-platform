<?php

// Vérifie l'email/mot de passe contre la table admin. Le hash stocké est
// historiquement du SHA1 (legacy) ; on migre silencieusement vers bcrypt
// (password_hash) dès qu'un login SHA1 réussit, sans jamais invalider le
// mot de passe existant de l'utilisateur.
function verify_admin($email, $password)
{
    global $db;

    $req = $db->prepare("SELECT id_admin, password FROM admin WHERE email = :email");
    $req->execute(['email' => $email]);
    $admin = $req->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
        return false;
    }

    $stored = $admin['password'];
    $is_bcrypt = str_starts_with($stored, '$2y$');

    if ($is_bcrypt) {
        if (!password_verify($password, $stored)) {
            return false;
        }
    } else {
        if (!hash_equals($stored, sha1($password))) {
            return false;
        }
        $new_hash = password_hash($password, PASSWORD_BCRYPT);
        $upd = $db->prepare("UPDATE admin SET password = :password WHERE id_admin = :id_admin");
        $upd->execute(['password' => $new_hash, 'id_admin' => $admin['id_admin']]);
    }

    return (int) $admin['id_admin'];
}

// Garde pour les points d'entrée directs (admin/ajax/*.php) qui
// bypassent le routing de admin/index.php.
function require_login()
{
    if (empty($_SESSION['admin_id'])) {
        http_response_code(401);
        exit('Unauthorized');
    }
}

function do_logout()
{
    $_SESSION = [];
    session_destroy();
}
