<?php
if(isset($_POST['update_profile'])){

	$full_name = $_POST['full_name'] ?? null;	
	$title = $_POST['title'] ?? null;
	$title2 = $_POST['title2'] ?? null;
	$title3 = $_POST['title3'] ?? null;
	$born_date = $_POST['born_date'] ?? null;
	$introduction = $_POST['introduction'] ?? null;
	$p_description = $_POST['p_description'] ?? null;
	$news = $_POST['news'] ?? null;
	$email = $_POST['email'] ?? null;
	$phone = $_POST['phone'] ?? null;
	$social_network1 = $_POST['social_network1'] ?? null;
	$social_network2 = $_POST['social_network2'] ?? null;
	$social_network3 = $_POST['social_network3'] ?? null;
	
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
	} else{
		update_profile($full_name,$title,$title2,$title3,$born_date,$introduction,$p_description,$news,$email,$phone,$social_network1,$social_network2,$social_network3);	
	}
}

function update_profile($full_name,$title,$title2,$title3,$born_date,$introduction,$p_description,$news,$email,$phone,$social_network1,$social_network2,$social_network3){
global $db;
$p = [
	'full_name' => $full_name,
	'title' => $title,
	'title2' => $title2,
	'title3' => $title3,
	'born_date' => $born_date,
	'introduction' => $introduction,
	'p_description' => $p_description,
	'news' => $news,
	'email' => $email,
	'phone' => $phone,
	'social_network1' => $social_network1,
	'social_network2' => $social_network2,
	'social_network3' => $social_network3
];

// mysqld_query("UPDATE profile SET full_name = '$full_name',title ='$title',title2 = '$title2,title3 = '$title3',born_date = '$born_date',introduction = '$introduction',p_description ='$p_description',news='$news',email ='$email',phone ='$phone',social_network1='$social_network1',social_network2='$social_network2',social_network3 ='$social_network3' WHERE `full_name` = $id");

// $sql = "UPDATE profile SET full_name,title,title2,title3,born_date,introduction,p_description,news,email,phone,social_network1,social_network2,social_network3) VALUES(:full_name,:title,:title2,:title3,:born_date,:introduction,:p_description,:news,:email,:phone,:social_network1,:social_network2,:social_network3) WHERE `full_name` = $full_name";
$sql = "UPDATE profile SET full_name = :full_name,title = :title,title2 = :title2,title3 = :title3,born_date = :born_date,introduction = :introduction,p_description = :p_description,news= :news,email = :email,phone = :phone,social_network1= :social_network1,social_network2= :social_network2,social_network3 = :social_network3 WHERE full_name = :full_name";
$req = $db->prepare($sql);
$req->execute($p)  or die("<b>Error:</b>" . mysqli_connect_error());

}