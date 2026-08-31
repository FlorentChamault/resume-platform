<?php

if (isset($_POST['save_life_event'])) {
    $id_event = !empty($_POST['id_event']) ? (int) $_POST['id_event'] : null;
    $icon = trim($_POST['icon'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');

    $errors = [];
    if (empty($icon) || empty($title) || empty($event_date)) {
        $errors[] = 'Icône, titre et date sont obligatoires.';
    }

    if (empty($errors)) {
        save_life_event($id_event, $icon, $title, $description, $event_date);
        flash('success', $id_event ? 'Événement mis à jour.' : 'Événement ajouté.');
        header('Location: index.php?page=views_life_events');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}

function get_life_events()
{
    global $db;
    return $db->query("SELECT * FROM life_events ORDER BY event_date DESC;")->fetchAll(PDO::FETCH_OBJ);
}

function save_life_event($id_event, $icon, $title, $description, $event_date)
{
    global $db;

    $p = [
        'icon' => $icon,
        'title' => $title,
        'description' => $description,
        'event_date' => $event_date,
    ];

    if ($id_event) {
        $p['id_event'] = $id_event;
        $sql = "UPDATE life_events SET icon = :icon, title = :title, description = :description,
                event_date = :event_date WHERE id_event = :id_event";
    } else {
        $sql = "INSERT INTO life_events (icon, title, description, event_date)
                VALUES (:icon, :title, :description, :event_date)";
    }

    $req = $db->prepare($sql);
    $req->execute($p);
}
