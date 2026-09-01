<?php
$experiences = get_experiences();
$all_profiles = get_all_cv_profiles();
$all_skills = get_skills_by_group();
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Experiences</h6>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addExperience">+ Add experience</button>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Company</th>
                        <th>Job Title</th>
                        <th>Start Date</th>
                        <th>End date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($experiences as $experience): ?>
                    <tr id="experience_<?= $experience->id_job ?>">
                        <td>
                            <?php if (!empty($experience->logo_company)): ?>
                            <img width="40" src="data:image/png;base64,<?= base64_encode($experience->logo_company) ?>" alt="">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($experience->company_name) ?></td>
                        <td><?= htmlspecialchars($experience->job_title) ?></td>
                        <td><?= htmlspecialchars($experience->start_date) ?></td>
                        <td><?= htmlspecialchars($experience->end_date ?? 'Présent') ?><?= !empty($experience->pinned_top) ? ' ★' : '' ?></td>
                        <td>
                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editExperience<?= $experience->id_job ?>">Edit</button>
                            <button type="button" class="btn btn-outline-danger delete_experience" data-id="<?= $experience->id_job ?>">Delete</button>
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
$modal_id = 'addExperience';
include '_experience_form.php';

foreach ($experiences as $experience) {
    $item = $experience;
    $modal_id = 'editExperience' . $experience->id_job;
    include '_experience_form.php';
}
?>

<script>
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('add-achievement-task')) {
        var group = e.target.closest('.achievement-group');
        var groupIndex = group.dataset.groupIndex;
        var list = group.querySelector('.achievement-tasks');
        var row = document.createElement('div');
        row.className = 'input-group mb-2';
        row.innerHTML = '<input class="form-control" name="achievements[' + groupIndex + '][tasks][]" type="text" placeholder="Ex: Mise en place de la CI/CD">'
            + '<button class="btn btn-outline-danger remove-achievement-task" type="button">&times;</button>';
        list.appendChild(row);
    }
    if (e.target.classList.contains('remove-achievement-task')) {
        e.target.closest('.input-group').remove();
    }
    if (e.target.classList.contains('add-achievement-group')) {
        var container = e.target.previousElementSibling;
        var newIndex = container.dataset.nextIndex;
        container.dataset.nextIndex = parseInt(newIndex, 10) + 1;
        var group = document.createElement('div');
        group.className = 'achievement-group card card-body bg-light mb-2';
        group.dataset.groupIndex = newIndex;
        group.innerHTML = '<div class="input-group mb-2">'
            + '<span class="input-group-text">Catégorie</span>'
            + '<input class="form-control" name="achievements[' + newIndex + '][category]" type="text" placeholder="Optionnel — ex: Delivery">'
            + '<button class="btn btn-outline-danger remove-achievement-group" type="button">&times;</button>'
            + '</div>'
            + '<div class="achievement-tasks ms-4">'
            + '<div class="input-group mb-2"><input class="form-control" name="achievements[' + newIndex + '][tasks][]" type="text" placeholder="Ex: Mise en place de la CI/CD"><button class="btn btn-outline-danger remove-achievement-task" type="button">&times;</button></div>'
            + '</div>'
            + '<button type="button" class="btn btn-sm btn-outline-secondary add-achievement-task ms-4">+ Tâche</button>';
        container.appendChild(group);
    }
    if (e.target.classList.contains('remove-achievement-group')) {
        e.target.closest('.achievement-group').remove();
    }
});
document.addEventListener('change', function (e) {
    if (e.target.classList.contains('still-working-checkbox')) {
        var modalBody = e.target.closest('.modal-body');
        var endDateInput = modalBody.querySelector('.end-date-input');
        endDateInput.disabled = e.target.checked;
        if (e.target.checked) endDateInput.value = '';
        var pinWrap = modalBody.querySelector('.pin-top-wrap');
        pinWrap.classList.toggle('d-none', !e.target.checked);
        if (!e.target.checked) pinWrap.querySelector('input[type="checkbox"]').checked = false;
    }
});
document.querySelectorAll('.delete_experience').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Supprimer cette expérience ?')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_experience.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('experience_' + id).remove();
        });
    });
});
</script>
