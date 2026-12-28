<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Vérifie l'email/mot de passe contre la table admin. Le hash stocké est
// historiquement du SHA1 (legacy) ; on migre silencieusement vers bcrypt
// (password_hash) dès qu'un login SHA1 réussit, sans jamais invalider le
// mot de passe existant de l'utilisateur.
function verify_admin($email, $password)
{
    global $db;

    $req = $db->prepare("SELECT id_admin, password FROM admin WHERE email = :email");
    $req->execute(['email' => $email]);
    $admin = $req->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
        return false;
    }

    $stored = $admin['password'];
    $is_bcrypt = str_starts_with($stored, '$2y$');

    if ($is_bcrypt) {
        if (!password_verify($password, $stored)) {
            return false;
        }
    } else {
        if (!hash_equals($stored, sha1($password))) {
            return false;
        }
        $new_hash = password_hash($password, PASSWORD_BCRYPT);
        $upd = $db->prepare("UPDATE admin SET password = :password WHERE id_admin = :id_admin");
        $upd->execute(['password' => $new_hash, 'id_admin' => $admin['id_admin']]);
    }

    return (int) $admin['id_admin'];
}

// Si TRUST_PROXY=true, un reverse proxy tourne en amont : REMOTE_ADDR
// n'est jamais le vrai visiteur -> on lit X-Forwarded-For, comme côté
// cv.example.com. Le proxy AJOUTE l'IP réelle en dernière position (il
// ne remplace pas un en-tête déjà présent) -> il faut lire le DERNIER
// maillon, pas le premier (sinon un client peut usurper l'IP loggée en
// envoyant lui-même un X-Forwarded-For).
function get_client_ip()
{
    $forwarded = filter_var(getenv('TRUST_PROXY'), FILTER_VALIDATE_BOOLEAN) ? ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '') : '';
    if ($forwarded) {
        $parts = explode(',', $forwarded);
        $ip = trim(end($parts));
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function is_private_ip($ip)
{
    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
}

function resolve_country($ip)
{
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

// Journalise CHAQUE tentative de connexion (réussie ou non) sur le bo —
// distinct des tentatives réussies suivies via $_SESSION, ceci alimente
// l'onglet "bo.example.com" de Monitoring.
function log_login_attempt($email, $success)
{
    global $db;

    $ip = get_client_ip();
    [$country, $country_code] = resolve_country($ip);

    $req = $db->prepare(
        "INSERT INTO login_attempts (email, ip, country, country_code, success)
         VALUES (:email, :ip, :country, :country_code, :success)"
    );
    $req->execute([
        'email' => substr($email, 0, 255),
        'ip' => $ip,
        'country' => $country,
        'country_code' => $country_code,
        'success' => $success ? 1 : 0,
    ]);
}

// Même table blocked_ips que cv.example.com (base partagée) -> une IP
// bloquée pour scan sur le front est aussi bloquée ici, et inversement.
function is_ip_blocked($ip)
{
    global $db;
    $req = $db->prepare("SELECT COUNT(*) FROM blocked_ips WHERE ip = :ip");
    $req->execute(['ip' => $ip]);
    return (int) $req->fetchColumn() > 0;
}

function autoblock_ip($ip, $reason)
{
    global $db;
    $req = $db->prepare("INSERT IGNORE INTO blocked_ips (ip, reason) VALUES (:ip, :reason)");
    $req->execute(['ip' => $ip, 'reason' => $reason]);
}

// Brute-force sur le login bo : bloque l'IP après plusieurs échecs
// rapprochés. Seuil volontairement au-dessus d'une simple faute de frappe
// (un admin qui se trompe 2-3 fois ne doit pas se bloquer lui-même).
function maybe_autoblock_login_ip($ip)
{
    global $db;

    if (is_ip_blocked($ip)) {
        return;
    }

    $req = $db->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = :ip AND success = 0 AND attempted_at >= NOW() - INTERVAL 10 MINUTE");
    $req->execute(['ip' => $ip]);
    $recent_failures = (int) $req->fetchColumn();
    if ($recent_failures >= 6) {
        autoblock_ip($ip, "Auto : $recent_failures échecs de connexion en 10 minutes");
    }
}

// Garde pour les points d'entrée directs (admin/search.php) qui
// bypassent le routing de admin/index.php.
function require_login()
{
    require_same_origin();
    if (empty($_SESSION['admin_id'])) {
        http_response_code(401);
        exit('Unauthorized');
    }
}

// Protection CSRF : les navigateurs joignent Origin à tout POST. S'il ne
// désigne pas le bo, la requête vient d'un autre site (y compris
// cv.example.com, que SameSite=Lax laisserait passer). Le cookie seul ne
// suffit donc pas. quick_add_job.php n'appelle pas cette garde : recevoir un
// POST d'un autre site est son rôle, et il ne fait que préremplir un formulaire.
function require_same_origin()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SERVER['HTTP_ORIGIN'])) {
        return;
    }
    $origin = parse_url($_SERVER['HTTP_ORIGIN']);
    $host = ($origin['host'] ?? '') . (isset($origin['port']) ? ':' . $origin['port'] : '');
    if ($host === '' || strcasecmp($host, $_SERVER['HTTP_HOST'] ?? '') !== 0) {
        http_response_code(403);
        exit('Requête refusée : elle ne vient pas du back-office.');
    }
}

function do_logout()
{
    $_SESSION = [];
    session_destroy();
}
