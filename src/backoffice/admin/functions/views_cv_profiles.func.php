<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Éléments qu'une version peut contenir : type dans profile_items =>
// [titre du groupe, [identifiant => libellé]].
function get_cv_profile_choices()
{
    $choices = ['experience' => ['Expériences', []], 'education' => ['Formations', []], 'skill' => ['Compétences', []], 'project' => ['Projets', []]];
    foreach (get_experiences() as $x) {
        $choices['experience'][1][$x->id_job] = $x->job_title . ', ' . $x->company_name;
    }
    foreach (get_educations() as $x) {
        $choices['education'][1][$x->id_class] = $x->class_title;
    }
    foreach (get_skills_by_group() as $x) {
        $choices['skill'][1][$x->id_skill] = $x->skill_name;
    }
    foreach (get_projects() as $x) {
        $choices['project'][1][$x->id_project] = $x->title;
    }
    return $choices;
}

// Identifiants contenus dans une version, par type.
function get_cv_profile_items($id_profile)
{
    $items = [];
    foreach (fetch_objects("SELECT item_type, item_id FROM profile_items WHERE profile_id = :id", ['id' => $id_profile]) as $row) {
        $items[$row->item_type][] = (int) $row->item_id;
    }
    return $items;
}

function sync_cv_profile_items($id_profile)
{
    global $db;
    $db->prepare("DELETE FROM profile_items WHERE profile_id = :id")->execute(['id' => $id_profile]);
    $ins = $db->prepare("INSERT INTO profile_items (profile_id, item_type, item_id) VALUES (:profile_id, :item_type, :item_id)");
    foreach (get_cv_profile_choices() as $type => [, $options]) {
        foreach (post_ids("items_$type") as $item_id) {
            if (isset($options[$item_id])) {
                $ins->execute(['profile_id' => $id_profile, 'item_type' => $type, 'item_id' => $item_id]);
            }
        }
    }
}

if (isset($_POST['save_cv_profile'])) {
    $id_profile = (int) post('id_profile') ?: null;
    $name = post('name');

    if ($name === '') {
        form_failed('Le nom est obligatoire.');
    } elseif (can_save('cv_profiles', 'id_profile', $id_profile)) {
        $id = save_row('cv_profiles', 'id_profile', $id_profile, [
            'name' => $name,
            'slug' => unique_cv_profile_slug($name, $id_profile),
            'enabled' => isset($_POST['enabled']) ? 1 : 0,
            'sort_order' => (int) post('sort_order'),
        ]);
        // Le contenu n'est remplacé que si le formulaire l'affichait.
        if (isset($_POST['has_items'])) {
            sync_cv_profile_items($id);
        }
        flash('success', $id_profile ? 'Version enregistrée.' : 'Version ajoutée.');
        redirect_to('views_cv_profiles', ['id' => $id]);
    }
}
