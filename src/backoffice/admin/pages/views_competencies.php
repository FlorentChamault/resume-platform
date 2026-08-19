<?php $competencies = get_competencies(); ?>
<div class="col-xl-12">
<div class="card shadow p-4 mb-4">
    <h4 class="mb-4">Competencies / Passions</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Icon</th>
                <th>Title</th>
                <th>Description</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($competencies as $competency): ?>
            <tr id="competency_<?= $competency->id_competency ?>">
                <td><?= htmlspecialchars($competency->icon) ?></td>
                <td><?= htmlspecialchars($competency->title) ?></td>
                <td><?= htmlspecialchars($competency->description) ?></td>
                <td><?= $competency->sort_order ?></td>
                <td>
                    <button type="button" class="btn btn-outline-danger delete_competency" data-id="<?= $competency->id_competency ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
<script>
document.querySelectorAll('.delete_competency').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Delete this competency?')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_competency.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('competency_' + id).remove();
        });
    });
});
</script>
