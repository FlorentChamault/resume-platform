<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

// ON DELETE CASCADE sur skills.skill_id_group -> supprime aussi les skills
// de cette catégorie (confirmation côté JS avant l'appel).
$id = (int) $_POST['id'];
$req = $db->prepare("DELETE FROM skill_group WHERE id_skill_group = :id");
$req->execute(['id' => $id]);
