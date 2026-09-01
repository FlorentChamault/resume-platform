<?php
if (isset($_POST['save_experience'])) {

    $id_job = !empty($_POST['id_job']) ? (int) $_POST['id_job'] : null;
    $company_name = trim($_POST['company_name'] ?? '');
    $job_title = trim($_POST['job_title'] ?? '');
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
    $history = trim($_POST['history'] ?? '');
    // N'a de sens que pour un poste "Présent" -> ignoré si une end_date est fournie.
    $pinned_top = ($end_date === null && !empty($_POST['pinned_top'])) ? 1 : 0;

    $description = build_achievement_description($_POST['achievements'] ?? []);

    $errors = [];
    if (empty($company_name) || empty($job_title)) {
        $errors[] = 'Company et Job title sont obligatoires.';
    }

    if (empty($errors)) {
        $logo_company = null;
        if (!empty($_FILES['logo']['tmp_name']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $logo_company = file_get_contents($_FILES['logo']['tmp_name']);
        }

        $is_update = (bool) $id_job;
        $id_job = save_experience($id_job, $company_name, $job_title, $start_date, $end_date, $description, $history, $logo_company, $pinned_top);
        sync_item_profiles('experience', $id_job, $_POST['profiles'] ?? []);
        sync_experience_skills($id_job, $_POST['skills'] ?? []);
        flash('success', $is_update ? 'Expérience mise à jour.' : 'Expérience ajoutée.');
        header('Location: index.php?page=views_experience');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}

// Achievements avec catégories optionnelles : chaque groupe posté a une
// 'category' (peut être vide -> tâches affichées à plat, sans en-tête) et
// des 'tasks'. Stocké en HTML dans experience.description, toujours prêt à
// être inséré tel quel dans le <ul class="timeline-bullets"> du front
// (une catégorie devient un <li> contenant son propre <h5> + <ul>, donc
// imbrication de listes valide ; une tâche sans catégorie reste un <li> à
// plat comme avant ce changement -> les anciennes entrées jamais rééditées
// restent lisibles par parse_achievement_groups() ci-dessous).
function build_achievement_description(array $groups)
{
    $description = '';
    foreach ($groups as $group) {
        $category = trim($group['category'] ?? '');
        $tasks = array_filter(array_map('trim', $group['tasks'] ?? []), fn($t) => $t !== '');
        if (empty($tasks)) {
            continue;
        }
        if ($category === '') {
            foreach ($tasks as $task) {
                $description .= '<li>' . htmlspecialchars($task) . '</li>';
            }
        } else {
            $description .= '<li class="achv-group"><h5>' . htmlspecialchars($category) . '</h5><ul>';
            foreach ($tasks as $task) {
                $description .= '<li>' . htmlspecialchars($task) . '</li>';
            }
            $description .= '</ul></li>';
        }
    }
    return $description;
}

// Sens inverse, pour préremplir le formulaire d'édition : reconstruit les
// groupes catégorie/tâches à partir du HTML stocké.
function parse_achievement_groups($description)
{
    $description = trim((string) $description);
    if ($description === '') {
        return [];
    }

    $html = html_entity_decode($description, ENT_QUOTES);
    $groups = [];

    $flat = preg_replace_callback(
        '/<li class="achv-group"><h5>(.*?)<\/h5><ul>(.*?)<\/ul><\/li>/is',
        function ($m) use (&$groups) {
            $tasks = [];
            if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $m[2], $tm)) {
                $tasks = array_map('html_entity_decode', $tm[1]);
            }
            $groups[] = ['category' => html_entity_decode($m[1]), 'tasks' => $tasks ?: ['']];
            return '';
        },
        $html
    );

    // Ce qui reste : anciennes lignes à plat (jamais catégorisées), y
    // compris les style="margin-left:..." de l'import d'origine 2016.
    $flat = preg_replace('/\s*style="[^"]*"/i', '', $flat);
    if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $flat, $fm)) {
        $flat_tasks = array_map('html_entity_decode', $fm[1]);
        if (!empty($flat_tasks)) {
            array_unshift($groups, ['category' => '', 'tasks' => $flat_tasks]);
        }
    }

    return $groups;
}

function save_experience($id_job, $company_name, $job_title, $start_date, $end_date, $description, $history, $logo_company, $pinned_top = 0)
{
    global $db;

    $p = [
        'company_name' => $company_name,
        'job_title' => $job_title,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'description' => $description,
        'history' => $history,
        'pinned_top' => $pinned_top,
    ];

    if ($id_job) {
        $p['id_job'] = $id_job;
        $sql = "UPDATE experience SET company_name = :company_name, job_title = :job_title,
                start_date = :start_date, end_date = :end_date, description = :description,
                history = :history, pinned_top = :pinned_top" . ($logo_company !== null ? ', logo_company = :logo_company' : '') . "
                WHERE id_job = :id_job";
    } else {
        $sql = "INSERT INTO experience (company_name, job_title, start_date, end_date, description, history, logo_company, pinned_top)
                VALUES (:company_name, :job_title, :start_date, :end_date, :description, :history, :logo_company, :pinned_top)";
    }

    if ($logo_company !== null || !$id_job) {
        $p['logo_company'] = $logo_company;
    }

    $req = $db->prepare($sql);
    $req->execute($p);

    return $id_job ?: (int) $db->lastInsertId();
}
