<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

function get_life_events()
{
    return fetch_objects("SELECT * FROM life_events ORDER BY event_date DESC, id_event DESC");
}

if (isset($_POST['save_life_event'])) {
    $id_event = (int) post('id_event') ?: null;
    $values = [
        'icon' => post('icon'),
        'title' => post('title'),
        'description' => post('description'),
        'event_date' => post('event_date'),
    ];

    if ($values['icon'] === '' || $values['title'] === '' || $values['event_date'] === '') {
        form_failed("Le titre, l'icône et la date sont obligatoires.");
    } elseif (can_save('life_events', 'id_event', $id_event)) {
        $id = save_row('life_events', 'id_event', $id_event, $values);
        flash('success', $id_event ? 'Événement enregistré.' : 'Événement ajouté.');
        redirect_to('views_life_events', ['id' => $id]);
    }
}
