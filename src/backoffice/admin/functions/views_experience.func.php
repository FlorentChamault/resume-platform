<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Les réalisations sont stockées en HTML dans experience.description, prêtes
// à être insérées telles quelles dans le <ul> du front : une tâche seule est
// un <li>, une catégorie est un <li class="achv-group"> qui contient son
// propre <h5> et son <ul>. Le front lit ce format, ne pas le changer.
function build_achievement_description(array $groups)
{
    $description = '';
    foreach ($groups as $group) {
        $category = trim($group['category'] ?? '');
        $tasks = array_filter(array_map('trim', (array) ($group['tasks'] ?? [])), fn($t) => $t !== '');
        if (empty($tasks)) {
            continue;
        }
        $items = implode('', array_map(fn($task) => '<li>' . htmlspecialchars($task) . '</li>', $tasks));
        $description .= $category === '' ? $items : '<li class="achv-group"><h5>' . htmlspecialchars($category) . '</h5><ul>' . $items . '</ul></li>';
    }
    return $description;
}

// Sens inverse, pour préremplir le formulaire. L'import de 2016 a stocké le
// HTML déjà échappé (« &lt;li style=... »), parfois mal fermé ou sans <li> :
// tout texte trouvé entre deux balises de liste devient une tâche. Rien ne
// disparaît donc à l'enregistrement suivant.
function parse_achievement_groups($description)
{
    $html = trim((string) $description);
    if (stripos($html, '<li') === false) {
        $html = html_entity_decode($html, ENT_QUOTES);
    }
    $groups = [];
    $tasks_of = fn($part) => array_values(array_filter(array_map(
        fn($text) => trim(html_entity_decode($text, ENT_QUOTES)),
        preg_split('#</?(?:li|ul)\b[^>]*>#i', $part)
    ), fn($text) => $text !== ''));

    $flat = preg_replace_callback(
        '/<li class="achv-group"><h5>(.*?)<\/h5><ul>(.*?)<\/ul><\/li>/is',
        function ($m) use (&$groups, $tasks_of) {
            $groups[] = ['category' => html_entity_decode($m[1], ENT_QUOTES), 'tasks' => $tasks_of($m[2])];
            return '';
        },
        $html
    );
    if ($flat_tasks = $tasks_of($flat)) {
        array_unshift($groups, ['category' => '', 'tasks' => $flat_tasks]);
    }
    return $groups;
}

function get_experience_logo($id_job)
{
    return fetch_objects("SELECT logo_company FROM experience WHERE id_job = :id", ['id' => $id_job])[0]->logo_company ?? null;
}

if (isset($_POST['save_experience'])) {
    $id_job = (int) post('id_job') ?: null;
    $is_current = isset($_POST['current_job']);
    $values = [
        'company_name' => post('company_name'),
        'job_title' => post('job_title'),
        'start_date' => post('start_date') ?: null,
        'end_date' => $is_current ? null : (post('end_date') ?: null),
        'description' => build_achievement_description(array_filter((array) ($_POST['achievements'] ?? []), 'is_array')),
        'history' => post('history'),
        // N'a de sens que pour un poste en cours.
        'pinned_top' => $is_current && isset($_POST['pinned_top']) ? 1 : 0,
    ];

    if ($values['company_name'] === '' || $values['job_title'] === '') {
        form_failed("Le poste et l'entreprise sont obligatoires.");
    } elseif (!$is_current && !$values['end_date']) {
        form_failed("Indique une date de fin, ou coche « J'y travaille encore ».");
    } elseif ($values['start_date'] && $values['end_date'] && $values['end_date'] < $values['start_date']) {
        form_failed('La date de fin est avant la date de début.');
    } elseif ($problem = upload_problem('logo', 'Logo')) {
        form_failed($problem);
    } elseif (can_save('experience', 'id_job', $id_job)) {
        if (has_upload('logo')) {
            $values['logo_company'] = file_get_contents($_FILES['logo']['tmp_name']);
        }
        $id = save_row('experience', 'id_job', $id_job, $values);
        sync_item_profiles('experience', $id, post_ids('profiles'));
        sync_experience_skills($id, post_ids('skills'));
        flash('success', $id_job ? 'Expérience enregistrée.' : 'Expérience ajoutée.');
        redirect_to('views_experience', ['id' => $id]);
    }
}
