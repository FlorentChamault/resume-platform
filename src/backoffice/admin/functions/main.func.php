<?php
function get_experiences(){

global $db;

$req = $db ->query("SELECT * FROM experience ORDER BY end_date DESC;");

$results = [];
while($rows = $req->fetchObject()){
	$results[] = $rows;
}
return $results;
}


function get_educations(){
	global $db;

	$req = $db ->query("SELECT *  FROM education;");

	$results = [];
	while($rows = $req->fetchObject()){
		$results[] = $rows;
	}
	return $results;
}

function get_profile(){
	global $db;

	$req = $db ->query("SELECT *  FROM profile;");

	$results = [];
	while($rows = $req->fetchObject()){
		$results[] = $rows;
	}
	return $results;
}

function get_groups_skills(){

global $db;

$req = $db ->query("SELECT * FROM skill_group;");

$results = [];
while($rows = $req->fetchObject()){
	$results[] = $rows;
}
return $results;
}

function get_skills_test(){

global $db;

$req = $db ->query("SELECT * , skill_name, name_group, GROUP_CONCAT(skill_level) as level, GROUP_CONCAT(skill_name) as name_skill FROM skills, skill_group WHERE id_skill_group=skill_id_group GROUP BY skill_group.name_group;");

$results = [];
while($rows = $req->fetchObject()){
	$results[] = $rows;
}
return $results;
}

function get_skills_by_group(){

global $db;

$req = $db ->query("SELECT *,name_group  FROM skills, skill_group WHERE id_skill_group=skill_id_group;");

$results = [];
while($rows = $req->fetchObject()){
	$results[] = $rows;
}
return $results;
}


function get_projects(){
	global $db;
	$req = $db->query("SELECT * FROM projects ORDER BY sort_order ASC, id_project DESC;");
	return $req->fetchAll(PDO::FETCH_OBJ);
}

function get_competencies(){
	global $db;
	$req = $db->query("SELECT * FROM competencies ORDER BY sort_order ASC, id_competency ASC;");
	return $req->fetchAll(PDO::FETCH_OBJ);
}

// Flash message : un message court survit à un seul redirect (pattern
// post/redirect/get), affiché une fois puis auto-effacé.
function flash($type, $message){
	$_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(){
	if (empty($_SESSION['flash'])) {
		return null;
	}
	$flash = $_SESSION['flash'];
	unset($_SESSION['flash']);
	return $flash;
}
