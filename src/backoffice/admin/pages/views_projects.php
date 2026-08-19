<?php $projects = get_projects(); ?>
<div class="col-xl-12">
<div class="card shadow p-4 mb-4">
    <h4 class="mb-4">Projects</h4>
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
                    <button type="button" class="btn btn-outline-danger delete_project" data-id="<?= $project->id_project ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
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
