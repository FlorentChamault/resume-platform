<?php
if (isset($_POST['update_profile'])) {

    $full_name = trim($_POST['full_name'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $title2 = trim($_POST['title2'] ?? '');
    $title3 = trim($_POST['title3'] ?? '');
    $born_date = !empty($_POST['born_date']) ? $_POST['born_date'] : null;
    $introduction = trim($_POST['introduction'] ?? '');
    $p_description = trim($_POST['p_description'] ?? '');
    $news = trim($_POST['news'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $social_network1 = trim($_POST['social_network1'] ?? '');
    $social_network2 = trim($_POST['social_network2'] ?? '');
    $social_network3 = trim($_POST['social_network3'] ?? '');

    if (empty($full_name)) {
        flash('error', 'Le nom complet est obligatoire.');
    } else {
        update_profile($full_name, $title, $title2, $title3, $born_date, $introduction, $p_description, $news, $email, $phone, $social_network1, $social_network2, $social_network3);
        flash('success', 'Profil mis à jour.');
    }
    header('Location: index.php?page=views_profile');
    exit;
}

function update_profile($full_name, $title, $title2, $title3, $born_date, $introduction, $p_description, $news, $email, $phone, $social_network1, $social_network2, $social_network3)
{
    global $db;
    $p = [
        'full_name' => $full_name,
        'title' => $title,
        'title2' => $title2,
        'title3' => $title3,
        'born_date' => $born_date,
        'introduction' => $introduction,
        'p_description' => $p_description,
        'news' => $news,
        'email' => $email,
        'phone' => $phone,
        'social_network1' => $social_network1,
        'social_network2' => $social_network2,
        'social_network3' => $social_network3,
    ];

    // Pas de clé primaire sur `profile` et une seule ligne y vit jamais ->
    // UPDATE inconditionnel plutôt qu'un WHERE full_name qui casserait
    // silencieusement si on renomme justement ce champ.
    $sql = "UPDATE profile SET full_name = :full_name, title = :title, title2 = :title2, title3 = :title3,
            born_date = :born_date, introduction = :introduction, p_description = :p_description,
            news = :news, email = :email, phone = :phone, social_network1 = :social_network1,
            social_network2 = :social_network2, social_network3 = :social_network3";
    $req = $db->prepare($sql);
    $req->execute($p);
}
