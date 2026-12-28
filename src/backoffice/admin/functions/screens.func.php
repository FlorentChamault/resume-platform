<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Registre des écrans : alimente le menu, l'aiguillage et la recherche.
// Ajouter un écran = une ligne ici, pages/<clé>.php et, s'il enregistre
// quelque chose, functions/<handler>.func.php.
//   group   : intertitre du menu ('' = en tête, null = bas du menu)
//   single  : true = pas de liste, l'écran occupe toute la largeur
//   handler : fichier de functions/ à charger (défaut : la clé), false = aucun
//   count   : table à compter dans le menu
//   icons   : charge Font Awesome 4 et le sélecteur d'icônes
const DEFAULT_SCREEN = 'views_job_board';
const SCREENS = [
    'views_job_board' => ['group' => '', 'title' => 'Candidatures'],
    'views_messages' => ['group' => '', 'title' => 'Messages'],
    'views_cv_document' => ['group' => '', 'title' => 'CV de base', 'single' => true],
    'views_profile' => ['group' => 'CV', 'title' => 'Profil', 'single' => true],
    'views_experience' => ['group' => 'CV', 'title' => 'Expériences', 'count' => 'experience'],
    'views_education' => ['group' => 'CV', 'title' => 'Formations', 'count' => 'education'],
    'views_skill_new' => ['group' => 'CV', 'title' => 'Compétences', 'count' => 'skills'],
    'views_projects' => ['group' => 'CV', 'title' => 'Projets', 'count' => 'projects'],
    'views_competencies' => ['group' => 'CV', 'title' => 'Passions', 'count' => 'competencies', 'icons' => true],
    'views_life_events' => ['group' => 'CV', 'title' => 'Voyages et loisirs', 'count' => 'life_events', 'icons' => true],
    'views_cv_profiles' => ['group' => 'Site public', 'title' => 'Versions du CV', 'count' => 'cv_profiles'],
    'views_templates' => ['group' => 'Site public', 'title' => 'Modèle', 'single' => true],
    'views_colors' => ['group' => 'Site public', 'title' => 'Couleurs', 'single' => true],
    'views_seo' => ['group' => 'Site public', 'title' => 'Référencement', 'single' => true],
    'views_previews' => ['group' => 'Site public', 'title' => 'Aperçu du site', 'single' => true, 'handler' => false],
    'monitoring' => ['group' => 'Activité', 'title' => 'Visites', 'single' => true],
    'monitoring_logins' => ['group' => 'Activité', 'title' => 'Connexions', 'single' => true, 'handler' => 'monitoring'],
    'views_account' => ['group' => null, 'title' => 'Mon compte', 'single' => true],
];

// Écran demandé par l'URL, null s'il n'existe pas.
function requested_screen()
{
    $page = $_GET['page'] ?? '';
    if ($page === '' || $page === 'home') {
        return DEFAULT_SCREEN;
    }
    return is_string($page) && isset(SCREENS[$page]) ? $page : null;
}

// Nombres affichés dans le menu, en une seule requête.
function get_menu_counts()
{
    global $db;
    $parts = [
        "(SELECT COUNT(*) FROM job_postings WHERE status = 'to_apply') AS views_job_board",
        "(SELECT COUNT(*) FROM contact_messages WHERE is_read = 0) AS views_messages",
    ];
    foreach (SCREENS as $page => $screen) {
        if (isset($screen['count'])) {
            $parts[] = "(SELECT COUNT(*) FROM {$screen['count']}) AS $page";
        }
    }
    return array_map('intval', $db->query('SELECT ' . implode(', ', $parts))->fetch(PDO::FETCH_ASSOC));
}
