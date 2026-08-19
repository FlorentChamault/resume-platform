<?php
if(isset($_POST['post_education'])){
	$class_title = htmlspecialchars(trim($_POST['class_title']));
	$school_name = htmlspecialchars(trim($_POST['school_name']));
	$start_date_class = htmlspecialchars(trim($_POST['start_date_class']));
	$end_date_class = htmlspecialchars(trim($_POST['end_date_class']));
	
	$start_year = DateTime::createFromFormat("Y-m-d", $start_date_class);
	$start_year_class = $start_year ->format("Y");

	$end_year = DateTime::createFromFormat("Y-m-d", $end_date_class);
	$end_year_class = $end_year->format("Y");

	echo $start_year_class;
	echo $end_year_class;
	$errors = [];

	if(empty($class_title) || empty($school_name)){
		$errors['empty'] = "Fill in all fields plz";
	}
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
		post_education($class_title,$school_name,$start_year_class,$end_year_class);
	}
}

// if(isset($_POST['delete'])){
//     $id_job = $_POST['id_class'];

// 	$result = "DELETE FROM `education` WHERE `id_class`='{$_POST['id']}'";
		
// 	if($db->query($result) == TRUE){
// 		echo '<script>window.location.href="index.php"</script>';
// 	} else {        
// 		echo "Error updating record: " . $db->error;
// 	}
// }

function post_education($class_title,$school_name,$start_year_class,$end_year_class){
	global $db;
	$p = [
			'class_title' => $class_title,
			'school_name' => $school_name,
			'start_date_class' => $start_year_class,
			'end_date_class' => $end_year_class
			
	];

	$sql = "INSERT INTO education(class_title,school_name,start_date_class,end_date_class) VALUES(:class_title,:school_name,:start_date_class,:end_date_class)";
	$req = $db->prepare($sql);
	$req->execute($p)  or die("<b>Error:</b>" . mysqli_connect_error());

}

