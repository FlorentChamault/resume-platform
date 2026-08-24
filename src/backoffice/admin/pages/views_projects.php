<?php
$projects = get_projects();
$all_profiles = get_all_cv_profiles();
?>
<div class="col-xl-12">
<div class="card shadow p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0">Projects</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProject">+ Add project</button>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Featured</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $project): ?>
            <tr id="project_<?= $project->id_project ?>">
                <td><?= htmlspecialchars($project->title) ?></td>
                <td><?= htmlspecialchars($project->category) ?></td>
                <td><?= $project->featured ? 'Yes' : '' ?></td>
                <td><?= $project->sort_order ?></td>
                <td>
                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editProject<?= $project->id_project ?>">Edit</button>
                    <button type="button" class="btn btn-outline-danger delete_project" data-id="<?= $project->id_project ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<?php
$item = null;
$modal_id = 'addProject';
include '_project_form.php';

foreach ($projects as $project) {
    $item = $project;
    $modal_id = 'editProject' . $project->id_project;
    include '_project_form.php';
}
?>

<script>
document.querySelectorAll('.delete_project').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Delete this project?')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_project.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('project_' + id).remove();
        });
    });
});
</script>
