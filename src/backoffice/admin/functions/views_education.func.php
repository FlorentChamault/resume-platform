<?php
if (isset($_POST['save_education'])) {

    $id_class = !empty($_POST['id_class']) ? (int) $_POST['id_class'] : null;
    $class_title = trim($_POST['class_title'] ?? '');
    $school_name = trim($_POST['school_name'] ?? '');
    $start_date_class = !empty($_POST['start_date_class']) ? (int) $_POST['start_date_class'] : null;
    $end_date_class = !empty($_POST['end_date_class']) ? (int) $_POST['end_date_class'] : null;

    $errors = [];
    if (empty($class_title) || empty($school_name)) {
        $errors[] = 'Classe et École sont obligatoires.';
    }

    if (empty($errors)) {
        $is_update = (bool) $id_class;
        $id_class = save_education($id_class, $class_title, $school_name, $start_date_class, $end_date_class);
        sync_item_profiles('education', $id_class, $_POST['profiles'] ?? []);
        flash('success', $is_update ? 'Formation mise à jour.' : 'Formation ajoutée.');
        header('Location: index.php?page=views_education');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}

function save_education($id_class, $class_title, $school_name, $start_date_class, $end_date_class)
{
    global $db;

    $p = [
        'class_title' => $class_title,
        'school_name' => $school_name,
        'start_date_class' => $start_date_class,
        'end_date_class' => $end_date_class,
    ];

    if ($id_class) {
        $p['id_class'] = $id_class;
        $sql = "UPDATE education SET class_title = :class_title, school_name = :school_name,
                start_date_class = :start_date_class, end_date_class = :end_date_class
                WHERE id_class = :id_class";
    } else {
        $sql = "INSERT INTO education (class_title, school_name, start_date_class, end_date_class)
                VALUES (:class_title, :school_name, :start_date_class, :end_date_class)";
    }

    $req = $db->prepare($sql);
    $req->execute($p);

    return $id_class ?: (int) $db->lastInsertId();
}
