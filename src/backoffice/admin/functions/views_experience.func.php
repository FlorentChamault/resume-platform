<?php
if (isset($_POST['save_experience'])) {

    $id_job = !empty($_POST['id_job']) ? (int) $_POST['id_job'] : null;
    $company_name = trim($_POST['company_name'] ?? '');
    $job_title = trim($_POST['job_title'] ?? '');
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
    $history = trim($_POST['history'] ?? '');

    // Les lignes d'achievements arrivent une par une (achievement[]) depuis
    // le petit éditeur JS du formulaire -> on les assemble en <li>.
    $achievements = array_filter(array_map('trim', $_POST['achievement'] ?? []));
    $description = '';
    foreach ($achievements as $achievement) {
        $description .= '<li>' . htmlspecialchars($achievement) . '</li>';
    }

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
        $id_job = save_experience($id_job, $company_name, $job_title, $start_date, $end_date, $description, $history, $logo_company);
        sync_item_profiles('experience', $id_job, $_POST['profiles'] ?? []);
        sync_experience_skills($id_job, $_POST['skills'] ?? []);
        flash('success', $is_update ? 'Expérience mise à jour.' : 'Expérience ajoutée.');
        header('Location: index.php?page=views_experience');
        exit;
    } else {
        flash('error', implode(' ', $errors));
    }
}

function save_experience($id_job, $company_name, $job_title, $start_date, $end_date, $description, $history, $logo_company)
{
    global $db;

    $p = [
        'company_name' => $company_name,
        'job_title' => $job_title,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'description' => $description,
        'history' => $history,
    ];

    if ($id_job) {
        $p['id_job'] = $id_job;
        $sql = "UPDATE experience SET company_name = :company_name, job_title = :job_title,
                start_date = :start_date, end_date = :end_date, description = :description,
                history = :history" . ($logo_company !== null ? ', logo_company = :logo_company' : '') . "
                WHERE id_job = :id_job";
    } else {
        $sql = "INSERT INTO experience (company_name, job_title, start_date, end_date, description, history, logo_company)
                VALUES (:company_name, :job_title, :start_date, :end_date, :description, :history, :logo_company)";
    }

    if ($logo_company !== null || !$id_job) {
        $p['logo_company'] = $logo_company;
    }

    $req = $db->prepare($sql);
    $req->execute($p);

    return $id_job ?: (int) $db->lastInsertId();
}
