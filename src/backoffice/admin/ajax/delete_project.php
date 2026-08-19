<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

$id = (int) $_POST['id'];
$req = $db->prepare("DELETE FROM projects WHERE id_project = :id");
$req->execute(['id' => $id]);
