<?php
// $item = null (Add) ou un objet job_posting (Edit). $modal_id fourni par l'appelant.
$is_edit = $item !== null;
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Modifier l\'annonce' : 'Ajouter une offre' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_posting" value="<?= $item->id_posting ?>">
          <?php endif; ?>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label" for="title_<?= $modal_id ?>">Titre du poste</label>
              <input class="form-control" id="title_<?= $modal_id ?>" name="title" type="text" value="<?= htmlspecialchars($item->title ?? '') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="company_<?= $modal_id ?>">Entreprise</label>
              <input class="form-control" id="company_<?= $modal_id ?>" name="company" type="text" value="<?= htmlspecialchars($item->company ?? '') ?>" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label" for="url_<?= $modal_id ?>">Lien de l'annonce</label>
              <input class="form-control" id="url_<?= $modal_id ?>" name="url" type="url" value="<?= htmlspecialchars($item->url ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="source_<?= $modal_id ?>">Source</label>
              <input class="form-control" id="source_<?= $modal_id ?>" name="source" type="text" placeholder="LinkedIn, Indeed..." value="<?= htmlspecialchars($item->source ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="location_<?= $modal_id ?>">Lieu</label>
              <input class="form-control" id="location_<?= $modal_id ?>" name="location" type="text" placeholder="Montréal, Remote..." value="<?= htmlspecialchars($item->location ?? '') ?>">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="description_<?= $modal_id ?>">Description</label>
            <textarea class="form-control" id="description_<?= $modal_id ?>" name="description" rows="8"><?= htmlspecialchars($item->description ?? '') ?></textarea>
            <div class="form-text">Sert au matching des compétences — colle le texte complet de l'annonce.</div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="notes_<?= $modal_id ?>">Notes</label>
            <textarea class="form-control" id="notes_<?= $modal_id ?>" name="notes" rows="2"><?= htmlspecialchars($item->notes ?? '') ?></textarea>
          </div>

          <div class="row">
            <div class="col-md-4">
              <label class="form-label" for="found_at_<?= $modal_id ?>">Repérée le</label>
              <input class="form-control" id="found_at_<?= $modal_id ?>" name="found_at" type="date" value="<?= htmlspecialchars($item->found_at ?? date('Y-m-d')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="applied_at_<?= $modal_id ?>">Postulée le</label>
              <input class="form-control" id="applied_at_<?= $modal_id ?>" name="applied_at" type="date" value="<?= htmlspecialchars($item->applied_at ?? '') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="deadline_<?= $modal_id ?>">Échéance</label>
              <input class="form-control" id="deadline_<?= $modal_id ?>" name="deadline" type="date" value="<?= htmlspecialchars($item->deadline ?? '') ?>">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_job_posting"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
