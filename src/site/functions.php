<?php

session_start();

// Pas de vraies valeurs de prod en dur ici : ces fallbacks ne servent que
// pour un dev local sans .env, alignés sur .env.example. En prod/CI,
// DB_HOST/DB_NAME/DB_USER/DB_PASS sont toujours fournis par l'environnement
// (docker-compose.yml).
$dbhost = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'cv';
$dbuser = getenv('DB_USER') ?: 'cv_user';
$dbpass = getenv('DB_PASS') ?: 'changeme_local_dev';

// Origine du bo (utilisée pour valider les postMessage de la preview live
// des couleurs, voir inc/header.php) -> à définir dans .env si le
// déploiement n'utilise pas bo.example.com.
if (!defined('BO_BASE_URL')) {
    define('BO_BASE_URL', rtrim(getenv('BO_BASE_URL') ?: 'https://bo.example.com', '/'));
}
// URL publique de ce site lui-même (référencée par ex. dans le footer du PDF).
if (!defined('CV_BASE_URL')) {
    define('CV_BASE_URL', rtrim(getenv('CV_BASE_URL') ?: 'https://cv.example.com', '/'));
}

try{
	$db = new PDO('mysql:host='.$dbhost.';dbname='.$dbname,$dbuser,$dbpass,array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4', PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));
}catch(PDOexception $e){
	die("An error occurred when connecting to the database");
}


// Système de profils CV : $profile_id filtre sur les items rattachés à ce
// profil (table profile_items) ; null (par défaut) = vue complète, comme
// avant. Voir resolve_cv_profile() pour passer d'un slug (?profile=devops
// dans l'URL) à l'id utilisé ici.
//
// Les 4 fonctions get_experiences/get_educations/get_skills/get_projects
// suivent toutes le même squelette (requête filtrée par profil si
// $profile_id fourni, requête complète sinon) -> factorisé ici, chaque
// appelant ne fournit que ses deux variantes de SQL.
function run_profile_filtered_query($sql_all, $sql_filtered, $profile_id){
    global $db;
    if ($profile_id) {
        $req = $db->prepare($sql_filtered);
        $req->execute(['profile_id' => $profile_id]);
        return $req;
    }
    return $db->query($sql_all);
}

// (end_date IS NULL) DESC fait remonter les postes "Présent" en tête (NULL
// trie sinon en dernier avec un simple end_date DESC) ; pinned_top permet
// de choisir lequel passe devant en cas de plusieurs postes "Présent" à la fois.
function get_experiences($profile_id = null){
    $req = run_profile_filtered_query(
        "SELECT * FROM experience ORDER BY (end_date IS NULL) DESC, pinned_top DESC, end_date DESC, start_date DESC;",
        "SELECT experience.* FROM experience
         JOIN profile_items ON profile_items.item_type = 'experience' AND profile_items.item_id = experience.id_job
         WHERE profile_items.profile_id = :profile_id
         ORDER BY (experience.end_date IS NULL) DESC, experience.pinned_top DESC, experience.end_date DESC, experience.start_date DESC;",
        $profile_id
    );

    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
}

// Piste "vie perso" du Changelog (#resume) : voyages, loisirs, moments
// marquants -> pas de notion de profil CV, toujours affichés tels quels.
function get_life_events(){
    global $db;
    return $db->query("SELECT * FROM life_events ORDER BY event_date DESC;")->fetchAll(PDO::FETCH_OBJ);
}

// Skills taguées par poste (admin > Experience) -> tableau [id_job => [skill_name, ...]].
// Non filtré par profil CV : décrit un fait passé (ce qu'on a utilisé à ce
// poste), indépendant de la mise en avant faite par tel ou tel profil.
function get_experience_skills(array $job_ids){
    global $db;
    if (empty($job_ids)) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($job_ids), '?'));
    $req = $db->prepare(
        "SELECT experience_skills.id_job, skills.skill_name
         FROM experience_skills
         JOIN skills ON skills.id_skill = experience_skills.id_skill
         WHERE experience_skills.id_job IN ($placeholders)
         ORDER BY skills.skill_name ASC"
    );
    $req->execute($job_ids);

    $map = [];
    while ($row = $req->fetchObject()) {
        $map[$row->id_job][] = $row->skill_name;
    }
    return $map;
}


