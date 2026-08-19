<?php
$educations = get_educations();
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Educations</h6>
        </div>
        <div class="card-body">
            <div class="chart-area" style="height: 100%;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Diploma</th>
                            <th>School</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
							foreach($educations as $education) {
								?>
                        <tr id="education_<?= $education->id_class ?>">
                            <td><?= $education->class_title ?></td>
                            <td><?= $education->school_name ?></td>
                            <td>
                            <button type="button" class="btn btn-outline-danger delete_education" id="<?= $education->id_class ?>"><a class="waves-effect waves-light btn">Delete</a></button>
                                <!-- <button type="button" class="btn btn-warning"><a href="#modal_edu<?= $education->id_class ?>" class="waves-effect waves-light btn modal-trigger blue"><i class="material-icons">edit</i></a></button> -->
                                <div class="modal" id="modal_edu<?= $education->id_class ?>">
                                    <div class="modal-content">
                                        <h4><?= $education->class_title ?></h4>
                                        <div class="row">
                                            <form class="col s12" method="post" enctype="multipart/form-data">
                                                <div class="row">
                                                    <div class="input-field col s6">
                                                        <input value="<?= $education->class_title ?>" id="class_title"
                                                            name="class_title" type="text" class="validate">
                                                        <label for="class_title">Classe</label>
                                                    </div>
                                                    <div class="input-field col s6">
                                                        <input value="<?= $education->school_name ?>" name="school_name"
                                                            id="school_name" type="text" class="validate">
                                                        <label for="school_name">School</label>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="input-field col s6">
                                                        <input value="<?= $education->start_date_class ?>"
                                                            id="start_date_class" type="text"
                                                            class="datepicker validate">
                                                        <label for="start_date_class">Start_date</label>
                                                    </div>
                                                    <div class="input-field col s6">
                                                        <input value="<?= $education->end_date_class ?>"
                                                            id="end_date_class" type="text" class="datepicker validate">
                                                        <label for="end_date">End_date</label>
                                                    </div>
                                                </div>
                                                <input type="submit" value="update">
                                            </form>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php
							}
							?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>