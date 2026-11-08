<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'functions.php';

// /sitemap.xml et /robots.txt n'ont pas de route nginx dédiée ->
// interceptés ici via try_files (voir nginx/conf.d), avant tout
// log/blocage : un crawler qui vient les chercher n'est ni une "visite"
// ni à bloquer comme un scan de chemin suspect. robots.txt reste
// dynamique (plutôt qu'un fichier statique) pour que la ligne Sitemap
// utilise CV_BASE_URL au lieu d'un domaine en dur.
$request_path = rtrim(strtok($_SERVER['REQUEST_URI'] ?? '', '?'), '/');
if ($request_path === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo generate_sitemap_xml();
    exit;
}
if ($request_path === '/robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\n";
    echo "Disallow: /blocked.php\n";
    echo "Disallow: /game.php\n";
    echo "Disallow: /export.php\n";
    echo "Disallow: /track_click.php\n";
    echo "Disallow: /submit_score.php\n";
    echo "Disallow: /scores.php\n";
    echo "Allow: /\n\n";
    echo "Sitemap: " . CV_BASE_URL . "/sitemap.xml\n";
    exit;
}

enforce_ip_block_or_redirect();

// admin_preview=1 : chargé dans l'iframe du Customizer couleurs (bo) ->
// pas une vraie visite, ne pas polluer les stats.
if (empty($_GET['admin_preview'])) {
    log_visit($_SERVER['REQUEST_URI'] ?? '/');
}

$profile = get_profile()[0] ?? null;
$socials = get_social_links($profile);
$site_colors = get_site_colors();
$seo_settings = get_seo_settings();
$page_image = !empty($seo_settings['seo_og_image']) ? $seo_settings['seo_og_image'] : ($profile->photo ?? '');
$page_description = !empty($seo_settings['seo_meta_description']) ? $seo_settings['seo_meta_description'] : null;
// Canonical vers la vue complète : ?profile=X reste indexable (contenu
// réel) mais ne doit pas être vu comme une page distincte dupliquée.
$page_canonical = CV_BASE_URL . '/';

// Profils CV : ?profile=devops filtre expérience/formation/skills/projets
// sur ce qui a été rattaché à ce profil dans le bo. Profil inconnu ou
// désactivé -> retombe silencieusement sur la vue complète.
$cv_profile = resolve_cv_profile($_GET['profile'] ?? null);
$cv_profiles = get_enabled_cv_profiles();
$cv_profile_id = $cv_profile->id_profile ?? null;

$skills = get_skills($cv_profile_id);
$experiences = get_experiences($cv_profile_id);
$experience_skills = get_experience_skills(array_column($experiences, 'id_job'));
$educations = get_educations($cv_profile_id);
$life_events = get_life_events();
$career_timeline = build_career_timeline($experiences, $educations, $life_events);
$competencies = get_competencies();
$projects = get_projects($cv_profile_id);

// Aiguillage template (bo > Templates, ou ?template_preview=X) : toutes
// les données ci-dessus sont déjà prêtes, seule la présentation change.
$active_template = resolve_active_template();
include "templates/{$active_template}/view.php";

// La page est déjà envoyée au visiteur à ce stade (si le SAPI le permet) ;
// la résolution du pays (appel réseau externe) se fait après coup, sans
// retarder le rendu.
if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}
finalize_visit_country();
