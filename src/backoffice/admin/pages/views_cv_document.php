<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$posting = get_cv_posting();
$is_targeted = isset($_GET['id']);
$saved = $is_targeted && !$posting ? null : get_cv_document($posting->id_posting ?? null);
if ($is_targeted && !$saved) {
    detail_open('CV ciblé', "Ce CV n'existe pas, ou plus.");
    echo '<div class="act"><a class="s" href="', e(url_to('views_job_board', $posting ? ['id' => $posting->id_posting] : [])), '">Revenir aux candidatures</a></div>';
    detail_close();
    return;
}
// CV de base : un onglet par langue. $draft : langue tout juste ajoutée, pas
// encore enregistrée.
$langs = $posting ? [] : base_cv_langs();
$tab = $posting ? null : get_cv_tab($langs);
$draft = $tab !== null ? $_SESSION['cv_draft'][$tab] ?? null : null;
if (!$posting && $tab !== null) {
    $saved = $draft ? null : get_cv_document(null, $tab);
}
$cv = $draft['cv'] ?? $saved ?? get_base_cv();
$lang_name = fn($lang) => CV_LANGS[$lang] ?? $lang;
$pdf = 'cv_pdf.php' . ($posting ? '?id=' . (int) $posting->id_posting : ($tab !== null ? '?lang=' . urlencode($tab) : ''));

detail_open($posting ? "CV ciblé : $posting->title, $posting->company" : 'CV de base', $posting
    ? "Ce CV ne sert qu'à cette candidature, en " . mb_strtolower($lang_name($cv['lang'])) . ". Le CV de base ne change pas."
    : ($saved || $draft ? "Le point de départ de chaque CV ciblé, dans la langue de l'offre. Les CV déjà préparés ne changent pas."
        : "Construit avec le contenu du site. Relis-le et enregistre-le : il sera le point de départ de chaque CV ciblé."));

if ($langs):
    $tabs = array_unique([...$langs, ...array_keys($_SESSION['cv_draft'] ?? [])]);
    $addable = array_diff_key(CV_LANGS, array_flip($tabs));
    ?>
<nav class="onglets" aria-label="Langues du CV de base">
<?php foreach ($tabs as $lang): ?>
<a href="<?= e(url_to('views_cv_document', ['lang' => $lang])) ?>"<?= $lang === $tab ? ' aria-current="true"' : '' ?>><?= e($lang_name($lang)) ?><?= in_array($lang, $langs, true) ? '' : ' (à enregistrer)' ?></a>
<?php endforeach; ?>
<?php if ($addable): ?>
<details class="ajout-langue"<?= isset($_POST['add_cv_lang']) ? ' open' : '' ?>><summary>+ Ajouter une langue</summary>
<form method="post"><input type="hidden" name="add_cv_lang" value="1"><input type="hidden" name="from" value="<?= e(in_array($tab, $langs, true) ? $tab : $langs[0]) ?>">
<label for="new_lang">Langue</label><select id="new_lang" name="new_lang"><?php foreach ($addable as $code => $name): ?><option value="<?= e($code) ?>"><?= e($name) ?></option><?php endforeach; ?></select>
<button class="p">Ajouter</button>
<p class="aide">La nouvelle langue part d'une copie de la version en <?= e(mb_strtolower($lang_name(in_array($tab, $langs, true) ? $tab : $langs[0]))) ?>, à traduire toi-même.</p>
</form></details>
<?php endif; ?>
</nav>
<?php if ($draft): ?>
<p class="avis-trad" role="status">Copie de la version en <?= e(mb_strtolower($lang_name($draft['from']))) ?>, à traduire. Rien n'est enregistré : la langue s'ajoute au CV de base avec « Enregistrer ».</p>
<?php endif;
endif;
?>
<div class="act apres">
<?php if ($posting): ?><a class="s" href="<?= e(url_to('views_job_board', ['id' => $posting->id_posting])) ?>">Revenir à l'offre</a><?php endif; ?>
<?php if (!$draft): ?>
<a class="s" href="<?= e($pdf) ?>" target="_blank" data-pdf>Prévisualiser le CV</a>
<a class="s" href="<?= e($pdf . (str_contains($pdf, '?') ? '&' : '?') . 'dl=1') ?>" target="_blank" rel="noopener">Télécharger le PDF</a>
<?php endif; ?>
<?php if ($posting): ?><button class="d pousse" form="refaire">Supprimer ce CV</button>
<?php elseif ($draft || count($langs) > 1): ?><button class="d pousse" form="sans-langue"><?= $draft ? 'Abandonner cette traduction' : 'Retirer cette langue' ?></button><?php endif; ?>
</div>
<?php if (!$posting && ($draft || count($langs) > 1)): ?>
<form method="post" id="sans-langue" data-confirm="<?= e(($draft ? 'Abandonner la traduction en ' : 'Retirer la version en ') . mb_strtolower($lang_name($tab)) . ' ?') ?>" data-detail="<?= $draft ? 'Rien n\'a encore été enregistré.' : 'Les CV ciblés déjà préparés dans cette langue restent.' ?>" data-ok="<?= $draft ? 'Abandonner' : 'Retirer' ?>"><input type="hidden" name="delete_cv_lang" value="1"><input type="hidden" name="lang" value="<?= e($tab) ?>"></form>
<?php endif; ?>
<?php if ($posting): ?>
<form method="post" id="refaire" data-confirm="Supprimer ce CV ciblé ?" data-detail="Tes retouches seront perdues. La candidature reste, et tu pourras préparer un nouveau CV."><input type="hidden" name="reset_cv_document" value="1"></form>
<?php endif;

