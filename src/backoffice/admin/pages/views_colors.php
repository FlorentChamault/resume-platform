<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$colors = get_settings(COLOR_DEFAULTS);
// clé en base => [clé attendue par le site dans l'aperçu (inc/site-head-meta.php), libellé, usage]
$fields = [
    'color_accent' => ['accent', 'Accent', 'Liens, étiquettes, postes'],
    'color_accent_hover' => ['accentHover', 'Accent au survol', 'Liens et boutons survolés'],
    'color_dark' => ['dark', 'Texte foncé', 'Titres et boutons'],
    'color_muted' => ['muted', 'Texte secondaire', 'Dates et sous-titres'],
    'color_light' => ['light', 'Texte clair', 'Sur les fonds foncés'],
    'color_bg' => ['bg', 'Fond sombre', 'Accueil et compétences'],
    'color_bg_light' => ['bgLight', 'Fond clair', 'Parcours'],
    'color_border' => ['border', 'Bordures', 'Séparateurs'],
];
detail_open('Couleurs du site', "L'aperçu change tout de suite. Le site public ne change qu'après l'enregistrement.");
?>
<div class="deux">
<?php form_open('save_colors', [], ['id' => 'couleurs']); ?>
<?php foreach ($fields as $key => [$js_key, $label, $usage]): ?>
<div class="coul t"><input type="color" id="<?= $key ?>" name="<?= $key ?>" value="<?= e(old($key, $colors[$key])) ?>" data-cle="<?= $js_key ?>"><label for="<?= $key ?>"><?= e($label) ?><small><?= e($usage) ?></small></label></div>
<?php endforeach; ?>
<div class="t act"><button class="p">Enregistrer</button><button type="reset" class="s">Annuler l'aperçu</button></div>
</form>
<iframe id="apercu" src="<?= e(cv_url('/', ['admin_preview' => 1])) ?>" title="Aperçu du site avec ces couleurs" data-origine="<?= e(CV_BASE_URL) ?>"></iframe>
</div>
<?php detail_close();
