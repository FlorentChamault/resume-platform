<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'functions.php';
enforce_ip_block_or_redirect();

// admin_preview=1 : chargé dans l'iframe du Customizer couleurs (bo) ->
// pas une vraie visite, ne pas polluer les stats.
if (empty($_GET['admin_preview'])) {
    log_visit($_SERVER['REQUEST_URI'] ?? '/');
}

$profile = get_profile()[0] ?? null;
$socials = get_social_links($profile);
$site_colors = get_site_colors();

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

include 'inc/header.php';
include 'inc/nav.php';
include 'inc/hero.php';
include 'inc/about.php';
include 'inc/resume.php';
include 'inc/skills.php';
include 'inc/portfolio.php';
include 'inc/competencies.php';
include 'inc/contact.php';
include 'inc/footer.php';

// La page est déjà envoyée au visiteur à ce stade (si le SAPI le permet) ;
// la résolution du pays (appel réseau externe) se fait après coup, sans
// retarder le rendu.
if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}
finalize_visit_country();
