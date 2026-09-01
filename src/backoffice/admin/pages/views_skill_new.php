<?php
$groups = get_groups_skills();
$skills_by_group = get_skills_by_group();
$all_profiles = get_all_cv_profiles();

$skills_per_group = [];
foreach ($skills_by_group as $skill) {
    $skills_per_group[$skill->skill_id_group][] = $skill;
}
$next_order = 1;
foreach ($groups as $g) {
    $next_order = max($next_order, $g->order_group + 1);
}
$all_subcategories = array_values(array_unique(array_filter(array_map(fn($s) => $s->subcategory, $skills_by_group))));
sort($all_subcategories);
?>
<datalist id="subcategory-options">
    <?php foreach ($all_subcategories as $sub): ?>
    <option value="<?= htmlspecialchars($sub) ?>">
    <?php endforeach; ?>
</datalist>
<div class="col-xl-12 col-lg-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0">Skills</h4>
        <div>
            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSkillGroup">+ Catégorie</button>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSkill">+ Skill</button>
        </div>
    </div>

    <?php foreach ($groups as $group): ?>
    <div class="card shadow mb-4" id="skill_group_<?= $group->id_skill_group ?>">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary"><?= htmlspecialchars($group->name_group) ?></h6>
            <div>
                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editSkillGroup<?= $group->id_skill_group ?>">Renommer</button>
                <button type="button" class="btn btn-sm btn-outline-danger delete_skill_group" data-id="<?= $group->id_skill_group ?>">Supprimer</button>
            </div>
        </div>
        <div class="card-body">
            <?php $group_skills = $skills_per_group[$group->id_skill_group] ?? []; ?>
            <?php if (empty($group_skills)): ?>
            <p class="text-muted mb-0">Aucun skill dans cette catégorie.</p>
            <?php else: ?>
            <?php
                // Sous-catégorie optionnelle (skills.subcategory, texte libre) :
                // celles sans sous-catégorie d'abord, à plat, puis un bloc par
                // sous-catégorie utilisée dans cette catégorie.
                $flat = array_filter($group_skills, fn($s) => empty($s->subcategory));
                $subgroups = [];
                foreach ($group_skills as $s) {
                    if (!empty($s->subcategory)) {
                        $subgroups[$s->subcategory][] = $s;
                    }
                }
            ?>
            <?php foreach ($flat as $skill): ?>
            <?php include '_skill_row.php'; ?>
            <?php endforeach; ?>
            <?php foreach ($subgroups as $subcategory => $sub_skills): ?>
            <div class="skill-subcategory-label text-muted small text-uppercase fw-bold mt-3 mb-1"><?= htmlspecialchars($subcategory) ?></div>
            <?php foreach ($sub_skills as $skill): ?>
            <?php include '_skill_row.php'; ?>
            <?php endforeach; ?>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php
$group = null;
$modal_id = 'addSkillGroup';
include '_skill_group_form.php';

foreach ($groups as $g) {
    $group = $g;
    $modal_id = 'editSkillGroup' . $g->id_skill_group;
    include '_skill_group_form.php';
}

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
document.querySelectorAll('.delete_skill_group').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Supprimer cette catégorie ET tous les skills qu\'elle contient ?')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_skill_group.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('skill_group_' + id).remove();
        });
    });
});
</script>
