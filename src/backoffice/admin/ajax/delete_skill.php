<?php

require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();
require "../../functions/main-functions.php";

$db->exec("DELETE FROM `skills` WHERE `id_skill`='{$_POST['id']}'");