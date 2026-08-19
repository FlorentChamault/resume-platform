<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

$id = (int) $_POST['id'];
$req = $db->prepare("DELETE FROM competencies WHERE id_competency = :id");
$req->execute(['id' => $id]);
