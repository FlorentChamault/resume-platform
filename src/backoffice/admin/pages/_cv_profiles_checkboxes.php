<?php
// Attend : $all_profiles (get_all_cv_profiles()), $checked_profile_ids (array d'int), $modal_id.
if (!empty($all_profiles)):
?>
<div class="mb-3">
    <label class="form-label">Profils CV</label>
    <div>
        <?php foreach ($all_profiles as $p): ?>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="profiles[]" value="<?= $p->id_profile ?>"
                id="profile_<?= $modal_id ?>_<?= $p->id_profile ?>"
                <?= in_array($p->id_profile, $checked_profile_ids ?? [], true) ? 'checked' : '' ?>>
            <label class="form-check-label" for="profile_<?= $modal_id ?>_<?= $p->id_profile ?>">
                <?= htmlspecialchars($p->name) ?><?= $p->enabled ? '' : ' (désactivé)' ?>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="form-text">Aucune case cochée = visible seulement dans la vue "Tout voir".</div>
</div>
<?php endif; ?>
