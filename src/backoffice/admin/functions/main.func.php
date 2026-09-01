<?php
function get_experiences(){

global $db;

$req = $db ->query("SELECT * FROM experience ORDER BY (end_date IS NULL) DESC, pinned_top DESC, end_date DESC, start_date DESC;");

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

$req = $db ->query("SELECT * FROM skill_group ORDER BY order_group ASC;");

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

function slugify($text){
	$text = preg_replace('/[^a-zA-Z0-9]+/', '-', $text);
	$text = trim($text, '-');
	return strtolower($text) ?: 'item';
}

function get_all_cv_profiles(){
	global $db;
	return $db->query("SELECT * FROM cv_profiles ORDER BY sort_order ASC, id_profile ASC;")->fetchAll(PDO::FETCH_OBJ);
}

function get_item_profile_ids($item_type, $item_id){
	global $db;
	$req = $db->prepare("SELECT profile_id FROM profile_items WHERE item_type = :item_type AND item_id = :item_id");
	$req->execute(['item_type' => $item_type, 'item_id' => $item_id]);
	return array_map('intval', $req->fetchAll(PDO::FETCH_COLUMN));
}

// Remplace toutes les associations d'un item par la liste fournie
// (delete-then-insert, plus simple qu'un diff pour un petit nombre de lignes).
function sync_item_profiles($item_type, $item_id, array $profile_ids){
	global $db;

	$del = $db->prepare("DELETE FROM profile_items WHERE item_type = :item_type AND item_id = :item_id");
	$del->execute(['item_type' => $item_type, 'item_id' => $item_id]);

	if (empty($profile_ids)) {
		return;
	}

	$ins = $db->prepare("INSERT INTO profile_items (profile_id, item_type, item_id) VALUES (:profile_id, :item_type, :item_id)");
	foreach ($profile_ids as $profile_id) {
		$ins->execute(['profile_id' => (int) $profile_id, 'item_type' => $item_type, 'item_id' => $item_id]);
	}
}

function get_experience_skill_ids($id_job){
	global $db;
	$req = $db->prepare("SELECT id_skill FROM experience_skills WHERE id_job = :id_job");
	$req->execute(['id_job' => $id_job]);
	return array_map('intval', $req->fetchAll(PDO::FETCH_COLUMN));
}

// Même principe delete-then-insert que sync_item_profiles.
function sync_experience_skills($id_job, array $skill_ids){
	global $db;

	$del = $db->prepare("DELETE FROM experience_skills WHERE id_job = :id_job");
	$del->execute(['id_job' => $id_job]);

	if (empty($skill_ids)) {
		return;
	}

	$ins = $db->prepare("INSERT INTO experience_skills (id_job, id_skill) VALUES (:id_job, :id_skill)");
	foreach ($skill_ids as $skill_id) {
		$ins->execute(['id_job' => $id_job, 'id_skill' => (int) $skill_id]);
	}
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
