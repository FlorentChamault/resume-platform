<?php
// $item = null (Add) ou un objet experience (Edit). $modal_id fourni par l'appelant.
$is_edit = $item !== null;
$achievement_groups = $is_edit ? parse_achievement_groups($item->description ?? '') : [];
if (empty($achievement_groups)) {
    $achievement_groups = [['category' => '', 'tasks' => ['']]];
}
$checked_profile_ids = $is_edit ? get_item_profile_ids('experience', $item->id_job) : [];
$checked_skill_ids = $is_edit ? get_experience_skill_ids($item->id_job) : [];
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Edit experience' : 'Add experience' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_job" value="<?= $item->id_job ?>">
          <?php endif; ?>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label" for="company_name_<?= $modal_id ?>">Company</label>
              <input class="form-control" id="company_name_<?= $modal_id ?>" name="company_name" type="text" value="<?= htmlspecialchars($item->company_name ?? '') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="job_title_<?= $modal_id ?>">Job title</label>
              <input class="form-control" id="job_title_<?= $modal_id ?>" name="job_title" type="text" value="<?= htmlspecialchars($item->job_title ?? '') ?>" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label" for="start_date_<?= $modal_id ?>">Start date</label>
              <input class="form-control" id="start_date_<?= $modal_id ?>" name="start_date" type="date" value="<?= htmlspecialchars($item->start_date ?? '') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="end_date_<?= $modal_id ?>">End date</label>
              <input class="form-control end-date-input" id="end_date_<?= $modal_id ?>" name="end_date" type="date" value="<?= htmlspecialchars($item->end_date ?? '') ?>" <?= empty($item->end_date) && $is_edit ? 'disabled' : '' ?>>
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input still-working-checkbox" type="checkbox" id="still_working_<?= $modal_id ?>" <?= empty($item->end_date) && $is_edit ? 'checked' : '' ?>>
                <label class="form-check-label" for="still_working_<?= $modal_id ?>">Still working here</label>
              </div>
            </div>
          </div>

          <div class="mb-3 pin-top-wrap <?= (empty($item->end_date) && $is_edit) ? '' : 'd-none' ?>">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="pinned_top_<?= $modal_id ?>" name="pinned_top" value="1" <?= !empty($item->pinned_top) ? 'checked' : '' ?>>
              <label class="form-check-label" for="pinned_top_<?= $modal_id ?>">Afficher en premier (si plusieurs postes "Présent" en même temps)</label>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="logo_<?= $modal_id ?>">Logo (optionnel<?= $is_edit ? ', laisser vide pour garder l\'actuel' : '' ?>)</label>
            <input class="form-control" id="logo_<?= $modal_id ?>" name="logo" type="file" accept="image/*">
          </div>

          <div class="mb-3">
            <label class="form-label" for="history_<?= $modal_id ?>">Résumé de l'entreprise</label>
            <textarea class="form-control" id="history_<?= $modal_id ?>" name="history" rows="2"><?= htmlspecialchars($item->history ?? '') ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Achievements</label>
            <div class="form-text mb-2">Une catégorie est optionnelle : laissez le champ vide pour des tâches affichées à plat, sans en-tête.</div>
            <div class="achievement-groups" data-next-index="<?= count($achievement_groups) ?>">
              <?php foreach ($achievement_groups as $gi => $group): ?>
              <div class="achievement-group card card-body bg-light mb-2" data-group-index="<?= $gi ?>">
                <div class="input-group mb-2">
                  <span class="input-group-text">Catégorie</span>
                  <input class="form-control" name="achievements[<?= $gi ?>][category]" type="text" value="<?= htmlspecialchars($group['category']) ?>" placeholder="Optionnel — ex: Delivery">
                  <button class="btn btn-outline-danger remove-achievement-group" type="button">&times;</button>
                </div>
                <div class="achievement-tasks ms-4">
                  <?php foreach ($group['tasks'] as $task): ?>
                  <div class="input-group mb-2">
                    <input class="form-control" name="achievements[<?= $gi ?>][tasks][]" type="text" value="<?= htmlspecialchars($task) ?>" placeholder="Ex: Mise en place de la CI/CD">
                    <button class="btn btn-outline-danger remove-achievement-task" type="button">&times;</button>
                  </div>
                  <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary add-achievement-task ms-4">+ Tâche</button>
              </div>
              <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary add-achievement-group">+ Catégorie</button>
          </div>

          <?php include '_experience_skills_checkboxes.php'; ?>

          <?php include '_cv_profiles_checkboxes.php'; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_experience"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
