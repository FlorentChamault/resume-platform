<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$show_all = isset($_GET['all']);
$keep = $show_all ? ['all' => 1] : [];
$all_postings = get_job_postings();
$postings = $show_all ? $all_postings : array_values(array_filter($all_postings, fn($p) => !in_array($p->status, JOB_STATUSES_CLOSED, true)));
$mode = isset($_GET['new']) ? 'new' : (isset($_GET['capture']) ? 'capture' : '');

// Une candidature fermée reste lisible par son lien, même hors de la liste filtrée.
$posting = $mode ? null : pick_item(isset($_GET['id']) ? $all_postings : $postings, 'id_posting');

// Sans CV ciblé, le score porte sur ce qu'il contiendrait : le CV de base,
// dans la langue de l'annonce.
$rows = [];
foreach ($postings as $p) {
    $score = match_posting($p, get_cv_document($p->id_posting) ?? base_cv_for($p))['score'];
    $rows[] = [
        'id' => (int) $p->id_posting, 'title' => $p->title, 'sub' => $p->company,
        'right' => $score === null ? '' : "$score %", 'class' => $score === null ? '' : match_level($score), 'right2' => JOB_STATUSES[$p->status],
    ];
}
$filter = fn($label, $on, $params) => '<a href="' . e(url_to('views_job_board', $params)) . '"' . ($on ? ' aria-current="true"' : '') . '>' . $label . '</a>';
list_pane('views_job_board', $rows, $posting ? (int) $posting->id_posting : null, [
    'add' => url_to('views_job_board', ['new' => 1]),
    'filters' => $filter('En cours', !$show_all && $mode !== 'capture', []) . $filter('Toutes', $show_all, ['all' => 1]) . $filter('Capturer une annonce', $mode === 'capture', ['capture' => 1]),
    'empty' => $all_postings ? 'Aucune candidature en cours.' : 'Aucune candidature pour le moment.',
    'params' => $keep,
]);

// ------------------------------------------------------------
// Capture depuis le navigateur
// ------------------------------------------------------------
if ($mode === 'capture'):
    $bookmarklet = get_bookmarklet();
    detail_open('Capturer une annonce', "Depuis LinkedIn, Indeed ou un autre site, ce favori ouvre le formulaire d'ajout avec le titre, le lien et le texte de l'annonce déjà remplis. Reste connecté ici avant de t'en servir, sinon la capture est perdue.", 'views_job_board');
    ?>
<h2>Sur ordinateur</h2>
<p>Glisse ce bouton dans ta barre de favoris, puis clique dessus depuis une annonce.</p>
<p class="haut"><a class="p" href="<?= e($bookmarklet) ?>" data-favori>Ajouter à mes candidatures</a></p>
<h2>Sur iPad et iPhone</h2>
<ol class="etap">
<li>Ajoute n'importe quelle page aux favoris : bouton Partager, puis « Ajouter aux favoris ».</li>
<li>Ouvre tes favoris, touche « Modifier » et choisis celui que tu viens de créer.</li>
<li>Remplace son adresse par le code ci-dessous, donne-lui un nom et enregistre.</li>
<li>Depuis une annonce, ouvre tes favoris et touche celui-ci.</li>
</ol>
<div class="copie"><input id="code" value="<?= e($bookmarklet) ?>" readonly aria-label="Code du favori"><button type="button" class="s" data-copie="code">Copier le code</button></div>
    <?php
    detail_close();

// ------------------------------------------------------------
// Ajout et modification
// ------------------------------------------------------------
elseif ($mode === 'new' || ($posting && isset($_GET['edit']))):
    // Capture reçue par quick_add_job.php : lue une seule fois.
    $quick_add = $mode === 'new' ? ($_SESSION['quick_add_job'] ?? null) : null;
    unset($_SESSION['quick_add_job']);
    $is_edit = $posting !== null;
    $back = $is_edit ? url_to('views_job_board', ['id' => $posting->id_posting] + $keep) : url_to('views_job_board');
    detail_open($is_edit ? $posting->title : 'Ajouter une candidature', $quick_add ? "Annonce capturée. Vérifie le poste et indique l'entreprise, puis ajoute." : '', 'views_job_board');
    form_open('save_job_posting', $is_edit ? ['id_posting' => $posting->id_posting] : [], ['dirty' => (bool) $quick_add]);
    field('Poste', 'title', $posting->title ?? mb_substr($quick_add['title'] ?? '', 0, 255), ['required' => true, 'max' => 255]);
    field('Entreprise', 'company', $posting->company ?? '', ['required' => true, 'max' => 255]);
    field("Lien de l'annonce", 'url', $posting->url ?? mb_substr($quick_add['url'] ?? '', 0, 1024), ['type' => 'url', 'max' => 1024]);
    [$source, $sources] = job_source_options($posting->source ?? job_source_from_url($quick_add['url'] ?? ''));
    select_field('Source', 'source', $source, $sources);
    field('Lieu', 'location', $posting->location ?? '', ['max' => 255, 'placeholder' => 'Montréal, télétravail…']);
    field('Date limite', 'deadline', $posting->deadline ?? '', ['type' => 'date']);
    field('Repérée le', 'found_at', $posting->found_at ?? date('Y-m-d'), ['type' => 'date']);
    field('Envoyée le', 'applied_at', $posting->applied_at ?? '', ['type' => 'date']);
    field("Texte de l'annonce", 'description', $posting->description ?? $quick_add['text'] ?? '', ['type' => 'textarea', 'rows' => 10, 'help' => "Colle l'annonce complète : elle sert à repérer les exigences."]);
    field('Notes', 'notes', $posting->notes ?? '', ['type' => 'textarea']);
    form_close($is_edit ? 'Enregistrer' : 'Ajouter', $back);
    detail_close();

