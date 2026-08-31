<?php

session_start();

$dbhost = getenv('DB_HOST') ?: 'REDACTED_DB_HOST';
$dbname = getenv('DB_NAME') ?: 'cv';
$dbuser = getenv('DB_USER') ?: 'cv_user';
$dbpass = getenv('DB_PASS') ?: 'REDACTED_DB_PASSWORD';


try{
	$db = new PDO('mysql:host='.$dbhost.';dbname='.$dbname,$dbuser,$dbpass,array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4', PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));
}catch(PDOexception $e){
	die("An error occurred when connecting to the database");
}
