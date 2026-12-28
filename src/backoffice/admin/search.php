<?php
// Recherche du bo (Ctrl K) : renvoie en JSON les écrans et les éléments qui
// contiennent ?q=. Sert aussi à garder la session ouverte pendant une longue
// saisie (voir assets/js/bo.js).
require 'functions/db_connect.php';
require 'functions/auth.func.php';
require 'functions/main.func.php';
require 'functions/screens.func.php';
require 'functions/ui.func.php';
require_login();

// écran => [table, clé, titre, sous-titre, autres colonnes lues]
$sources = [
    'views_job_board' => ['job_postings', 'id_posting', 'title', 'company', ['location', 'source', 'notes', 'description']],
    'views_messages' => ['contact_messages', 'id_message', 'name', 'subject', ['email', 'message']],
    'views_experience' => ['experience', 'id_job', 'job_title', 'company_name', ['history', 'description']],
    'views_education' => ['education', 'id_class', 'class_title', 'school_name', []],
    'views_skill_new' => ['skills', 'id_skill', 'skill_name', 'subcategory', []],
    'views_projects' => ['projects', 'id_project', 'title', 'category', ['excerpt', 'content']],
    'views_competencies' => ['competencies', 'id_competency', 'title', 'description', []],
    'views_life_events' => ['life_events', 'id_event', 'title', 'description', []],
    'views_cv_profiles' => ['cv_profiles', 'id_profile', 'name', 'slug', []],
];

$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$results = [];
foreach (SCREENS as $page => $screen) {
    if ($q === '' || mb_stripos($screen['title'], $q) !== false) {
        $results[] = ['url' => url_to($page), 'title' => $screen['title'], 'kind' => 'Écran', 'sub' => ''];
    }
}
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    foreach ($sources as $page => [$table, $pk, $title, $sub, $others]) {
        $columns = array_merge([$title, $sub], $others);
        $where = implode(' OR ', array_map(fn($c) => "$c LIKE ?", $columns));
        // Ce qui porte le mot dans son titre passe avant ce qui le contient ailleurs.
        $rows = fetch_objects("SELECT $pk AS id, $title AS title, $sub AS sub FROM $table WHERE $where ORDER BY ($title LIKE ?) DESC, $pk DESC LIMIT 6",
            array_fill(0, count($columns) + 1, $like));
        foreach ($rows as $row) {
            $results[] = ['url' => url_to($page, ['id' => $row->id]), 'title' => $row->title, 'kind' => SCREENS[$page]['title'], 'sub' => mb_strimwidth((string) $row->sub, 0, 80, '…')];
        }
    }
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
echo json_encode(array_slice($results, 0, 30), JSON_INVALID_UTF8_SUBSTITUTE);
