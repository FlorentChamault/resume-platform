<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$educations = get_educations();
$is_new = isset($_GET['new']);
$item = $is_new ? null : pick_item($educations, 'id_class');

$rows = [];
foreach ($educations as $x) {
    $rows[] = ['id' => (int) $x->id_class, 'title' => $x->class_title, 'sub' => $x->school_name, 'right2' => $x->end_date_class ?: $x->start_date_class];
}
list_pane('views_education', $rows, $item ? (int) $item->id_class : null, ['add' => url_to('views_education', ['new' => 1]), 'empty' => 'Aucune formation pour le moment.']);

if (!$item && !$is_new) {
    detail_empty('views_education', 'Ajoute ta première formation.');
    return;
}

detail_open($item->class_title ?? 'Ajouter une formation', '', 'views_education');
form_open('save_education', $item ? ['id_class' => $item->id_class] : []);
field('Diplôme', 'class_title', $item->class_title ?? '', ['required' => true, 'max' => 255]);
field('École', 'school_name', $item->school_name ?? '', ['required' => true, 'max' => 255]);
// Bornes du type YEAR de la base.
field('Année de début', 'start_date_class', $item->start_date_class ?? '', ['type' => 'number', 'attrs' => 'min="1901" max="2155"']);
field('Année de fin', 'end_date_class', $item->end_date_class ?? '', ['type' => 'number', 'attrs' => 'min="1901" max="2155"']);
cv_profiles_field('education', $item->id_class ?? null);
form_close($item ? 'Enregistrer' : 'Ajouter', $item ? null : url_to('views_education'),
    $item ? ['type' => 'education', 'id' => $item->id_class, 'question' => "Supprimer « $item->class_title » ?"] : null);
detail_close();
