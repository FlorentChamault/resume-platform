<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$events = get_life_events();
$is_new = isset($_GET['new']);
$item = $is_new ? null : pick_item($events, 'id_event');

$rows = [];
foreach ($events as $x) {
    $rows[] = ['id' => (int) $x->id_event, 'title' => $x->title, 'sub' => $x->description, 'right2' => substr($x->event_date, 0, 4)];
}
list_pane('views_life_events', $rows, $item ? (int) $item->id_event : null, ['add' => url_to('views_life_events', ['new' => 1]), 'empty' => 'Aucun événement pour le moment.']);

if (!$item && !$is_new) {
    detail_empty('views_life_events', 'Voyages, loisirs et certifications apparaissent dans ton parcours, à leur date.');
    return;
}

detail_open($item->title ?? 'Ajouter un événement', '', 'views_life_events');
form_open('save_life_event', $item ? ['id_event' => $item->id_event] : []);
field('Titre', 'title', $item->title ?? '', ['required' => true, 'max' => 255]);
icon_field($item->icon ?? '');
field('Date', 'event_date', $item->event_date ?? '', ['type' => 'date', 'required' => true]);
field('Description', 'description', $item->description ?? '', ['type' => 'textarea', 'max' => 500]);
form_close($item ? 'Enregistrer' : 'Ajouter', $item ? null : url_to('views_life_events'),
    $item ? ['type' => 'life_event', 'id' => $item->id_event, 'question' => "Supprimer « $item->title » ?"] : null);
detail_close();
