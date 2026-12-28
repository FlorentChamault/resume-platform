<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$competencies = get_competencies();
$is_new = isset($_GET['new']);
$item = $is_new ? null : pick_item($competencies, 'id_competency');

$rows = [];
foreach ($competencies as $x) {
    $rows[] = ['id' => (int) $x->id_competency, 'title' => $x->title, 'sub' => $x->description];
}
list_pane('views_competencies', $rows, $item ? (int) $item->id_competency : null, ['add' => url_to('views_competencies', ['new' => 1]), 'empty' => 'Aucune passion pour le moment.']);

if (!$item && !$is_new) {
    detail_empty('views_competencies', 'Ajoute ta première passion.');
    return;
}

detail_open($item->title ?? 'Ajouter une passion', '', 'views_competencies');
form_open('save_competency', $item ? ['id_competency' => $item->id_competency] : []);
field('Titre', 'title', $item->title ?? '', ['required' => true, 'max' => 128]);
icon_field($item->icon ?? '');
field("Ordre d'affichage", 'sort_order', $item->sort_order ?? ($competencies ? max(array_column($competencies, 'sort_order')) + 1 : 0), ['type' => 'number']);
field('Description', 'description', $item->description ?? '', ['type' => 'textarea', 'max' => 512]);
form_close($item ? 'Enregistrer' : 'Ajouter', $item ? null : url_to('views_competencies'),
    $item ? ['type' => 'competency', 'id' => $item->id_competency, 'question' => "Supprimer « $item->title » ?"] : null);
detail_close();