// Fusionne Experience + Education (côté "pro", droite) et life_events
// (côté "perso", gauche) en une seule chronologie du Changelog (#resume,
// une ligne centrale unique façon fourel.eu/timeline.css) : tous les
// items sont triés ensemble, plus récent en premier, et gardent juste un
// type + un côté d'affichage. Chaque item porte une vraie période
// [start, end] (education n'a que des années -> bornée au 1er janvier /
// 31 décembre ; un poste toujours en cours (end_date NULL) est traité
// comme "aujourd'hui" ; un événement ponctuel a start = end = sa date).
//
// Un événement ponctuel (voyage, certif...) qui tombe DANS la période
// d'une expérience/formation est positionné juste devant elle plutôt que
// trié par la seule date de fin de cette dernière -> sinon un poste de
// longue durée (ex: avril 2025 - mai 2026) fait paraître "plus récent"
// n'importe quel événement survenu pendant sa durée (ex: voyage en avril
// 2026), même si ce poste continue encore après cet événement.
function build_career_timeline(array $experiences, array $educations, array $life_events){
    $items = [];
    foreach ($experiences as $exp) {
        $items[] = (object) [
            'type' => 'experience',
            'side' => 'right',
            'start' => $exp->start_date ?: $exp->end_date,
            'end' => $exp->end_date ?: date('Y-m-d'),
            'data' => $exp,
        ];
    }
    foreach ($educations as $edu) {
        $items[] = (object) [
            'type' => 'education',
            'side' => 'right',
            'start' => ($edu->start_date_class ?: $edu->end_date_class) . '-01-01',
            'end' => ($edu->end_date_class ?: $edu->start_date_class) . '-12-31',
            'data' => $edu,
        ];
    }
    foreach ($life_events as $event) {
        $items[] = (object) [
            'type' => 'life_event',
            'side' => 'left',
            'start' => $event->event_date,
            'end' => $event->event_date,
            'data' => $event,
        ];
    }

    usort($items, function ($a, $b) {
        $a_is_point = $a->type === 'life_event';
        $b_is_point = $b->type === 'life_event';

        if ($a_is_point && !$b_is_point && $a->start >= $b->start && $a->start <= $b->end) {
            return -1;
        }
        if ($b_is_point && !$a_is_point && $b->start >= $a->start && $b->start <= $a->end) {
            return 1;
        }

        return strcmp($b->end, $a->end);
    });

    return $items;
}

function get_educations($profile_id = null){
    $req = run_profile_filtered_query(
        "SELECT * FROM education;",
        "SELECT education.* FROM education
         JOIN profile_items ON profile_items.item_type = 'education' AND profile_items.item_id = education.id_class
         WHERE profile_items.profile_id = :profile_id;",
        $profile_id
    );

    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
}

