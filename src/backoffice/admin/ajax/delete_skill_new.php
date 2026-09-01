<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

$id = (int) $_POST['id'];
$req = $db->prepare("DELETE FROM skills WHERE id_skill = :id");
$req->execute(['id' => $id]);