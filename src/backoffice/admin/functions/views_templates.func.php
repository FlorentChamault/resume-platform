<?php
// Les deux docroots (bo/cv) sont montés dans le même conteneur PHP -> le bo
// peut lister le dossier templates/ de cv directement en filesystem, pas
// besoin de dupliquer functions.php de cv juste pour ça.
define('CV_TEMPLATES_DIR', '/var/www/site/templates');

function get_available_templates_bo()
{
    $slugs = [];
    foreach (scandir(CV_TEMPLATES_DIR) ?: [] as $entry) {
        if ($entry[0] === '.') { continue; }
        if (is_file(CV_TEMPLATES_DIR . "/$entry/view.php")) { $slugs[] = $entry; }
    }
    sort($slugs);
    return $slugs;
}

function get_active_template()
{
    global $db;
    $req = $db->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'active_template'");
    $req->execute();
    $active = $req->fetchColumn();
    $available = get_available_templates_bo();
    if ($active && in_array($active, $available, true)) {
        return $active;
    }
    return $available[0] ?? 'kards';
}

if (isset($_POST['set_active_template'])) {
    $requested = $_POST['template'] ?? '';
    $available = get_available_templates_bo();
    if (in_array($requested, $available, true)) {
        $req = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('active_template', :value)
                              ON DUPLICATE KEY UPDATE setting_value = :value2");
        $req->execute(['value' => $requested, 'value2' => $requested]);
        flash('success', 'Template actif mis à jour : ' . htmlspecialchars($requested));
    } else {
        flash('error', 'Template invalide.');
    }
    header('Location: index.php?page=views_templates');
    exit;
}
