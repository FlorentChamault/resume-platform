<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Toutes les suppressions du bo. type => [table, clé primaire, type dans
// profile_items (null si l'élément n'est pas filtrable par version), écran].
const DELETABLE = [
    'experience' => ['experience', 'id_job', 'experience', 'views_experience'],
    'education' => ['education', 'id_class', 'education', 'views_education'],
    'skill' => ['skills', 'id_skill', 'skill', 'views_skill_new'],
    'skill_group' => ['skill_group', 'id_skill_group', null, 'views_skill_new'],
    'project' => ['projects', 'id_project', 'project', 'views_projects'],
    'competency' => ['competencies', 'id_competency', null, 'views_competencies'],
    'life_event' => ['life_events', 'id_event', null, 'views_life_events'],
    'cv_profile' => ['cv_profiles', 'id_profile', null, 'views_cv_profiles'],
    'job_posting' => ['job_postings', 'id_posting', null, 'views_job_board'],
    'message' => ['contact_messages', 'id_message', null, 'views_messages'],
];

function handle_delete()
{
    global $db;
    $type = post('delete_item');
    $id = (int) post('delete_id');
    if (!isset(DELETABLE[$type]) || !$id) {
        form_failed("Suppression refusée : élément inconnu.");
        return;
    }
    [$table, $pk, $item_type, $page] = DELETABLE[$type];
    $skill_names = match ($type) {
        'skill' => array_column(fetch_objects("SELECT skill_name FROM skills WHERE id_skill = :id", ['id' => $id]), 'skill_name'),
        'skill_group' => array_column(fetch_objects("SELECT skill_name FROM skills WHERE skill_id_group = :id", ['id' => $id]), 'skill_name'),
        default => [],
    };

    // profile_items n'a pas de clé étrangère vers les éléments (lien
    // polymorphe) : sans ce ménage, un futur élément reprenant le même
    // identifiant hériterait des versions de l'ancien.
    if ($item_type) {
        $db->prepare("DELETE FROM profile_items WHERE item_type = :type AND item_id = :id")->execute(['type' => $item_type, 'id' => $id]);
    }
    // La base supprime aussi les compétences de la catégorie (ON DELETE CASCADE).
    if ($type === 'skill_group') {
        $db->prepare("DELETE FROM profile_items WHERE item_type = 'skill' AND item_id IN (SELECT id_skill FROM skills WHERE skill_id_group = :id)")->execute(['id' => $id]);
    }
    $db->prepare("DELETE FROM $table WHERE $pk = :id")->execute(['id' => $id]);

    // Une compétence supprimée sort aussi du CV de base, sinon chaque CV
    // ciblé la reprendrait. Les CV ciblés déjà faits ne changent pas.
    $removed = $skill_names ? skills_removed_from_base_cv($skill_names) : [];
    flash('success', $removed ? 'Supprimé, aussi du CV de base : ' . implode(', ', $removed) . '.' : 'Supprimé.');
    redirect_to($page);
}

// Retire ces compétences de la ligne Compétences du CV de base enregistré,
// dans chacune de ses langues. Renvoie celles qui y figuraient.
function skills_removed_from_base_cv(array $skill_names)
{
    require_once __DIR__ . '/cv_document.func.php';
    $removed = [];
    foreach (base_cv_langs() as $lang) {
        $cv = get_cv_document(null, $lang);
        $before = $cv['skills'];
        foreach ($skill_names as $name) {
            $skills = skills_without($cv['skills'], $name);
            if ($skills !== $cv['skills']) {
                $cv['skills'] = $skills;
                $removed[] = preg_replace('/\s*\(.*$/u', '', $name);
            }
        }
        if ($cv['skills'] !== $before) {
            save_cv_document(null, $cv);
        }
    }
    return array_values(array_unique($removed));
}
