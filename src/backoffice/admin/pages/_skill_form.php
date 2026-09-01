<?php
// $item = null (Add) ou un objet skill (Edit). $groups et $modal_id fournis par l'appelant.
$is_edit = $item !== null;
$checked_profile_ids = $is_edit ? get_item_profile_ids('skill', $item->id_skill) : [];
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Edit skill' : 'Add skill' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_skill" value="<?= $item->id_skill ?>">
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="skill_id_group_<?= $modal_id ?>">Catégorie</label>
            <select class="form-control" id="skill_id_group_<?= $modal_id ?>" name="skill_id_group">
              <?php foreach ($groups as $group): ?>
              <option value="<?= $group->id_skill_group ?>" <?= isset($item->skill_id_group) && $item->skill_id_group == $group->id_skill_group ? 'selected' : '' ?>><?= htmlspecialchars($group->name_group) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label" for="skill_name_<?= $modal_id ?>">Nom</label>
            <input class="form-control" id="skill_name_<?= $modal_id ?>" name="skill_name" type="text" value="<?= htmlspecialchars($item->skill_name ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="subcategory_<?= $modal_id ?>">Sous-catégorie (optionnel)</label>
            <input class="form-control" id="subcategory_<?= $modal_id ?>" name="subcategory" type="text" list="subcategory-options" value="<?= htmlspecialchars($item->subcategory ?? '') ?>" placeholder="Ex: Cloud">
          </div>
          <div class="mb-3">
            <label class="form-label" for="skill_level_<?= $modal_id ?>">Niveau : <span class="skill-level-value"><?= htmlspecialchars($item->skill_level ?? '50') ?></span>%</label>
            <input class="form-range skill-level-range" id="skill_level_<?= $modal_id ?>" name="skill_level" type="range" min="0" max="100" step="5" value="<?= htmlspecialchars($item->skill_level ?? '50') ?>">
          </div>

          <?php include '_cv_profiles_checkboxes.php'; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_skill"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
