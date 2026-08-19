<?php 

$groups = get_groups_skills();
?>

<div class="col-xl-12">
<div class="card shadow p-5 mb-4">
    <h4 class="mb-4" style="text-align: center;">Add Skill</h4>
    <div>
        <?php

        ?>
        <form class="container col s12" method="post" enctype="multipart/form-data">
            <div class="row justify-content-center">
                <div class="input-field col mb-3">
                    <label for="category_skill">Category: </label>
                    <select class="form-control" name="skill_id_group" id="skill_id_group">
                   <?php foreach($groups as $group){ ?>
                        <option name="skill_id_group" id="skill_id_group" value="<?= $group->id_skill_group ?>"><?= $group->name_group ?></option>
                  <?php  } ?>
                    </select>
                </div>
                <div class="input-field col mb-3">
                    <label class="form-label" for="skill_name">Skill name: </label>
                    <input class="form-control" id="skill_name" placeholder="skill name" name="skill_name" type="text" class="validate">
                </div>
                
            </div>
            
            <div class="row justify-content-center">
                <div class="input-field col mb-3">
                    <label class="form-label" for="skill_level">Skill level: </label>
                    <input class="form-control" id="skill_level" name="skill_level" type="number" class=" validate">
                </div>
            </div>
            </div>
            <div style="text-align:center">
                <button class="btn btn-success btn-lg btn-block  mt-5" type="submit" name="post_skills">Add</button>
            </div>
        </form>
    </div>
    </div>
</div>
<script>
