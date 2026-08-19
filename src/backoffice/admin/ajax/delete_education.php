<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

$id = $_POST['id'];
$db->exec("DELETE FROM `education` WHERE `id_class` = $id ");
