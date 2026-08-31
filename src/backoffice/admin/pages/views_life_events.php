<?php $life_events = get_life_events(); ?>
<link rel="stylesheet" href="assets/vendor/fa4/css/font-awesome.min.css">
<link rel="stylesheet" href="assets/css/icon-picker.css">

<div class="col-xl-12">
<div class="card shadow p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0">Voyages &amp; Loisirs</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addLifeEvent">+ Add event</button>
    </div>
    <p class="text-muted small">Voyages, loisirs, moments marquants (certification obtenue, etc.) — affichés dans la colonne "vie perso" du Changelog, en regard de l'expérience et de la formation.</p>
    <table class="table">
        <thead>
            <tr>
                <th>Icon</th>
                <th>Title</th>
                <th>Description</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($life_events as $event): ?>
            <tr id="life_event_<?= $event->id_event ?>">
                <td><i class="fa <?= htmlspecialchars($event->icon) ?>"></i> <?= htmlspecialchars($event->icon) ?></td>
                <td><?= htmlspecialchars($event->title) ?></td>
                <td><?= htmlspecialchars($event->description) ?></td>
                <td><?= htmlspecialchars($event->event_date) ?></td>
                <td>
                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editLifeEvent<?= $event->id_event ?>">Edit</button>
                    <button type="button" class="btn btn-outline-danger delete_life_event" data-id="<?= $event->id_event ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<?php
$item = null;
$modal_id = 'addLifeEvent';
include '_life_event_form.php';

foreach ($life_events as $event) {
    $item = $event;
    $modal_id = 'editLifeEvent' . $event->id_event;
    include '_life_event_form.php';
}
?>

<script src="assets/js/fa4-icons.js"></script>
<script src="assets/js/icon-picker.js"></script>
<script>
document.querySelectorAll('.delete_life_event').forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (!confirm('Supprimer cet événement ?')) return;
        var id = btn.dataset.id;
        fetch('ajax/delete_life_event.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        }).then(function (res) {
            if (res.ok) document.getElementById('life_event_' + id).remove();
        });
    });
});
</script>
