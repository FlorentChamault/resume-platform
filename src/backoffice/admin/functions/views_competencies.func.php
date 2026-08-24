<?php

if (isset($_POST['save_competency'])) {
    $id_competency = !empty($_POST['id_competency']) ? (int) $_POST['id_competency'] : null;
    $icon = trim($_POST['icon'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort_order = (int) ($_POST['sort_order'] ?? 0);

    $errors = [];
    if (empty($icon) || empty($title)) {
        $errors[] = 'Icône et titre sont obligatoires.';
    }

    if (empty($errors)) {
        save_competency($id_competency, $icon, $title, $description, $sort_order);
        flash('success', $id_competency ? 'Compétence mise à jour.' : 'Compétence ajoutée.');
        header('Location: index.php?page=views_competencies');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}

function save_competency($id_competency, $icon, $title, $description, $sort_order)
{
    global $db;

    $p = [
        'icon' => $icon,
        'title' => $title,
        'description' => $description,
        'sort_order' => $sort_order,
    ];

    if ($id_competency) {
        $p['id_competency'] = $id_competency;
        $sql = "UPDATE competencies SET icon = :icon, title = :title, description = :description,
                sort_order = :sort_order WHERE id_competency = :id_competency";
    } else {
        $sql = "INSERT INTO competencies (icon, title, description, sort_order)
                VALUES (:icon, :title, :description, :sort_order)";
    }

    $req = $db->prepare($sql);
    $req->execute($p);
}
