<?php
// Attend : $skill, dans la boucle d'affichage de views_skill_new.php.
?>
<div class="d-flex align-items-center mb-2" id="skill_<?= $skill->id_skill ?>">
    <div class="text-truncate" style="width: 220px;"><?= htmlspecialchars($skill->skill_name) ?></div>
    <div class="flex-grow-1 mx-3">
        <div class="progress" style="height: 8px;">
            <div class="progress-bar" role="progressbar" style="width: <?= (int) $skill->skill_level ?>%;"></div>
        </div>
    </div>
    <div class="text-muted small text-end" style="width: 40px;"><?= (int) $skill->skill_level ?>%</div>
    <div class="ms-3">
        <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editSkill<?= $skill->id_skill ?>">Edit</button>
        <button type="button" class="btn btn-sm btn-outline-danger delete_skill" data-id="<?= $skill->id_skill ?>">&times;</button>
    </div>
</div>
