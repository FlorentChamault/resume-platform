<?php
// Attend : $all_skills (get_skills_by_group()), $checked_skill_ids (array d'int), $modal_id.
if (!empty($all_skills)):
    $skills_by_group = [];
    foreach ($all_skills as $skill) {
        $skills_by_group[$skill->name_group][] = $skill;
    }
?>
<div class="mb-3">
    <label class="form-label">Skills utilisées à ce poste</label>
    <?php foreach ($skills_by_group as $group_name => $group_skills): ?>
    <div class="mb-1">
        <strong class="small text-muted"><?= htmlspecialchars($group_name) ?></strong><br>
        <?php foreach ($group_skills as $skill): ?>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="skills[]" value="<?= $skill->id_skill ?>"
                id="skill_<?= $modal_id ?>_<?= $skill->id_skill ?>"
                <?= in_array($skill->id_skill, $checked_skill_ids ?? [], true) ? 'checked' : '' ?>>
            <label class="form-check-label" for="skill_<?= $modal_id ?>_<?= $skill->id_skill ?>">
                <?= htmlspecialchars($skill->skill_name) ?>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
