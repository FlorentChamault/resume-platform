<?php
require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();
require "../../functions/main-functions.php";

	global $db;

	$sql = "SELECT skill_name FROM skills 
			WHERE skill_name LIKE '%".$_GET['query']."%'
			LIMIT 10"; 

	$result = $mysqli->query($sql);

	$json = [];
	while($row = $result->fetch_assoc()){
	     $json[] = $row['skill_name'];
	}

	echo json_encode($json);
?>