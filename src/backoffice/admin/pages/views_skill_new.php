<?php
	$skills_into_the_group = get_skills_test();
	$skills_by_group = get_skills_by_group();
?>
<?php
	foreach($skills_into_the_group as $skill_into_the_group){	
					?>
<div class="container col-xl-12 col-lg-12">

    <?php 
		$xpl = explode(",",$skill_into_the_group->name_skill);
		$skill = "";                                          
		foreach($xpl as $b => $a){
			$skill .= ($b!=0) ? "".$a : $a; 
		}
	?>
    <div class="card-group">
        <div class="card main-card border-0 
                       shadow-lg rounded-3 animate__animated
                       animate__fadeInUp animate__delay-1s">
            <div class="card-body  
                            text-white rounded">

                <a href="#cards_<?= $skill_into_the_group->id_skill_group ?>" class="d-block card-header py-3"
                    data-toggle="collapse" role="button" aria-expanded="true"
                    aria-controls="cards_<?= $skill_into_the_group->id_skill_group ?>">
                    <h6 class="m-0 font-weight-bold text-primary card-title"><?= $skill_into_the_group->name_group ?>
                    </h6>
                </a>

                <p class="card-text">
                <table class="table">
                    <thead>
                        <tr>
                            <th>SKill Name</th>
                            <th>Skill Group</th>
                            <th>Skill Level</th>
                            <th>ID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            foreach($skills_by_group as $skill_by_group){ 
                                if($skill_by_group->skill_id_group == $skill_into_the_group->id_skill_group){
                        ?>
                        <tr id="skill_<?= $skill_by_group->skill_name ?>">
                            <td><?= $skill_by_group->skill_name ?></td>
                            <td><?= $skill_by_group->name_group ?></td>
                            <td><?= $skill_by_group->skill_level ?></td>
                            <td><?= $skill_by_group->id_skill ?></td>
                            <td>
                            <button type="button" class="btn btn-outline-danger delete_skill" id="<?= $skill_by_group->id_skill ?>"><a class="waves-effect waves-light btn">Delete</a></button>
                                <button type="button" class="btn btn-warning">
                                    <a data-toggle="modal" data-role="update"
                                        href="#modal<?= $skill_by_group->id_skill ?>"
                                        class="waves-effect waves-light btn modal-trigger update_skill"><i
                                            class="material-icons">edit</i></a></button>
                                <div class="modal fade" tabindex="-1" id="modal<?= $skill_by_group->id_skill ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5><?= $skill_into_the_group->skill_name ?></h5>
                                                <button type="button" class="btn-close" data-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <!-- DEBUT MOODEL -->
                                            <div class="modal-body">
                                                <div class="row">
                                                    <form class="col s12" method="post" enctype="multipart/form-data">
                                                        <div class="row">
                                                            <div class="input-field col s6">
                                                                <input type="file" name="logo" id="logo">
                                                                <input type="submit" value="Upload Image" id="logo"
                                                                    name="submit" class="validate">
                                                            </div>
                                                            <div class="input-field col s6">
                                                                <input value="<?= $skill_by_group->skill_name ?>"
                                                                    id="skill_name" name="skill_name" type="text"
                                                                    class="validate">
                                                                <label for="skill_name">Skill Name</label>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="input-field col s6">
                                                                <input value="<?= $skill_by_group->name_group ?>"
                                                                    name="name_group" id="name_group" type="text"
                                                                    class="validate">
                                                                <label for="skill_group">Skill Group</label>
                                                            </div>
                                                            <div class="input-field col s6">
                                                                <input value="<?= $skill_by_group->skill_level ?>"
                                                                    name="skill_level" id="skill_level" type="text"
                                                                    class="validate">
                                                                <label for="skill_level">Skill Level</label>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" value="update"
                                                                class="btn btn-primary">Save
                                                                changes</button>
                                                            <input type="submit" value="update">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                            </td>
                        </tr>
                        <?php  
                            }
                        }
                        ?>
                    </tbody>
                </table>
                </p>

            </div>
        </div>
    </div>
</div>
<div class="mb-5"></div>
<?php 
}
?>


<!-- <script src="js/tagify.js"></script>
<script src="js/custom_tagify.js"></script> -->
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script> -->