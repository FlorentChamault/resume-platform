<?php

session_start();

$dbhost = getenv('DB_HOST') ?: 'REDACTED_DB_HOST';
$dbname = getenv('DB_NAME') ?: 'cv';
$dbuser = getenv('DB_USER') ?: 'cv_user';
$dbpass = getenv('DB_PASS') ?: 'REDACTED_DB_PASSWORD';


try{
	$db = new PDO('mysql:host='.$dbhost.';dbname='.$dbname,$dbuser,$dbpass,array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8', PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));
}catch(PDOexception $e){
	die("An error occurred when connecting to the database");
}


function get_experiences(){

    global $db;
    
    $req = $db ->query("SELECT * FROM experience ORDER BY end_date DESC;");
    
    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
    }
    
    
function get_educations(){
    global $db;

    $req = $db ->query("SELECT *  FROM education;");

    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
}

function get_profile(){
    global $db;

    $req = $db ->query("SELECT *  FROM profile;");

    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
}

// Retourne les compétences groupées par groupe (name_group), triées par
// order_group puis par niveau décroissant à l'intérieur d'un groupe.
function get_skills(){
    global $db;

    $req = $db->query(
        "SELECT skills.*, skill_group.name_group, skill_group.order_group
         FROM skills
         JOIN skill_group ON skill_group.id_skill_group = skills.skill_id_group
         ORDER BY skill_group.order_group ASC, skills.skill_level DESC, skills.skill_name ASC;"
    );

    $groups = [];
    while ($row = $req->fetchObject()) {
        $groups[$row->name_group][] = $row;
    }
    return $groups;
}

function get_projects(){
    global $db;

    $req = $db->query("SELECT * FROM projects ORDER BY sort_order ASC, id_project DESC;");

    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
}

function get_project_by_slug($slug){
    global $db;

    $req = $db->prepare("SELECT * FROM projects WHERE slug = :slug LIMIT 1");
    $req->execute(['slug' => $slug]);
    $row = $req->fetchObject();
    return $row ?: null;
}

// Les 3 colonnes social_network1/2/3 contiennent parfois de vieilles
// valeurs de test ("adsd", "das"...) plutôt que de vraies URLs -> on ne
// garde que ce qui ressemble à un lien réel.
function get_social_links($profile){
    $icons = ['fa-linkedin', 'fa-instagram', 'fa-globe'];
    $raw = [
        $profile->social_network1 ?? null,
        $profile->social_network2 ?? null,
        $profile->social_network3 ?? null,
    ];
    $links = [];
    foreach ($raw as $i => $url) {
        if (!$url || !(str_starts_with($url, 'http') || str_contains($url, '.'))) {
            continue;
        }
        $links[] = [
            'url' => str_starts_with($url, 'http') ? $url : 'https://' . $url,
            'icon' => $icons[$i] ?? 'fa-link',
        ];
    }
    return $links;
}

function format_month_year($date){
    if (empty($date) || $date === '0000-00-00') return '';
    $ts = strtotime($date);
    if (!$ts) return '';
    $months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
    return $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

function get_competencies(){
    global $db;

    $req = $db->query("SELECT * FROM competencies ORDER BY sort_order ASC, id_competency ASC;");

    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
}
