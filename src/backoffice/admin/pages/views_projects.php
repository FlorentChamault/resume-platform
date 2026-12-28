<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$projects = get_projects();
$is_new = isset($_GET['new']);
$item = $is_new ? null : pick_item($projects, 'id_project');

$rows = [];
foreach ($projects as $x) {
    $rows[] = ['id' => (int) $x->id_project, 'title' => $x->title, 'sub' => $x->category, 'right' => $x->featured ? 'En vedette' : '', 'right2' => $x->published_at ? substr($x->published_at, 0, 4) : ''];
}
list_pane('views_projects', $rows, $item ? (int) $item->id_project : null, ['add' => url_to('views_projects', ['new' => 1]), 'empty' => 'Aucun projet pour le moment.']);

if (!$item && !$is_new) {
    detail_empty('views_projects', 'Ajoute ton premier projet.');
    return;
}

detail_open($item->title ?? 'Ajouter un projet', '', 'views_projects');
if ($item): ?>
<div class="act"><a class="s" href="<?= e(cv_url('/article.php', ['slug' => $item->slug])) ?>" target="_blank" rel="noopener">Voir en ligne</a></div>
<?php endif;
form_open('save_project', $item ? ['id_project' => $item->id_project] : [], ['files' => true]);
// Une catégorie hors de la liste (ancienne donnée) reste proposée.
$categories = array_unique(array_merge(PROJECT_CATEGORIES, $item ? [$item->category] : []));
field('Titre', 'title', $item->title ?? '', ['required' => true, 'max' => 255, 'help' => $item ? "Changer le titre change aussi l'adresse de la page." : null]);
select_field('Catégorie', 'category', $item->category ?? '', array_combine($categories, $categories));
field('Phrase de présentation', 'excerpt', $item->excerpt ?? '', ['wide' => true, 'max' => 512]);
field('Lien externe', 'external_url', $item->external_url ?? '', ['type' => 'url', 'max' => 512]);
field('Publié le', 'published_at', $item->published_at ?? '', ['type' => 'date']);
field("Ordre d'affichage", 'sort_order', $item->sort_order ?? 0, ['type' => 'number']);
check_field('Mettre en vedette', 'featured', $item->featured ?? false);
echo '<div class="t avec">';
if (!empty($item->image)) {
    echo '<img src="', e(cv_url('/' . $item->image)), '" alt="Image actuelle" height="80">';
}
field('Image', 'image', '', ['type' => 'file', 'attrs' => 'accept="image/*"', 'help' => !empty($item->image) ? "Laisse vide pour garder l'actuelle." : 'JPEG, PNG, WebP ou GIF.']);
echo '</div>';
field('Article complet', 'content', $item->content ?? '', ['type' => 'textarea', 'rows' => 14, 'help' => 'Markdown accepté : titres, listes, gras, code, liens.']);
cv_profiles_field('project', $item->id_project ?? null);
form_close($item ? 'Enregistrer' : 'Ajouter', $item ? null : url_to('views_projects'),
    $item ? ['type' => 'project', 'id' => $item->id_project, 'question' => "Supprimer « $item->title » ?"] : null);
detail_close();
