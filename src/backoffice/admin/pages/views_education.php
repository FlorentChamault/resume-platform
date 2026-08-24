<?php
$educations = get_educations();
$all_profiles = get_all_cv_profiles();
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Educations</h6>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEducation">+ Add education</button>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Diploma</th>
                        <th>School</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($educations as $education): ?>
                    <tr id="education_<?= $education->id_class ?>">
                        <td><?= htmlspecialchars($education->class_title) ?></td>
                        <td><?= htmlspecialchars($education->school_name) ?></td>
                        <td><?= htmlspecialchars($education->start_date_class) ?></td>
                        <td><?= htmlspecialchars($education->end_date_class) ?></td>
                        <td>
                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editEducation<?= $education->id_class ?>">Edit</button>
                            <button type="button" class="btn btn-outline-danger delete_education" data-id="<?= $education->id_class ?>">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$item = null;
$modal_id = 'addEducation';
include '_education_form.php';

foreach ($educations as $education) {
    $item = $education;
    $modal_id = 'editEducation' . $education->id_class;
    include '_education_form.php';
}
?>

<script>
document.querySelectorAll('.delete_education').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Supprimer cette formation ?')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_education.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('education_' + id).remove();
        });
    });
});
</script>