form_open('save_cv_document', ['lang' => $cv['lang']]);
field('Nom', 'name', $cv['name'], ['required' => true, 'max' => 100]);
if ($posting) {
    select_field("Mots-clés de l'annonce", 'bold', $cv['bold'], CV_BOLD);
}
field('Titre', 'headline', $cv['headline'], ['max' => 200, 'wide' => true]);
field('Coordonnées', 'contact', $cv['contact'], ['max' => 500, 'wide' => true, 'help' => 'Sépare avec « | ». E-mails et adresses web deviennent des liens.']);
field('Résumé', 'summary', $cv['summary'], ['type' => 'textarea', 'rows' => 6, 'help' => 'Une ligne par paragraphe. **texte** pour le gras, partout dans le CV.']);
field('Compétences', 'skills', $cv['skills'], ['type' => 'textarea', 'rows' => 12, 'help' => 'Une catégorie par ligne, par exemple « Cloud: GCP, AWS ».']);

$jobs = is_resubmitted() ? cv_from_post()['experience'] : $cv['experience'];
$job_html = function ($n, array $job) {
    $input = fn($key, $label) => '<input name="experience[' . $n . '][' . $key . ']" value="' . e($job[$key]) . '" placeholder="' . $label . '" aria-label="' . $label . '">';
    return '<div class="rg" data-g="' . $n . '"><div class="poste">' . $input('role', 'Poste') . $input('company', 'Entreprise') . $input('dates', 'Période')
        . '<button type="button" class="x" data-ote=".rg" aria-label="Retirer cette expérience">×</button></div>'
        . '<textarea name="experience[' . $n . '][bullets]" rows="' . max(3, min(16, 2 * count(cv_lines($job['bullets'])))) . '" aria-label="Réalisations">' . e($job['bullets']) . '</textarea>'
        . '<label class="c"><input type="checkbox" name="experience[' . $n . '][shown]" value="1"' . ($job['shown'] ? ' checked' : '') . '>Afficher dans le PDF</label></div>';
};
?>
<fieldset class="t"><legend>Expériences</legend>
<?php foreach ($jobs as $n => $job) { echo $job_html($n, $job); } ?>
<template id="m-groupe"><?= $job_html('__g__', CV_JOB_FIELDS) ?></template>
<button type="button" class="x" data-rgt>Ajouter une expérience</button>
<p class="aide">Une réalisation par ligne. Commence la ligne par « - » pour une sous-puce.</p>
</fieldset>
<?php
field('Formation et certifications', 'education', $cv['education'], ['type' => 'textarea', 'rows' => 7]);
field('Projets', 'projects', $cv['projects'], ['type' => 'textarea', 'rows' => 7]);
field('Langues', 'languages', $cv['languages'], ['type' => 'textarea', 'rows' => 2]);
// Titres des sections : écrits ici pour une langue que le PDF ne connaît pas.
if (!isset(CV_HEADINGS[$cv['lang']])):
    $headings = cv_headings($cv); ?>
<fieldset class="t"><legend>Titres des sections</legend>
<?php foreach (CV_HEADINGS['en'] as $key => $english): ?>
<div><label for="h-<?= e($key) ?>"><?= e(CV_HEADINGS['fr'][$key]) ?></label><input id="h-<?= e($key) ?>" name="headings[<?= e($key) ?>]" value="<?= e($headings[$key]) ?>" maxlength="80"></div>
<?php endforeach; ?>
</fieldset>
<?php endif;
form_close('Enregistrer');
detail_close();
