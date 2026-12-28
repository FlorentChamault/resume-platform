<?php

// Témoin vérifié par functions/*.func.php : nginx sert tout admin/, ces
// fichiers étaient donc exécutables par URL, sans passer par le login.
define('BO_ENTRY', true);

// Les erreurs vont dans les logs du conteneur, jamais dans la page.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Un reverse proxy peut terminer le TLS en amont -> on lit X-Forwarded-Proto.
session_set_cookie_params([
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || !empty($_SERVER['HTTPS']),
]);
session_start();

// Pas de vraies valeurs de prod en dur ici : ces fallbacks ne servent que
// pour un dev local sans .env, alignés sur .env.example. En prod/CI,
// DB_HOST/DB_NAME/DB_USER/DB_PASS sont toujours fournis par l'environnement
// (docker-compose.yml).
$dbhost = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'cv';
$dbuser = getenv('DB_USER') ?: 'cv_user';
$dbpass = getenv('DB_PASS') ?: 'changeme_local_dev';

// URL publique du site CV (utilisée pour les aperçus d'images/preview live
// dans le bo) -> à définir dans .env si le déploiement n'utilise pas
// cv.example.com.
if (!defined('CV_BASE_URL')) {
    define('CV_BASE_URL', rtrim(getenv('CV_BASE_URL') ?: 'https://cv.example.com', '/'));
}

// URL publique du bo lui-même (utilisée par le bookmarklet du Job Board,
// qui doit pointer vers quick_add_job.php quel que soit le déploiement).
if (!defined('BO_BASE_URL')) {
    define('BO_BASE_URL', rtrim(getenv('BO_BASE_URL') ?: 'https://bo.example.com', '/'));
}

try{
	$db = new PDO('mysql:host='.$dbhost.';dbname='.$dbname,$dbuser,$dbpass,array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4', PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
}catch(PDOException $e){
	error_log('BO, connexion à la base : ' . $e->getMessage());
	http_response_code(503);
	die("An error occurred when connecting to the database");
}
