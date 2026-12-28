<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$experiences = get_experiences();
$is_new = isset($_GET['new']);
$item = $is_new ? null : pick_item($experiences, 'id_job');

$rows = [];
foreach ($experiences as $x) {
    $rows[] = [
        'id' => (int) $x->id_job, 'title' => $x->job_title, 'sub' => $x->company_name,
        'right' => $x->pinned_top ? 'En premier' : '', 'right2' => $x->end_date ? substr($x->end_date, 0, 4) : 'En poste',
    ];
}
list_pane('views_experience', $rows, $item ? (int) $item->id_job : null, ['add' => url_to('views_experience', ['new' => 1]), 'empty' => 'Aucune expérience pour le moment.']);

if (!$item && !$is_new) {
    detail_empty('views_experience', 'Ajoute ta première expérience.');
    return;
}

detail_open($item->job_title ?? 'Ajouter une expérience', '', 'views_experience');
form_open('save_experience', $item ? ['id_job' => $item->id_job] : [], ['files' => true]);
$is_current = $item && !$item->end_date;
field('Poste', 'job_title', $item->job_title ?? '', ['required' => true]);
field('Entreprise', 'company_name', $item->company_name ?? '', ['required' => true]);
field('Début', 'start_date', $item->start_date ?? '', ['type' => 'date']);
field('Fin', 'end_date', $item->end_date ?? '', ['type' => 'date']);
check_field("J'y travaille encore", 'current_job', $is_current);
check_field('Afficher en premier', 'pinned_top', $item->pinned_top ?? false);

$logo = $item ? get_experience_logo($item->id_job) : null;
$logo_info = $logo ? @getimagesizefromstring($logo) : false;
echo '<div class="t avec">';
if ($logo_info) {
    echo '<img src="data:', e($logo_info['mime']), ';base64,', base64_encode($logo), '" alt="Logo actuel" height="60">';
}
field("Logo de l'entreprise", 'logo', '', ['type' => 'file', 'attrs' => 'accept="image/*"', 'help' => $logo ? "Laisse vide pour garder l'actuel." : 'JPEG, PNG, WebP ou GIF.']);
echo '</div>';
field("Présentation de l'entreprise", 'history', $item->history ?? '', ['type' => 'textarea']);

// Réalisations : des groupes de tâches, avec une catégorie facultative.
$groups = is_resubmitted() ? array_filter((array) ($_POST['achievements'] ?? []), 'is_array') : ($item ? parse_achievement_groups($item->description) : []);
$groups = array_values($groups) ?: [['category' => '', 'tasks' => ['']]];
$task_html = fn($g, $task) => '<div class="ta"><input name="achievements[' . $g . '][tasks][]" value="' . e($task) . '" placeholder="Mise en place de la CI/CD" aria-label="Tâche"><button type="button" class="x" data-ote=".ta" aria-label="Retirer cette tâche">×</button></div>';
$group_html = fn($g, $category, $tasks) => '<div class="rg" data-g="' . $g . '"><div><input name="achievements[' . $g . '][category]" value="' . e($category) . '" placeholder="Catégorie, facultative" aria-label="Catégorie"><button type="button" class="x" data-ote=".rg" aria-label="Retirer ce groupe">×</button></div>'
    . implode('', array_map(fn($t) => $task_html($g, $t), $tasks)) . '<button type="button" class="x" data-tache>Ajouter une tâche</button></div>';
?>
<fieldset class="t" id="taches"><legend>Réalisations</legend>
<?php foreach ($groups as $g => $group) { echo $group_html($g, $group['category'] ?? '', (array) ($group['tasks'] ?? []) ?: ['']); } ?>
<template id="m-tache"><?= $task_html('__g__', '') ?></template>
<template id="m-groupe"><?= $group_html('__g__', '', ['']) ?></template>
<button type="button" class="x" data-rgt>Ajouter un groupe</button>
</fieldset>
<?php
$skills = array_column(get_skills_by_group(), 'skill_name', 'id_skill');
if ($skills) {
    checks_field('Compétences utilisées', 'skills', $skills, $item ? get_experience_skill_ids($item->id_job) : []);
}
cv_profiles_field('experience', $item->id_job ?? null);
form_close($item ? 'Enregistrer' : 'Ajouter', $item ? null : url_to('views_experience'),
    $item ? ['type' => 'experience', 'id' => $item->id_job, 'question' => "Supprimer « $item->job_title » chez $item->company_name ?"] : null);
detail_close();
