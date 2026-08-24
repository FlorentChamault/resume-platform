<?php $profiles = get_all_cv_profiles(); ?>
<div class="col-xl-12">
<div class="card shadow p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0">CV Profiles</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCvProfile">+ Add profile</button>
    </div>
    <p class="text-muted small">Un profil permet de composer une version ciblée du CV
    (ex: "DevOps", "Photographie") en cochant les expériences/formations/compétences/projets
    à y faire apparaître, depuis chacun de leurs formulaires.</p>
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>URL</th>
                <th>Statut</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($profiles as $profile): ?>
            <tr id="cv_profile_<?= $profile->id_profile ?>">
                <td><?= htmlspecialchars($profile->name) ?></td>
                <td><code>?profile=<?= htmlspecialchars($profile->slug) ?></code></td>
                <td><?= $profile->enabled ? '<span class="badge bg-success">Activé</span>' : '<span class="badge bg-secondary">Désactivé</span>' ?></td>
                <td><?= $profile->sort_order ?></td>
                <td>
                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editCvProfile<?= $profile->id_profile ?>">Edit</button>
                    <button type="button" class="btn btn-outline-danger delete_cv_profile" data-id="<?= $profile->id_profile ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<?php
$item = null;
$modal_id = 'addCvProfile';
include '_cv_profile_form.php';

foreach ($profiles as $profile) {
    $item = $profile;
    $modal_id = 'editCvProfile' . $profile->id_profile;
    include '_cv_profile_form.php';
}
?>

<script>
document.querySelectorAll('.delete_cv_profile').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Delete this CV profile? Les items qui y étaient rattachés ne seront plus filtrés dessus.')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_cv_profile.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('cv_profile_' + id).remove();
        });
    });
});
</script>
