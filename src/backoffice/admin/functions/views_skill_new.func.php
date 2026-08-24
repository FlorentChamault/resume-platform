<?php
if (isset($_POST['save_skill'])) {

    $id_skill = !empty($_POST['id_skill']) ? (int) $_POST['id_skill'] : null;
    $skill_name = trim($_POST['skill_name'] ?? '');
    $skill_id_group = (int) ($_POST['skill_id_group'] ?? 0);
    $skill_level = max(0, min(100, (int) ($_POST['skill_level'] ?? 0)));

    $errors = [];
    if (empty($skill_name) || empty($skill_id_group)) {
        $errors[] = 'Nom et groupe sont obligatoires.';
    }

    if (empty($errors)) {
        $is_update = (bool) $id_skill;
        $id_skill = save_skill($id_skill, $skill_name, $skill_id_group, $skill_level);
        sync_item_profiles('skill', $id_skill, $_POST['profiles'] ?? []);
        flash('success', $is_update ? 'Compétence mise à jour.' : 'Compétence ajoutée.');
        header('Location: index.php?page=views_skill_new');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}

function save_skill($id_skill, $skill_name, $skill_id_group, $skill_level)
{
    global $db;

    $p = [
        'skill_name' => $skill_name,
        'skill_id_group' => $skill_id_group,
        'skill_level' => $skill_level,
    ];

    if ($id_skill) {
        $p['id_skill'] = $id_skill;
        $sql = "UPDATE skills SET skill_name = :skill_name, skill_id_group = :skill_id_group,
                skill_level = :skill_level WHERE id_skill = :id_skill";
    } else {
        $sql = "INSERT INTO skills (skill_name, skill_id_group, skill_level)
                VALUES (:skill_name, :skill_id_group, :skill_level)";
    }

    $req = $db->prepare($sql);
    $req->execute($p);

    return $id_skill ?: (int) $db->lastInsertId();
}
