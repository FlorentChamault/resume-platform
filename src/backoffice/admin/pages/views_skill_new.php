<?php
$groups = get_groups_skills();
$skills_by_group = get_skills_by_group();
$all_profiles = get_all_cv_profiles();
?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Skills</h6>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSkill">+ Add skill</button>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Niveau</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($skills_by_group as $skill): ?>
                    <tr id="skill_<?= $skill->id_skill ?>">
                        <td><?= htmlspecialchars($skill->skill_name) ?></td>
                        <td><?= htmlspecialchars($skill->name_group) ?></td>
                        <td><?= (int) $skill->skill_level ?>%</td>
                        <td>
                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editSkill<?= $skill->id_skill ?>">Edit</button>
                            <button type="button" class="btn btn-outline-danger delete_skill" data-id="<?= $skill->id_skill ?>">Delete</button>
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
$modal_id = 'addSkill';
include '_skill_form.php';

foreach ($skills_by_group as $skill) {
    $item = $skill;
    $modal_id = 'editSkill' . $skill->id_skill;
    include '_skill_form.php';
}
?>

<script>
document.addEventListener('input', function (e) {
    if (e.target.classList.contains('skill-level-range')) {
        e.target.closest('.modal-body').querySelector('.skill-level-value').textContent = e.target.value;
    }
});
document.querySelectorAll('.delete_skill').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Supprimer cette compétence ?')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_skill_new.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('skill_' + id).remove();
        });
    });
});
</script>
