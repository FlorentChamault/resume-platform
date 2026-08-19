<?php

if (isset($_POST['post_competency'])) {
    $icon = htmlspecialchars(trim($_POST['icon']));
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $sort_order = (int) ($_POST['sort_order'] ?? 0);

    $errors = [];
    if (empty($icon) || empty($title)) {
        $errors[] = 'Icône et titre sont obligatoires.';
    }

    if (empty($errors)) {
        global $db;
        $p = [
            'icon' => $icon,
            'title' => $title,
            'description' => $description,
            'sort_order' => $sort_order,
        ];
        $sql = "INSERT INTO competencies (icon, title, description, sort_order)
                VALUES (:icon, :title, :description, :sort_order)";
        $req = $db->prepare($sql);
        $req->execute($p);
        header('Location: index.php?page=views_competencies');
        exit;
    }
}
