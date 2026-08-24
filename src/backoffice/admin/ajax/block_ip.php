<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

$ip = trim($_POST['ip'] ?? '');
if ($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP)) {
    http_response_code(400);
    exit;
}

$req = $db->prepare("INSERT IGNORE INTO blocked_ips (ip, reason) VALUES (:ip, :reason)");
$req->execute(['ip' => $ip, 'reason' => trim($_POST['reason'] ?? '') ?: null]);
