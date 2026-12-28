<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

if (isset($_POST['save_competency'])) {
    $id_competency = (int) post('id_competency') ?: null;
    $values = [
        'icon' => post('icon'),
        'title' => post('title'),
        'description' => post('description'),
        'sort_order' => (int) post('sort_order'),
    ];

    if ($values['icon'] === '' || $values['title'] === '') {
        form_failed("Le titre et l'icône sont obligatoires.");
    } elseif (can_save('competencies', 'id_competency', $id_competency)) {
        $id = save_row('competencies', 'id_competency', $id_competency, $values);
        flash('success', $id_competency ? 'Passion enregistrée.' : 'Passion ajoutée.');
        redirect_to('views_competencies', ['id' => $id]);
    }
}
