<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$messages = get_contact_messages();
// Pas de premier message ouvert d'office : il serait marqué comme lu sans
// avoir été lu.
$message = pick_item($messages, 'id_message', false);

$rows = [];
foreach ($messages as $m) {
    $is_new = !$m->is_read && $m !== $message;
    $rows[] = [
        'id' => (int) $m->id_message, 'title' => $m->name, 'sub' => $m->subject ?: '(sans objet)',
        'right' => $is_new ? 'Nouveau' : '', 'class' => 'nv', 'right2' => fr_date($m->created_at),
    ];
}
list_pane('views_messages', $rows, $message ? (int) $message->id_message : null, ['empty' => 'Aucun message reçu pour le moment.']);

if ($message):
    if (!$message->is_read) {
        mark_message_read($message->id_message);
    }
    $subject = $message->subject ?: '(sans objet)';
    detail_open($subject, "$message->name, $message->email. Reçu le " . fr_date($message->created_at, true) . '.', 'views_messages');
    ?>
<p class="texte"><?= e($message->message) ?></p>
<div class="act haut">
<a class="p" href="mailto:<?= e(rawurlencode($message->email)) ?>?subject=<?= e(rawurlencode('Re: ' . $message->subject)) ?>">Répondre par e-mail</a>
<button class="d" form="suppr">Supprimer</button>
</div>
    <?php
    delete_form(['type' => 'message', 'id' => $message->id_message, 'question' => "Supprimer le message de $message->name ?"]);
    detail_close();
else:
    detail_empty('views_messages', $messages ? 'Choisis un message dans la liste.' : 'Les messages du formulaire de contact arrivent ici.');
endif;
