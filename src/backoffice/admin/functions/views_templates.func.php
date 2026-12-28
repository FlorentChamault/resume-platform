<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Les deux docroots (bo/cv) sont montés dans le même conteneur PHP -> le bo
// peut lister le dossier templates/ de cv directement sur le disque.
define('CV_TEMPLATES_DIR', '/var/www/site/templates');

function get_available_templates_bo()
{
    $slugs = [];
    foreach (scandir(CV_TEMPLATES_DIR) ?: [] as $entry) {
        if ($entry[0] !== '.' && is_file(CV_TEMPLATES_DIR . "/$entry/view.php")) {
            $slugs[] = $entry;
        }
    }
    sort($slugs);
    return $slugs;
}

function get_active_template()
{
    $active = get_settings(['active_template' => ''])['active_template'];
    $available = get_available_templates_bo();
    return in_array($active, $available, true) ? $active : ($available[0] ?? 'kards');
}

if (isset($_POST['set_active_template'])) {
    $requested = post('template');
    if (in_array($requested, get_available_templates_bo(), true)) {
        save_settings(['active_template' => $requested]);
        flash('success', 'Modèle en ligne : ' . ucfirst($requested) . '.');
        redirect_to('views_templates');
    }
    form_failed("Ce modèle n'existe pas.");
}
