<?php
$selected_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$selected_message = $selected_id ? get_contact_message($selected_id) : null;
if ($selected_message && !$selected_message->is_read) {
    mark_message_read($selected_id);
    $selected_message->is_read = 1;
}
?>

<?php if ($selected_message): ?>
<div class="col-xl-8 col-lg-10">
    <a href="index.php?page=views_messages" class="d-inline-block mb-3">&larr; Retour à la liste</a>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><?= htmlspecialchars($selected_message->subject ?: '(sans objet)') ?></h6>
            <span class="text-muted small"><?= htmlspecialchars($selected_message->created_at) ?></span>
        </div>
        <div class="card-body">
            <p class="mb-1"><strong>De :</strong> <?= htmlspecialchars($selected_message->name) ?> &lt;<?= htmlspecialchars($selected_message->email) ?>&gt;</p>
            <?php if (!empty($selected_message->ip)): ?>
            <p class="mb-3 text-muted small">IP : <?= htmlspecialchars($selected_message->ip) ?></p>
            <?php endif; ?>
            <hr>
            <p style="white-space: pre-wrap;"><?= htmlspecialchars($selected_message->message) ?></p>
            <hr>
            <a class="btn btn-primary" href="mailto:<?= htmlspecialchars($selected_message->email) ?>?subject=<?= urlencode('Re: ' . ($selected_message->subject ?: 'votre message')) ?>">
                <i class="fas fa-reply"></i> Répondre par email
            </a>
            <form method="post" class="d-inline" onsubmit="return confirm('Supprimer ce message ?');">
                <input type="hidden" name="id_message" value="<?= $selected_message->id_message ?>">
                <button type="submit" name="delete_message" class="btn btn-outline-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>

<?php else: ?>
<div class="col-xl-10 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Messages reçus</h6>
        </div>
        <div class="card-body">
            <?php $messages = get_contact_messages(); ?>
            <?php if (empty($messages)): ?>
            <p class="text-muted mb-0">Aucun message reçu pour le moment.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th></th>
                            <th>De</th>
                            <th>Objet</th>
                            <th>Reçu le</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                        <tr class="<?= $msg->is_read ? '' : 'fw-bold' ?>">
                            <td><?php if (!$msg->is_read): ?><span class="badge bg-danger">Nouveau</span><?php endif; ?></td>
                            <td>
                                <a href="index.php?page=views_messages&amp;id=<?= $msg->id_message ?>">
                                    <?= htmlspecialchars($msg->name) ?>
                                </a>
                                <div class="text-muted small fw-normal"><?= htmlspecialchars($msg->email) ?></div>
                            </td>
                            <td><a href="index.php?page=views_messages&amp;id=<?= $msg->id_message ?>"><?= htmlspecialchars($msg->subject ?: '(sans objet)') ?></a></td>
                            <td class="fw-normal"><?= htmlspecialchars($msg->created_at) ?></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Supprimer ce message ?');">
                                    <input type="hidden" name="id_message" value="<?= $msg->id_message ?>">
                                    <button type="submit" name="delete_message" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>
