<?php
// $item = null (Add) ou un objet project (Edit). $modal_id fourni par l'appelant.
$is_edit = $item !== null;
$checked_profile_ids = $is_edit ? get_item_profile_ids('project', $item->id_project) : [];
?>
<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title"><?= $is_edit ? 'Edit project' : 'Add project' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($is_edit): ?>
          <input type="hidden" name="id_project" value="<?= $item->id_project ?>">
          <?php endif; ?>
          <div class="row mb-3">
            <div class="col-6">
              <label class="form-label" for="title_<?= $modal_id ?>">Title</label>
              <input class="form-control" id="title_<?= $modal_id ?>" name="title" type="text" value="<?= htmlspecialchars($item->title ?? '') ?>" required>
            </div>
            <div class="col-3">
              <label class="form-label" for="category_<?= $modal_id ?>">Category</label>
              <select class="form-control" id="category_<?= $modal_id ?>" name="category">
                <?php foreach (['Lab', 'Article', 'Project'] as $cat): ?>
                <option value="<?= $cat ?>" <?= ($item->category ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-3">
              <label class="form-label" for="sort_order_<?= $modal_id ?>">Sort order</label>
              <input class="form-control" id="sort_order_<?= $modal_id ?>" name="sort_order" type="number" value="<?= htmlspecialchars($item->sort_order ?? '0') ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="excerpt_<?= $modal_id ?>">Excerpt (short teaser)</label>
            <input class="form-control" id="excerpt_<?= $modal_id ?>" name="excerpt" type="text" maxlength="512" value="<?= htmlspecialchars($item->excerpt ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label" for="content_<?= $modal_id ?>">Content (full article)</label>
            <textarea class="form-control" id="content_<?= $modal_id ?>" name="content" rows="8"><?= htmlspecialchars($item->content ?? '') ?></textarea>
            <div class="form-text">Markdown supporté (titres #, listes, **gras**, code, liens...) — rendu façon README dans la modal du portfolio.</div>
          </div>
          <div class="row mb-3">
            <div class="col-6">
              <label class="form-label" for="image_<?= $modal_id ?>">Image<?= $is_edit ? ' (laisser vide pour garder l\'actuelle)' : '' ?></label>
              <input class="form-control" id="image_<?= $modal_id ?>" name="image" type="file" accept="image/*">
              <?php if ($is_edit && !empty($item->image)): ?>
              <img src="<?= CV_BASE_URL ?>/<?= htmlspecialchars($item->image) ?>" width="80" class="mt-2 rounded">
              <?php endif; ?>
            </div>
            <div class="col-6">
              <label class="form-label" for="external_url_<?= $modal_id ?>">External URL (repo, article...)</label>
              <input class="form-control" id="external_url_<?= $modal_id ?>" name="external_url" type="url" value="<?= htmlspecialchars($item->external_url ?? '') ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-6">
              <label class="form-label" for="published_at_<?= $modal_id ?>">Published date</label>
              <input class="form-control" id="published_at_<?= $modal_id ?>" name="published_at" type="date" value="<?= htmlspecialchars($item->published_at ?? '') ?>">
            </div>
            <div class="col-6 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" id="featured_<?= $modal_id ?>" name="featured" type="checkbox" <?= !empty($item->featured) ? 'checked' : '' ?>>
                <label class="form-check-label" for="featured_<?= $modal_id ?>">Featured</label>
              </div>
            </div>
          </div>

          <?php include '_cv_profiles_checkboxes.php'; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="save_project"><?= $is_edit ? 'Enregistrer' : 'Ajouter' ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