// ------------------------------------------------------------
// Fiche d'une candidature
// ------------------------------------------------------------
elseif ($posting):
    $cv = get_cv_document($posting->id_posting);
    $base_cv = $cv ? get_base_cv($cv['lang']) : base_cv_for($posting);
    // La langue ne se dit que si le CV de base en a plusieurs.
    $in_lang = count(base_cv_langs()) > 1 ? ' en ' . mb_strtolower(CV_LANGS[$base_cv['lang']] ?? $base_cv['lang']) : '';
    // « Actualiser le match » : le match porte sur le back office du moment, ses
    // expériences comprises, plutôt que sur le CV, qui ne change pas.
    $on_back_office = isset($_GET['match']);
    $match = match_posting($posting, $on_back_office ? cv_with_backend_experiences($base_cv) : ($cv ?? $base_cv));
    $headline = $cv && !$on_back_office ? headline_to_set($posting, $cv, $base_cv) : '';
    $proposed = $on_back_office ? [] : $match['to_add'];
    $pdf = 'cv_pdf.php?id=' . (int) $posting->id_posting;
    $facts = array_filter([$posting->company, $posting->location, $posting->source]);
    $when = $posting->status === 'to_apply' && $posting->deadline ? 'À envoyer avant le ' . fr_date($posting->deadline) . '.'
        : ($posting->applied_at ? 'Envoyée le ' . fr_date($posting->applied_at) . '.'
        : ($posting->found_at ? 'Repérée le ' . fr_date($posting->found_at) . '.' : ''));
    detail_open($posting->title, implode(', ', $facts) . '. ' . $when, 'views_job_board');
    ?>
<form method="post" class="etapes" aria-label="Étape">
<input type="hidden" name="update_job_status" value="1"><input type="hidden" name="id_posting" value="<?= (int) $posting->id_posting ?>">
<?php foreach (JOB_STATUSES as $key => $label): ?>
<button name="status" value="<?= e($key) ?>" aria-pressed="<?= $key === $posting->status ? 'true' : 'false' ?>"><?= e($label) ?></button>
<?php endforeach; ?>
</form>

<section class="corr" aria-label="Correspondance avec l'annonce">
<?php if ($match['score'] !== null): $level = match_level($match['score']); ?>
<div class="note <?= $level ?>">
<svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="53" pathLength="100"/><circle cx="60" cy="60" r="53" pathLength="100" stroke-dasharray="<?= $match['score'] ?> 100"/></svg>
<p><b><?= $match['score'] ?> %</b>Correspondance</p>
</div>
<div class="barres">
<?php foreach ($match['bars'] as $bar): ?>
<p><span><?= e($bar['label']) ?></span><span><?= $bar['value'] ?> %<?= $bar['issues'] ? ', ' . $bar['issues'] . ' à revoir' : '' ?></span><i class="<?= match_level($bar['value']) ?>"><i style="width:<?= $bar['value'] ?>%"></i></i></p>
<?php endforeach; ?>
</div>
<?php else: ?>
<p class="sous"><?= $posting->description ? "Pas de score : cette annonce ne cite aucun outil ni aucune compétence repérable."
    : "Pas de score : colle le texte de l'annonce avec « Modifier l'offre »." ?></p>
<?php endif; ?>
<div class="cv">
<div class="etat">
<p><?= $on_back_office ? 'Match actualisé : il porte sur ton CV de base, tes expériences et tes compétences du moment.' . ($cv ? ' Le CV ciblé, mis à jour le ' . e(fr_date($cv['updated_at'])) . ', ne change pas.' : '')
    : ($cv ? 'CV ciblé' . e($in_lang) . ' mis à jour le ' . e(fr_date($cv['updated_at'])) . '. Le score porte sur ce CV.'
        : 'Pas encore de CV ciblé.' . ($match['score'] === null ? '' : ' Le score porte sur ton CV de base' . e($in_lang) . ($in_lang ? ", la langue de l'offre," : '') . ' et tes compétences.')) ?></p>
