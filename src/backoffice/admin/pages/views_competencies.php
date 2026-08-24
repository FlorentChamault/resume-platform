<?php $competencies = get_competencies(); ?>
<link rel="stylesheet" href="assets/vendor/fa4/css/font-awesome.min.css">
<link rel="stylesheet" href="assets/css/icon-picker.css">

<div class="col-xl-12">
<div class="card shadow p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0">Competencies / Passions</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCompetency">+ Add competency</button>
    </div>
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
                <td><i class="fa <?= htmlspecialchars($competency->icon) ?>"></i> <?= htmlspecialchars($competency->icon) ?></td>
                <td><?= htmlspecialchars($competency->title) ?></td>
                <td><?= htmlspecialchars($competency->description) ?></td>
                <td><?= $competency->sort_order ?></td>
                <td>
                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editCompetency<?= $competency->id_competency ?>">Edit</button>
                    <button type="button" class="btn btn-outline-danger delete_competency" data-id="<?= $competency->id_competency ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<?php
$item = null;
$modal_id = 'addCompetency';
include '_competency_form.php';

foreach ($competencies as $competency) {
    $item = $competency;
    $modal_id = 'editCompetency' . $competency->id_competency;
    include '_competency_form.php';
}
?>

<script src="assets/js/fa4-icons.js"></script>
<script src="assets/js/icon-picker.js"></script>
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
