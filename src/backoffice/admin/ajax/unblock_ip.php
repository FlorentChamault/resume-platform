<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

$ip = trim($_POST['ip'] ?? '');
if ($ip === '') {
    http_response_code(400);
    exit;
}

$req = $db->prepare("DELETE FROM blocked_ips WHERE ip = :ip");
$req->execute(['ip' => $ip]);
