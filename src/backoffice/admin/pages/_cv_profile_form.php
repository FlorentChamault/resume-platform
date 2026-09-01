<?php
// $item = null (Add) ou un objet cv_profile (Edit). $modal_id fourni par l'appelant.
$is_edit = $item !== null;
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Edit CV profile' : 'Add CV profile' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_profile" value="<?= $item->id_profile ?>">
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="name_<?= $modal_id ?>">Nom</label>
            <input class="form-control" id="name_<?= $modal_id ?>" name="name" type="text" placeholder="DevOps" value="<?= htmlspecialchars($item->name ?? '') ?>" required>
            <?php if ($is_edit): ?>
            <div class="form-text">URL : <?= htmlspecialchars(preg_replace('#^https?://#', '', CV_BASE_URL)) ?>/?profile=<?= htmlspecialchars($item->slug) ?></div>
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label" for="sort_order_<?= $modal_id ?>">Sort order</label>
            <input class="form-control" id="sort_order_<?= $modal_id ?>" name="sort_order" type="number" value="<?= htmlspecialchars($item->sort_order ?? '0') ?>">
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="enabled_<?= $modal_id ?>" name="enabled" <?= ($item->enabled ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="enabled_<?= $modal_id ?>">Activé (visible publiquement sur <?= htmlspecialchars(preg_replace('#^https?://#', '', CV_BASE_URL)) ?>)</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_cv_profile"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
