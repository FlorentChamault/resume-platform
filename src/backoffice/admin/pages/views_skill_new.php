<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$groups = get_groups_skills();
$skills = get_skills_by_group();
$is_new = isset($_GET['new']);
$group_id = $_GET['group'] ?? null;
$item = $is_new || $group_id !== null ? null : pick_item($skills, 'id_skill');

$by_group = [];
foreach ($skills as $x) {
    $by_group[$x->skill_id_group][] = ['id' => (int) $x->id_skill, 'title' => $x->skill_name, 'sub' => $x->subcategory, 'right' => $x->skill_level . ' %'];
}
$rows = [];
foreach ($groups as $g) {
    $group_rows = $by_group[$g->id_skill_group] ?? [];
    $rows[] = ['heading' => $g->name_group, 'edit' => url_to('views_skill_new', ['group' => $g->id_skill_group]), 'empty' => $group_rows ? '' : 'Aucune compétence.'];
    $rows = array_merge($rows, $group_rows);
}
list_pane('views_skill_new', $rows, $item ? (int) $item->id_skill : null, [
    'add' => $groups ? url_to('views_skill_new', ['new' => 1]) : null,
    'filters' => '<a href="' . e(url_to('views_skill_new', ['group' => 'new'])) . '">Ajouter une catégorie</a>',
    'empty' => 'Aucune catégorie pour le moment.',
]);

// Catégorie
if ($group_id !== null):
    $group = null;
    foreach ($groups as $g) {
        if ((string) $g->id_skill_group === $group_id) { $group = $g; }
    }
    if (!$group && $group_id !== 'new') {
        detail_open('Compétences', "Cette catégorie n'existe plus.", 'views_skill_new');
        detail_close();
        return;
    }
    $count = $group ? count($by_group[$group->id_skill_group] ?? []) : 0;
    detail_open($group->name_group ?? 'Ajouter une catégorie', '', 'views_skill_new');
    form_open('save_skill_group', $group ? ['id_skill_group' => $group->id_skill_group] : []);
    field('Nom', 'name_group', $group->name_group ?? '', ['required' => true, 'max' => 255]);
    field("Ordre d'affichage", 'order_group', $group->order_group ?? ($groups ? max(array_column($groups, 'order_group')) + 1 : 1), ['type' => 'number']);
    form_close($group ? 'Enregistrer' : 'Ajouter', url_to('views_skill_new'), $group ? [
        'type' => 'skill_group', 'id' => $group->id_skill_group, 'question' => "Supprimer « $group->name_group » ?",
        'detail' => ($count > 1 ? "Ses $count compétences seront supprimées aussi." : ($count ? 'Sa compétence sera supprimée aussi.' : 'Cette catégorie est vide.'))
            . ($count ? ($count > 1 ? ' Elles sortent' : ' Elle sort') . ' aussi du CV de base ; les CV ciblés déjà préparés ne changent pas.' : ''),
    ] : null);
    detail_close();
    return;
endif;

if (!$item && !$is_new) {
    detail_empty('views_skill_new', $groups ? 'Ajoute ta première compétence.' : 'Commence par ajouter une catégorie.');
    return;
}

// Compétence
detail_open($item->skill_name ?? 'Ajouter une compétence', '', 'views_skill_new');
form_open('save_skill', $item ? ['id_skill' => $item->id_skill] : []);
field('Nom', 'skill_name', $item->skill_name ?? '', ['required' => true, 'max' => 255]);
select_field('Catégorie', 'skill_id_group', $item->skill_id_group ?? '', array_column($groups, 'name_group', 'id_skill_group'));
field('Sous-catégorie', 'subcategory', $item->subcategory ?? '', ['max' => 255, 'placeholder' => 'Cloud', 'attrs' => 'list="sous-categories"']);
$level = old('skill_level', $item->skill_level ?? 50);
?>
<div><label for="skill_level">Niveau : <output for="skill_level"><?= e($level) ?></output> %</label><input id="skill_level" name="skill_level" type="range" min="0" max="100" value="<?= e($level) ?>"></div>
<datalist id="sous-categories"><?php foreach (array_unique(array_filter(array_column($skills, 'subcategory'))) as $s): ?><option value="<?= e($s) ?>"></option><?php endforeach; ?></datalist>
<?php
cv_profiles_field('skill', $item->id_skill ?? null);
form_close($item ? 'Enregistrer' : 'Ajouter', $item ? null : url_to('views_skill_new'),
    $item ? ['type' => 'skill', 'id' => $item->id_skill, 'question' => "Supprimer « $item->skill_name » ?",
        'detail' => 'Elle sort aussi de la ligne Compétences du CV de base. Les CV ciblés déjà préparés gardent la leur.'] : null);
detail_close();
