<?php
// $item = null (Add) ou un objet competency (Edit). $modal_id fourni par l'appelant.
$is_edit = $item !== null;
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Edit competency' : 'Add competency / passion' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_competency" value="<?= $item->id_competency ?>">
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="icon_<?= $modal_id ?>">Icon</label>
            <div class="d-flex align-items-center">
              <input class="form-control icon-picker-input" id="icon_<?= $modal_id ?>" name="icon" type="text" placeholder="fa-server" value="<?= htmlspecialchars($item->icon ?? '') ?>" required style="max-width: 220px;">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-6">
              <label class="form-label" for="title_<?= $modal_id ?>">Title</label>
              <input class="form-control" id="title_<?= $modal_id ?>" name="title" type="text" placeholder="DevOps" value="<?= htmlspecialchars($item->title ?? '') ?>" required>
            </div>
            <div class="col-6">
              <label class="form-label" for="sort_order_<?= $modal_id ?>">Sort order</label>
              <input class="form-control" id="sort_order_<?= $modal_id ?>" name="sort_order" type="number" value="<?= htmlspecialchars($item->sort_order ?? '0') ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="description_<?= $modal_id ?>">Description</label>
            <textarea class="form-control" id="description_<?= $modal_id ?>" name="description" rows="3"><?= htmlspecialchars($item->description ?? '') ?></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_competency"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
