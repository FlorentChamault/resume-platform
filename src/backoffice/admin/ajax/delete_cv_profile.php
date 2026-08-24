<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

$id = (int) $_POST['id'];
$req = $db->prepare("DELETE FROM cv_profiles WHERE id_profile = :id");
$req->execute(['id' => $id]);
