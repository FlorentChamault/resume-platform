<?php
// $item = null (Add) ou un objet education (Edit). $modal_id fourni par l'appelant.
$is_edit = $item !== null;
$checked_profile_ids = $is_edit ? get_item_profile_ids('education', $item->id_class) : [];
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Edit education' : 'Add education' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_class" value="<?= $item->id_class ?>">
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="class_title_<?= $modal_id ?>">Diplôme</label>
            <input class="form-control" id="class_title_<?= $modal_id ?>" name="class_title" type="text" value="<?= htmlspecialchars($item->class_title ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="school_name_<?= $modal_id ?>">École</label>
            <input class="form-control" id="school_name_<?= $modal_id ?>" name="school_name" type="text" value="<?= htmlspecialchars($item->school_name ?? '') ?>" required>
          </div>
          <div class="row">
            <div class="col-6">
              <label class="form-label" for="start_date_class_<?= $modal_id ?>">Année de début</label>
              <input class="form-control" id="start_date_class_<?= $modal_id ?>" name="start_date_class" type="number" min="1950" max="2100" value="<?= htmlspecialchars($item->start_date_class ?? '') ?>">
            </div>
            <div class="col-6">
              <label class="form-label" for="end_date_class_<?= $modal_id ?>">Année de fin</label>
              <input class="form-control" id="end_date_class_<?= $modal_id ?>" name="end_date_class" type="number" min="1950" max="2100" value="<?= htmlspecialchars($item->end_date_class ?? '') ?>">
            </div>
          </div>

          <?php include '_cv_profiles_checkboxes.php'; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_education"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
