<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

function get_visit_stats()
{
    global $db;

    $total = (int) $db->query("SELECT COUNT(*) FROM visits")->fetchColumn();
    $unique_ips = (int) $db->query("SELECT COUNT(DISTINCT ip) FROM visits")->fetchColumn();
    $today = (int) $db->query("SELECT COUNT(*) FROM visits WHERE DATE(visited_at) = CURDATE()")->fetchColumn();
    $total_clicks = (int) $db->query("SELECT COUNT(*) FROM visit_clicks")->fetchColumn();

    return [
        'total' => $total,
        'unique_ips' => $unique_ips,
        'today' => $today,
        'total_clicks' => $total_clicks,
    ];
}

function get_visits_per_day($days = 30)
{
    global $db;

    $req = $db->prepare(
        "SELECT DATE(visited_at) AS day, COUNT(*) AS count
         FROM visits
         WHERE visited_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
         GROUP BY DATE(visited_at)
         ORDER BY day ASC"
    );
    $req->execute(['days' => $days]);
    $byDay = [];
    foreach ($req->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $byDay[$row['day']] = (int) $row['count'];
    }

    // On complète les jours sans visite à 0 pour un graph continu.
    $labels = [];
    $counts = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $labels[] = $day;
        $counts[] = $byDay[$day] ?? 0;
    }

    return ['labels' => $labels, 'counts' => $counts];
}

function get_top_countries($limit = 8)
{
    global $db;

    $req = $db->prepare(
        "SELECT COALESCE(country, 'Inconnu') AS country, COUNT(*) AS count
         FROM visits
         GROUP BY country
         ORDER BY count DESC
         LIMIT :limit"
    );
    $req->bindValue('limit', $limit, PDO::PARAM_INT);
    $req->execute();
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function get_blocked_ips()
{
    global $db;
    return $db->query("SELECT * FROM blocked_ips ORDER BY blocked_at DESC")->fetchAll(PDO::FETCH_OBJ);
}

// Set d'IPs bloquées, pour marquer rapidement les lignes déjà bloquées
// dans le tableau des visites sans refaire une requête par ligne.
function get_blocked_ip_set()
{
    global $db;
    return array_flip($db->query("SELECT ip FROM blocked_ips")->fetchAll(PDO::FETCH_COLUMN));
}

function get_game_plays_count()
{
    global $db;
    return (int) $db->query("SELECT COUNT(*) FROM game_scores")->fetchColumn();
}

// ============================================================
// Tentatives de connexion au bo (onglet "bo.example.com")
// ============================================================

function get_login_stats()
{
    global $db;

    $total = (int) $db->query("SELECT COUNT(*) FROM login_attempts")->fetchColumn();
    $failed = (int) $db->query("SELECT COUNT(*) FROM login_attempts WHERE success = 0")->fetchColumn();
    $unique_ips = (int) $db->query("SELECT COUNT(DISTINCT ip) FROM login_attempts")->fetchColumn();
    $today = (int) $db->query("SELECT COUNT(*) FROM login_attempts WHERE DATE(attempted_at) = CURDATE()")->fetchColumn();

    return [
        'total' => $total,
        'failed' => $failed,
        'unique_ips' => $unique_ips,
        'today' => $today,
    ];
}

function get_login_attempts_per_day($days = 30)
{
    global $db;

    $req = $db->prepare(
        "SELECT DATE(attempted_at) AS day,
                SUM(success = 1) AS success_count,
                SUM(success = 0) AS failed_count
         FROM login_attempts
         WHERE attempted_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
         GROUP BY DATE(attempted_at)
         ORDER BY day ASC"
    );
    $req->execute(['days' => $days]);
    $byDay = [];
    foreach ($req->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $byDay[$row['day']] = ['success' => (int) $row['success_count'], 'failed' => (int) $row['failed_count']];
    }

    $labels = [];
    $success = [];
    $failed = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $labels[] = $day;
        $success[] = $byDay[$day]['success'] ?? 0;
        $failed[] = $byDay[$day]['failed'] ?? 0;
    }

    return ['labels' => $labels, 'success' => $success, 'failed' => $failed];
}

function get_recent_login_attempts($limit = 100)
{
    global $db;
    $req = $db->prepare("SELECT * FROM login_attempts ORDER BY attempted_at DESC LIMIT :limit");
    $req->bindValue('limit', $limit, PDO::PARAM_INT);
    $req->execute();
    return $req->fetchAll(PDO::FETCH_OBJ);
}

function get_recent_visits($limit = 100)
{
    global $db;

    $req = $db->prepare("SELECT * FROM visits ORDER BY visited_at DESC LIMIT :limit");
    $req->bindValue('limit', $limit, PDO::PARAM_INT);
    $req->execute();
    $visits = $req->fetchAll(PDO::FETCH_OBJ);

    if (empty($visits)) {
        return [];
    }

    $ids = array_map(fn($v) => $v->id_visit, $visits);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $clicksReq = $db->prepare("SELECT visit_id, label FROM visit_clicks WHERE visit_id IN ($placeholders) ORDER BY clicked_at ASC");
    $clicksReq->execute($ids);

    $clicksByVisit = [];
    foreach ($clicksReq->fetchAll(PDO::FETCH_OBJ) as $click) {
        $clicksByVisit[$click->visit_id][] = $click->label;
    }

    foreach ($visits as $visit) {
        $visit->clicks = $clicksByVisit[$visit->id_visit] ?? [];
    }

    return $visits;
}

// ============================================================
// Blocage d'adresses
// ============================================================

if (isset($_POST['block_ip'])) {
    $ip = post('ip');
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        form_failed('Adresse IP invalide.');
    } elseif ($ip === get_client_ip()) {
        // Elle bloquerait aussi la prochaine connexion au bo.
        form_failed("C'est ton adresse actuelle : la bloquer t'empêcherait de te reconnecter.");
    } else {
        autoblock_ip($ip, 'Bloquée à la main');
        flash('success', "Adresse $ip bloquée.");
        redirect_to('monitoring');
    }
}

if (isset($_POST['unblock_ip'])) {
    $db->prepare("DELETE FROM blocked_ips WHERE ip = :ip")->execute(['ip' => post('ip')]);
    flash('success', 'Adresse débloquée.');
    redirect_to('monitoring');
}
