<?php
if (isset($_POST['save_colors'])) {

    $colors = [
        'color_accent' => $_POST['color_accent'] ?? '',
        'color_dark' => $_POST['color_dark'] ?? '',
        'color_bg' => $_POST['color_bg'] ?? '',
    ];

    $errors = [];
    foreach ($colors as $key => $value) {
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
            $errors[] = "Couleur invalide pour $key (attendu #rrggbb).";
        }
    }

    if (empty($errors)) {
        save_site_colors($colors);
        flash('success', 'Couleurs mises à jour.');
    } else {
        flash('error', implode(' ', $errors));
    }
    header('Location: index.php?page=views_colors');
    exit;
}

function get_site_colors()
{
    global $db;
    $defaults = ['color_accent' => '#FF0077', 'color_dark' => '#313131', 'color_bg' => '#151515'];
    $req = $db->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('color_accent', 'color_dark', 'color_bg')");
    $colors = $defaults;
    while ($row = $req->fetchObject()) {
        $colors[$row->setting_key] = $row->setting_value;
    }
    return $colors;
}

function save_site_colors(array $colors)
{
    global $db;
    $req = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (:key, :value)
                          ON DUPLICATE KEY UPDATE setting_value = :value2");
    foreach ($colors as $key => $value) {
        $req->execute(['key' => $key, 'value' => $value, 'value2' => $value]);
    }
}