// Couleurs personnalisables depuis le bo (Apparence > Couleurs) -> ['color_accent' => '#FF0077', ...].
// Valeur validée en hex à l'enregistrement (bo) ; ici on ne fait que
// retomber sur le défaut si la clé est absente (première install).
function get_site_colors(){
    global $db;
    $defaults = ['color_accent' => '#FF0077', 'color_dark' => '#313131', 'color_bg' => '#151515'];
    $req = $db->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('color_accent', 'color_dark', 'color_bg')");
    $colors = $defaults;
    while ($row = $req->fetchObject()) {
        $colors[$row->setting_key] = $row->setting_value;
    }
    return $colors;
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
function get_skills($profile_id = null){
    $req = run_profile_filtered_query(
        "SELECT skills.*, skill_group.name_group, skill_group.order_group
         FROM skills
         JOIN skill_group ON skill_group.id_skill_group = skills.skill_id_group
         ORDER BY skill_group.order_group ASC, skills.skill_level DESC, skills.skill_name ASC;",
        "SELECT skills.*, skill_group.name_group, skill_group.order_group
         FROM skills
         JOIN skill_group ON skill_group.id_skill_group = skills.skill_id_group
         JOIN profile_items ON profile_items.item_type = 'skill' AND profile_items.item_id = skills.id_skill
         WHERE profile_items.profile_id = :profile_id
         ORDER BY skill_group.order_group ASC, skills.skill_level DESC, skills.skill_name ASC;",
        $profile_id
    );

    $groups = [];
    while ($row = $req->fetchObject()) {
        $groups[$row->name_group][] = $row;
    }
    return $groups;
}

function get_projects($profile_id = null){
    $req = run_profile_filtered_query(
        "SELECT * FROM projects ORDER BY sort_order ASC, id_project DESC;",
        "SELECT projects.* FROM projects
         JOIN profile_items ON profile_items.item_type = 'project' AND profile_items.item_id = projects.id_project
         WHERE profile_items.profile_id = :profile_id
         ORDER BY projects.sort_order ASC, projects.id_project DESC;",
        $profile_id
    );

    $results = [];
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    return $results;
}

function get_enabled_cv_profiles(){
    global $db;
    return $db->query("SELECT * FROM cv_profiles WHERE enabled = 1 ORDER BY sort_order ASC, id_profile ASC;")->fetchAll(PDO::FETCH_OBJ);
}

// Convertit un slug d'URL (?profile=devops) en objet profil, uniquement
// s'il existe et est activé -- sinon null (retombe sur la vue complète).
function resolve_cv_profile($slug){
    if (!$slug) {
        return null;
    }
    global $db;
    $req = $db->prepare("SELECT * FROM cv_profiles WHERE slug = :slug AND enabled = 1");
    $req->execute(['slug' => $slug]);
    $row = $req->fetchObject();
    return $row ?: null;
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

// ============================================================
// Monitoring / tracking des visites
// ============================================================

// Caddy tourne en amont (reverse proxy) : REMOTE_ADDR est toujours l'IP
// locale du proxy, jamais celle du vrai visiteur -> il faut lire
// X-Forwarded-For (posé par défaut par le reverse_proxy de Caddy).
// Caddy AJOUTE l'IP réelle en dernière position de la liste (il ne
// remplace pas un X-Forwarded-For déjà présent) -> c'est le DERNIER
// maillon qu'il faut lire, pas le premier : un visiteur peut envoyer son
// propre "X-Forwarded-For: 1.2.3.4" pour usurper n'importe quelle IP si on
// se fie au premier élément (contournement du blocage, pollution des logs).
function get_client_ip(){
    $forwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
    if ($forwarded) {
        $parts = explode(',', $forwarded);
        $ip = trim(end($parts));
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function is_private_ip($ip){
    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
}

function is_ip_blocked($ip){
    global $db;
    $req = $db->prepare("SELECT COUNT(*) FROM blocked_ips WHERE ip = :ip");
    $req->execute(['ip' => $ip]);
    return (int) $req->fetchColumn() > 0;
}

// Garde partagée pour les pages HTML (index.php, article.php) : redirige
// vers la page piège. Centralisée pour éviter qu'un futur point d'entrée
// oublie la vérification (déjà arrivé une fois entre les pages HTML et
// export.php/track_click.php, qui répondent en 403 sec au lieu de rediriger).
function enforce_ip_block_or_redirect(){
    if (is_ip_blocked(get_client_ip())) {
        header('Location: /blocked.php');
        exit;
    }
}

// Même garde pour les endpoints techniques (pas de page piège, juste 403).
function enforce_ip_block_or_403(){
    if (is_ip_blocked(get_client_ip())) {
        http_response_code(403);
        exit('Forbidden');
    }
}

// [country, country_code] ou [null, null] si IP privée / échec / timeout.
function resolve_country($ip){
    if (is_private_ip($ip)) {
        return [null, null];
    }
    $ch = curl_init("http://ip-api.com/json/" . urlencode($ip) . "?fields=status,country,countryCode");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 2);
    $res = curl_exec($ch);
    curl_close($ch);
    if (!$res) {
        return [null, null];
    }
    $data = json_decode($res, true);
    if (!$data || ($data['status'] ?? '') !== 'success') {
        return [null, null];
    }
    return [$data['country'] ?? null, $data['countryCode'] ?? null];
}

// Une ligne `visits` par session (pas de doublon si plusieurs pages vues
// pendant la même visite) ; l'id est gardé en session pour lier les clics.
// Le pays n'est PAS résolu ici : resolve_country() fait un appel HTTP
// sortant (jusqu'à 2s) qui retarderait le rendu de la page pour rien —
// voir finalize_visit_country(), appelée après l'envoi de la réponse.
function log_visit($path){
    global $db;

    if (!empty($_SESSION['visit_id'])) {
        return;
    }

    $ip = substr(get_client_ip(), 0, 45);

    $req = $db->prepare(
        "INSERT INTO visits (ip, path, user_agent)
         VALUES (:ip, :path, :user_agent)"
    );
    $req->execute([
        'ip' => $ip,
        'path' => $path,
        'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);

    $_SESSION['visit_id'] = (int) $db->lastInsertId();
}

// A appeler en toute fin de script, idéalement après fastcgi_finish_request()
// (voir index.php/article.php) pour ne pas faire attendre le visiteur sur
// l'appel réseau de géolocalisation.
function finalize_visit_country(){
    global $db;

    if (empty($_SESSION['visit_id'])) {
        return;
    }

    $req = $db->prepare("SELECT ip FROM visits WHERE id_visit = :id");
    $req->execute(['id' => $_SESSION['visit_id']]);
    $ip = $req->fetchColumn();
    if (!$ip) {
        return;
    }

    [$country, $country_code] = resolve_country($ip);
    if ($country === null) {
        return;
    }

    $upd = $db->prepare("UPDATE visits SET country = :country, country_code = :country_code WHERE id_visit = :id");
    $upd->execute(['country' => $country, 'country_code' => $country_code, 'id' => $_SESSION['visit_id']]);
}

function log_click($label){
    global $db;

    if (empty($_SESSION['visit_id'])) {
        return;
    }

    $req = $db->prepare("INSERT INTO visit_clicks (visit_id, label) VALUES (:visit_id, :label)");
    $req->execute([
        'visit_id' => $_SESSION['visit_id'],
        'label' => substr($label, 0, 255),
    ]);
}
