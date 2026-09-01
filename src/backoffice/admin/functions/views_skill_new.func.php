<?php
if (isset($_POST['save_skill_group'])) {

    $id_skill_group = !empty($_POST['id_skill_group']) ? (int) $_POST['id_skill_group'] : null;
    $name_group = trim($_POST['name_group'] ?? '');
    $order_group = (int) ($_POST['order_group'] ?? 0);

    if (empty($name_group)) {
        flash('error', 'Le nom de la catégorie est obligatoire.');
    } else {
        save_skill_group($id_skill_group, $name_group, $order_group);
        flash('success', $id_skill_group ? 'Catégorie mise à jour.' : 'Catégorie ajoutée.');
    }
    header('Location: index.php?page=views_skill_new');
    exit;
}

if (isset($_POST['save_skill'])) {

    $id_skill = !empty($_POST['id_skill']) ? (int) $_POST['id_skill'] : null;
    $skill_name = trim($_POST['skill_name'] ?? '');
    $skill_id_group = (int) ($_POST['skill_id_group'] ?? 0);
    $skill_level = max(0, min(100, (int) ($_POST['skill_level'] ?? 0)));
    $subcategory = trim($_POST['subcategory'] ?? '') ?: null;

    $errors = [];
    if (empty($skill_name) || empty($skill_id_group)) {
        $errors[] = 'Nom et groupe sont obligatoires.';
    }

    if (empty($errors)) {
        $is_update = (bool) $id_skill;
        $id_skill = save_skill($id_skill, $skill_name, $skill_id_group, $skill_level, $subcategory);
        sync_item_profiles('skill', $id_skill, $_POST['profiles'] ?? []);
        flash('success', $is_update ? 'Compétence mise à jour.' : 'Compétence ajoutée.');
        header('Location: index.php?page=views_skill_new');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}

function save_skill_group($id_skill_group, $name_group, $order_group)
{
    global $db;

    $p = [
        'name_group' => $name_group,
        'order_group' => $order_group,
    ];

    if ($id_skill_group) {
        $p['id_skill_group'] = $id_skill_group;
        $sql = "UPDATE skill_group SET name_group = :name_group, order_group = :order_group WHERE id_skill_group = :id_skill_group";
    } else {
        $sql = "INSERT INTO skill_group (name_group, order_group) VALUES (:name_group, :order_group)";
    }

    $req = $db->prepare($sql);
    $req->execute($p);

    return $id_skill_group ?: (int) $db->lastInsertId();
}

function save_skill($id_skill, $skill_name, $skill_id_group, $skill_level, $subcategory = null)
{
    global $db;

    $p = [
        'skill_name' => $skill_name,
        'skill_id_group' => $skill_id_group,
        'skill_level' => $skill_level,
        'subcategory' => $subcategory,
    ];

    if ($id_skill) {
        $p['id_skill'] = $id_skill;
        $sql = "UPDATE skills SET skill_name = :skill_name, skill_id_group = :skill_id_group,
                skill_level = :skill_level, subcategory = :subcategory WHERE id_skill = :id_skill";
    } else {
        $sql = "INSERT INTO skills (skill_name, skill_id_group, skill_level, subcategory)
                VALUES (:skill_name, :skill_id_group, :skill_level, :subcategory)";
    }

    $req = $db->prepare($sql);
    $req->execute($p);

    return $id_skill ?: (int) $db->lastInsertId();
}
