<?php
// $group = null (Add) ou un objet skill_group (Edit). $next_order fourni par l'appelant (Add uniquement).
$is_edit = $group !== null;
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Renommer la catégorie' : 'Nouvelle catégorie' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_skill_group" value="<?= $group->id_skill_group ?>">
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="name_group_<?= $modal_id ?>">Nom</label>
            <input class="form-control" id="name_group_<?= $modal_id ?>" name="name_group" type="text" value="<?= htmlspecialchars($group->name_group ?? '') ?>" placeholder="Ex: Soft Skills" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="order_group_<?= $modal_id ?>">Ordre d'affichage</label>
            <input class="form-control" id="order_group_<?= $modal_id ?>" name="order_group" type="number" value="<?= htmlspecialchars($group->order_group ?? $next_order ?? 0) ?>">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_skill_group"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
