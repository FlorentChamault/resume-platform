<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$profiles = get_all_cv_profiles();
$is_new = isset($_GET['new']);
$item = $is_new ? null : pick_item($profiles, 'id_profile');

$rows = [];
foreach ($profiles as $x) {
    $rows[] = [
        'id' => (int) $x->id_profile, 'title' => $x->name, 'sub' => '?profile=' . $x->slug,
        'right' => $x->enabled ? '' : 'Désactivée', 'right2' => plural((int) $x->item_count, 'élément', 'éléments'),
    ];
}
list_pane('views_cv_profiles', $rows, $item ? (int) $item->id_profile : null, ['add' => url_to('views_cv_profiles', ['new' => 1]), 'empty' => 'Aucune version pour le moment.']);

if (!$item && !$is_new) {
    detail_empty('views_cv_profiles', 'Une version est un CV filtré, avec sa propre adresse. Ajoute-en une.');
    return;
}

detail_open($item->name ?? 'Ajouter une version', '', 'views_cv_profiles');
if ($item && $item->enabled): ?>
<div class="act">
<a class="s" href="<?= e(cv_url('/', ['profile' => $item->slug, 'admin_preview' => 1])) ?>" target="_blank" rel="noopener">Voir en ligne</a>
<a class="s" href="<?= e(cv_url('/export.php', ['profile' => $item->slug])) ?>" target="_blank" rel="noopener">Télécharger le PDF</a>
</div>
<?php endif;
form_open('save_cv_profile', ($item ? ['id_profile' => $item->id_profile] : []) + ['has_items' => 1]);
field('Nom', 'name', $item->name ?? '', ['required' => true, 'max' => 100, 'placeholder' => 'DevOps',
    'help' => $item ? 'Adresse : ' . cv_url('/', ['profile' => $item->slug]) . "\nElle change si tu changes le nom." : null]);
field("Ordre d'affichage", 'sort_order', $item->sort_order ?? 0, ['type' => 'number']);
check_field('Version accessible en ligne', 'enabled', $item->enabled ?? true);
$items = $item ? get_cv_profile_items($item->id_profile) : [];
foreach (get_cv_profile_choices() as $type => [$legend, $options]) {
    if ($options) {
        checks_field($legend, "items_$type", $options, $items[$type] ?? []);
    }
}
form_close($item ? 'Enregistrer' : 'Ajouter', $item ? null : url_to('views_cv_profiles'),
    $item ? ['type' => 'cv_profile', 'id' => $item->id_profile, 'question' => "Supprimer « $item->name » ?", 'detail' => 'Son adresse ne fonctionnera plus. Les expériences et compétences restent dans ton CV complet.'] : null);
detail_close();
