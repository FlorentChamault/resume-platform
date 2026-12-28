<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

if (isset($_POST['save_skill_group'])) {
    $id_skill_group = (int) post('id_skill_group') ?: null;
    $name_group = post('name_group');

    if ($name_group === '') {
        form_failed('Le nom de la catégorie est obligatoire.');
    } elseif (can_save('skill_group', 'id_skill_group', $id_skill_group)) {
        $id = save_row('skill_group', 'id_skill_group', $id_skill_group, ['name_group' => $name_group, 'order_group' => (int) post('order_group')]);
        flash('success', $id_skill_group ? 'Catégorie enregistrée.' : 'Catégorie ajoutée.');
        redirect_to('views_skill_new', ['group' => $id]);
    }
}

if (isset($_POST['save_skill'])) {
    $id_skill = (int) post('id_skill') ?: null;
    $values = [
        'skill_name' => post('skill_name'),
        'skill_id_group' => (int) post('skill_id_group'),
        'skill_level' => max(0, min(100, (int) post('skill_level'))),
        'subcategory' => post('subcategory') ?: null,
    ];

    if ($values['skill_name'] === '' || !$values['skill_id_group']) {
        form_failed('Le nom et la catégorie sont obligatoires.');
    } elseif (can_save('skills', 'id_skill', $id_skill)) {
        $id = save_row('skills', 'id_skill', $id_skill, $values);
        sync_item_profiles('skill', $id, post_ids('profiles'));
        flash('success', $id_skill ? 'Compétence enregistrée.' : 'Compétence ajoutée.');
        redirect_to('views_skill_new', ['id' => $id]);
    }
}
