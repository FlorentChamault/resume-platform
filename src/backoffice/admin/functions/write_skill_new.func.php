<?php
if(isset($_POST['post_skills'])){
	$skill_name = htmlspecialchars(trim($_POST['skill_name']));
  	$skill_id_group = htmlspecialchars(trim($_POST['skill_id_group']));
  	$skill_level = htmlspecialchars(trim($_POST['skill_level']));
  #$skill_id_group_logo = htmlspecialchars(trim($_POST['skill_id_group_logo']));
	

	$errors = [];

	if(empty($skill_name) || empty($skill_id_group)){
		$errors['empty'] = "Fill in all fields plz";
	}

	// if(!empty($_FILE['logo']['name'])){
	// 	$file = $_FILES['logo']['name'];
	// 	$extensions = ['.png','.jpg','.jpeg','.PNG','.JPG','.JPEG'];
	// 	$extension = strrchr($file, '.');

	// 	if(in_array($extension, $extensions)){
	// 		$errors['logo'] = "logo not valable";
	// 	}
	// }

	if(!empty($errors)) {
		?>
			<div class="card red">
				<div class="card-content white-text">
					<?php
					foreach ($errors as $error) {
						echo $error."</br>";
					}
					?>
				</div>
			</div>
		<?php
	}else{
		post_skills($skill_name,$skill_id_group,$skill_level);
	}
}

function post_skills($skill_name,$skill_id_group,$skill_level){
	global $db;
	$p = [
			'skill_name' => $skill_name,
			'skill_id_group' => $skill_id_group,
			'skill_level' => $skill_level,
			#'skill_group_logo' => $skill_group_logo
	];

	$sql = "INSERT INTO skills(skill_name,skill_id_group,skill_level) VALUES(:skill_name,:skill_id_group,:skill_level)";
	$req = $db->prepare($sql);
	$req->execute($p);

}