<?php if ($proposed): ?>
<p class="ajout">Dans tes compétences, pas encore dans ce CV : <?= e(implode(', ', array_column($proposed, 'name'))) ?>.<?= $cv ? '' : ' Ajout automatique au CV ciblé.' ?></p>
<?php endif; ?>
<?php if ($headline !== ''): ?><p class="ajout">Titre proposé pour cette offre : <?= e($headline) ?></p><?php endif; ?>
</div>
<div class="act">
<?php if ($cv): ?>
<a class="p" href="<?= e($pdf) ?>" target="_blank" data-pdf>Prévisualiser le CV</a>
<a class="s" href="<?= e($pdf) ?>&amp;dl=1" target="_blank" rel="noopener">Télécharger le PDF</a>
<a class="s" href="<?= e(url_to('views_cv_document', ['id' => $posting->id_posting])) ?>">Modifier le CV</a>
<?php if ($proposed || $headline !== ''): ?><form method="post"><input type="hidden" name="id_posting" value="<?= (int) $posting->id_posting ?>"><button class="s" name="update_cv" value="1">Compléter le CV</button></form><?php endif; ?>
<?php else: ?>
<form method="post"><input type="hidden" name="id_posting" value="<?= (int) $posting->id_posting ?>"><button class="p" name="create_cv" value="1">Préparer le CV ciblé</button></form>
<?php endif; ?>
</div>
</div>
</section>

<div class="act offre">
<?php if (is_web_url($posting->url)): ?><a class="s" href="<?= e($posting->url) ?>" target="_blank" rel="noopener noreferrer">Voir l'annonce</a><?php endif; ?>
<a class="s" href="<?= e(url_to('views_job_board', ['id' => $posting->id_posting, 'edit' => 1] + $keep)) ?>">Modifier l'offre</a>
<?php if ($on_back_office): ?>
<a class="s" href="<?= e(url_to('views_job_board', ['id' => $posting->id_posting] + $keep)) ?>"><?= $cv ? 'Match du CV ciblé' : 'Match du CV de base' ?></a>
<?php else: ?>
<a class="s" href="<?= e(url_to('views_job_board', ['id' => $posting->id_posting, 'match' => 1] + $keep)) ?>">Actualiser le match</a>
<?php endif; ?>
<button class="d pousse" form="suppr">Supprimer</button>
</div>
<?php delete_form(['type' => 'job_posting', 'id' => $posting->id_posting, 'question' => "Supprimer « $posting->title » ?", 'detail' => $cv ? 'Son CV ciblé sera supprimé aussi.' : 'Cette action est définitive.']); ?>

<?php if ($match['requirements']): ?>
<h2>Exigences de l'annonce</h2>
<?php if (!$match['has_section'] && $match['score'] !== null): ?><p class="aide">Aucune liste d'exigences repérée : voici les phrases de l'annonce qui citent un outil.</p><?php endif; ?>
<ul class="ex">
<?php foreach ($match['requirements'] as $requirement):
    [$class, $verdict] = match (true) {
        $requirement['part'] === null => ['libre', 'À vérifier toi-même'],
        $requirement['part'] >= 1 => ['', 'Couvert : ' . implode(', ', $requirement['found'])],
        $requirement['part'] > 0 => ['cite', 'Manque : ' . implode(', ', $requirement['missing'])],
        default => ['m', 'Absent : ' . implode(', ', $requirement['missing'])],
    };
?>
<li<?= $class ? " class=\"$class\"" : '' ?>><?= e($requirement['text']) ?><i><?= e($verdict) ?></i></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
<?php foreach ([
    'missing' => ["Mots-clés absents", "À ajouter dans Compétences ou dans le CV, seulement si tu les maîtrises. Le score suit aussitôt."],
    'unproven' => ["Mots-clés sans expérience", "Dans le CV ou tes compétences, mais dans aucune expérience."],
] as $key => [$title, $hint]): if ($match['keywords'][$key]): ?>
<h2><?= e($title) ?></h2>
<p><?= e(implode(', ', $match['keywords'][$key])) ?></p><p class="aide"><?= e($hint) ?></p>
<?php endif; endforeach; ?>
<?php if ($posting->notes): ?><h2>Notes</h2><p class="texte"><?= e($posting->notes) ?></p><?php endif; ?>
<?php if ($posting->description): ?><details><summary>Texte de l'annonce</summary><p class="texte"><?= e($posting->description) ?></p></details><?php endif; ?>
    <?php
    detail_close();
else:
    detail_empty('views_job_board', 'Ajoute une candidature, ou capture une annonce depuis ton navigateur.');
endif;
