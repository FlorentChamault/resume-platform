<?php
$profiles = get_profile();
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Profile</h6>
        </div>
        <div class="card-body">
            <div class="chart-area" style="height: 100%;">
                <?php foreach($profiles as $profile){?>
                <div class="chart-area" style="height: 100%;">
                    <form class="col s12" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="input-field col s6 mb-3">
                                <label class="form-label" for="full_name">Nom & Prenom </label> 
                                <input class="form-control" value="<?= $profile->full_name ?>" id="full_name" name="full_name" type="text" class="validate">
                            </div>
                        </div>
                        <div class="row">
                                <label class="form-label" for="title">Job title: </label>
                            <div class="input-field col mb-3">
                                <input class="form-control" placeholder="JOB TITLE 1" value="<?= $profile->title ?>" id="title" name="title" type="text" class=" validate">
                            </div>
                            <div class="input-field col mb-3">
                                <input class="form-control" placeholder="JOB TITLE 2" value="<?= $profile->title2 ?>" id="title2" name="title2" type="text" class=" validate">
                            </div>
                            <div class="input-field col mb-3">
                                <input class="form-control" placeholder="JOB TITLE 3" value="<?= $profile->title3 ?>" id="title2" name="title3" type="text" class=" validate">
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s6 mb-3">
                                <label class="form-label" for="born_date">Date de Naissance: </label>
                                <input class="form-control" value="<?= $profile->born_date ?>" id="born_date" name="born_date" type="date" class="validate">
                            </div>
                        </div>
                        <!-- Divider -->
                        <hr class="sidebar-divider">
                        <div class="row">
                            <div class="input-field col mb-3">
                                <label class="form-label" for="introduction">Introduction: </label>
                                <textarea class="form-control" rows="10" cols="33" id="introduction" name="introduction" type="textarea" class="validate">
                                    <?= $profile->introduction ?> 
                                </textarea>
                            
                            </div>
                            <div class="input-field col mb-3">
                                <label class="form-label" for="p_description">Profile Description: </label>
                                <textarea class="form-control" rows="10" cols="33" id="p_description" name="p_description" type="textarea" class="validate">
                                    <?= $profile->p_description ?> 
                                </textarea>
                            
                            </div>
                        </div>
                         <!-- Divider -->
                        <hr class="sidebar-divider">
                        <div class="row">
                        <label class="form-label" for="social_network">Social Network</label>
                            <div class="input-field col-sm mb-3">
                                <label class="form-label" for="Linkedin">Linkedin</label>
                                <input class="form-control" value="<?= $profile->social_network1 ?>" id="social_network1" name="social_network1" type="text" class="validate">
                            </div>
                            <div class="input-field col-sm mb-3">
                                <label class="form-label" for="Instagram">Instagram</label>
                                <input class="form-control" value="<?= $profile->social_network2 ?>" id="social_network2" name="social_network2" type="text" class="validate">
                            </div>
                            <div class="input-field col-sm mb-3">
                                <label class="form-label" for="born_date">Other</label>
                                <input class="form-control" value="<?= $profile->social_network3 ?>" id="social_network3" name="social_network3" type="text" class="validate">
                            </div>
                        </div>
                        <?php } ?>
                        <hr class="mb-3">
                        <button class="btn btn-primary btn-lg btn-block"  name="update_profile" type="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>