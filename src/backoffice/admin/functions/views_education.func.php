<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

if (isset($_POST['save_education'])) {
    $id_class = (int) post('id_class') ?: null;
    $values = [
        'class_title' => post('class_title'),
        'school_name' => post('school_name'),
        'start_date_class' => (int) post('start_date_class') ?: null,
        'end_date_class' => (int) post('end_date_class') ?: null,
    ];

    if ($values['class_title'] === '' || $values['school_name'] === '') {
        form_failed("Le diplôme et l'école sont obligatoires.");
    } elseif ($values['start_date_class'] && $values['end_date_class'] && $values['end_date_class'] < $values['start_date_class']) {
        form_failed("L'année de fin est avant l'année de début.");
    } elseif (can_save('education', 'id_class', $id_class)) {
        $id = save_row('education', 'id_class', $id_class, $values);
        sync_item_profiles('education', $id, post_ids('profiles'));
        flash('success', $id_class ? 'Formation enregistrée.' : 'Formation ajoutée.');
        redirect_to('views_education', ['id' => $id]);
    }
}
