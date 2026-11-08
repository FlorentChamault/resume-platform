<?php

// unique_cv_profile_slug() vit dans main.func.php (chargé sur toutes les
// pages, réutilisée par views_job_board.func.php pour les profils générés) ->
// pas redéfinie ici.

if (isset($_POST['save_cv_profile'])) {
    $id_profile = !empty($_POST['id_profile']) ? (int) $_POST['id_profile'] : null;
    $name = trim($_POST['name'] ?? '');
    $enabled = isset($_POST['enabled']) ? 1 : 0;
    $sort_order = (int) ($_POST['sort_order'] ?? 0);

    $errors = [];
    if (empty($name)) {
        $errors[] = 'Le nom est obligatoire.';
    }

    if (empty($errors)) {
        global $db;
        $slug = unique_cv_profile_slug($name, $id_profile);
        $p = ['name' => $name, 'slug' => $slug, 'enabled' => $enabled, 'sort_order' => $sort_order];

        if ($id_profile) {
            $p['id_profile'] = $id_profile;
            $sql = "UPDATE cv_profiles SET name = :name, slug = :slug, enabled = :enabled, sort_order = :sort_order WHERE id_profile = :id_profile";
        } else {
            $sql = "INSERT INTO cv_profiles (name, slug, enabled, sort_order) VALUES (:name, :slug, :enabled, :sort_order)";
        }
        $req = $db->prepare($sql);
        $req->execute($p);

        flash('success', $id_profile ? 'Profil mis à jour.' : 'Profil ajouté.');
        header('Location: index.php?page=views_cv_profiles');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}
