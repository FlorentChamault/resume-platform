<?php
if (isset($_POST['save_colors'])) {

    $colors = [];
    foreach (array_keys(get_site_colors()) as $key) {
        $colors[$key] = $_POST[$key] ?? '';
    }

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
    $defaults = [
        'color_accent' => '#FF0077',
        'color_accent_hover' => '#cc005f',
        'color_dark' => '#313131',
        'color_bg' => '#151515',
        'color_bg_light' => '#ebebeb',
        'color_muted' => '#888888',
        'color_light' => '#FFFFFF',
        'color_border' => '#d8d8d8',
    ];
    $req = $db->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('" . implode("','", array_keys($defaults)) . "')");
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
