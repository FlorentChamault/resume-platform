<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// ============================================================
// Textes et liens
// ============================================================

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES);
}

function url_to($page, array $params = [])
{
    return 'index.php?' . http_build_query(['page' => $page] + $params);
}

// Lien vers le site public. admin_preview=1 : la visite n'est pas comptée.
function cv_url($path = '/', array $params = [])
{
    return CV_BASE_URL . $path . ($params ? '?' . http_build_query($params) : '');
}

// L'adresse d'une annonce vient d'une page extérieure : seuls http et https
// peuvent devenir un lien (pas de « javascript: »).
function is_web_url($url)
{
    return (bool) preg_match('#^https?://#i', (string) $url);
}

function fr_date($date, $with_time = false)
{
    $time = $date ? strtotime((string) $date) : false;
    if (!$time) {
        return '';
    }
    $months = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    $day = date('j', $time);
    return ($day === '1' ? '1er' : $day) . ' ' . $months[(int) date('n', $time) - 1] . ' ' . date('Y', $time)
        . ($with_time ? ' à ' . date('H:i', $time) : '');
}

function plural($count, $one, $many)
{
    return $count . ' ' . ($count > 1 ? $many : $one);
}

// ============================================================
// Enregistrement : champ reçu, succès, refus
// ============================================================

function post($name)
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function post_ids($name)
{
    return array_values(array_unique(array_filter(array_map('intval', (array) ($_POST[$name] ?? [])))));
}

// Fin d'un enregistrement réussi. index.php ouvre une transaction autour de
// chaque POST : rien n'est écrit tant qu'on n'est pas passé ici.
function redirect_to($page, array $params = [])
{
    global $db;
    if ($db->inTransaction()) {
        $db->commit();
    }
    header('Location: ' . url_to($page, $params));
    exit;
}

// Refus : la page se réaffiche avec le message ET les valeurs saisies
// (voir old()), au lieu de renvoyer un formulaire vide.
function form_failed($message)
{
    $GLOBALS['form_error'] = $message;
}

function form_error()
{
    return $GLOBALS['form_error'] ?? null;
}

// Vrai si le formulaire en cours d'affichage est celui qui vient d'être refusé.
function is_resubmitted()
{
    return form_error() !== null && isset($_POST[$GLOBALS['form_current'] ?? '']);
}

function old($name, $value)
{
    return is_resubmitted() && is_string($_POST[$name] ?? null) ? $_POST[$name] : (string) ($value ?? '');
}

function old_check($name, $value)
{
    return is_resubmitted() ? isset($_POST[$name]) : (bool) $value;
}

function old_list($name, array $values)
{
    return is_resubmitted() ? (array) ($_POST[$name] ?? []) : $values;
}

// Message d'erreur si un fichier a été choisi mais ne peut pas servir, sinon null.
function upload_problem($field, $label)
{
    $error = $_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        return "$label : fichier trop lourd.";
    }
    $info = $error === UPLOAD_ERR_OK ? @getimagesize($_FILES[$field]['tmp_name']) : false;
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
        return "$label : choisis une image JPEG, PNG, WebP ou GIF.";
    }
    return null;
}

function has_upload($field)
{
    return ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK;
}

// ============================================================
// Volet liste
// ============================================================

// $rows : ['id', 'title', 'sub', 'right', 'right2', 'class'] ou
// ['heading', 'edit'] pour un intertitre. $o : 'add' (URL), 'filters' (HTML),
// 'empty' (texte), 'params' (paramètres gardés dans les liens).
function list_pane($page, array $rows, $current_id, array $o = [])
{
    ?>
<section id="liste" aria-label="Liste">
<div class="tete">
  <div><h1><?= e(SCREENS[$page]['title']) ?></h1><?php if (!empty($o['add'])): ?><a class="p" href="<?= e($o['add']) ?>" data-add>Ajouter</a><?php endif; ?></div>
  <?php if (!empty($o['filters'])): ?><div class="filtres"><?= $o['filters'] ?></div><?php endif; ?>
</div>
<?php foreach ($rows as $row): ?>
<?php if (isset($row['heading'])): ?>
<div class="grp"><h2><?= e($row['heading']) ?></h2><a href="<?= e($row['edit']) ?>" aria-label="Modifier la catégorie <?= e($row['heading']) ?>">Modifier</a></div>
<?php if (!empty($row['empty'])): ?><p class="vide"><?= e($row['empty']) ?></p><?php endif; ?>
<?php else: ?>
<a class="l" href="<?= e(url_to($page, ['id' => $row['id']] + ($o['params'] ?? []))) ?>"<?= $row['id'] === $current_id ? ' aria-current="true"' : '' ?>><strong><?= e($row['title']) ?></strong><span class="<?= e($row['class'] ?? '') ?>"><?= e($row['right'] ?? '') ?></span><span><?= e($row['sub'] ?? '') ?></span><span><?= e($row['right2'] ?? '') ?></span></a>
<?php endif; ?>
<?php endforeach; ?>
<?php if (!$rows): ?><p class="vide"><?= e($o['empty'] ?? 'Rien ici pour le moment.') ?></p><?php endif; ?>
</section>
    <?php
}

// Élément affiché à droite : celui de l'URL, sinon le premier de la liste.
// null si l'URL désigne un élément qui n'existe plus.
function pick_item(array $items, $pk, $default_first = true)
{
    if (!isset($_GET['id'])) {
        return $default_first && $items ? reset($items) : null;
    }
    foreach ($items as $item) {
        if ((int) $item->$pk === (int) $_GET['id']) {
            return $item;
        }
    }
    return null;
}

// ============================================================
// Volet détail
// ============================================================

function detail_open($title, $intro = '', $list_page = null)
{
    ?>
<section id="detail" tabindex="-1" aria-label="Détail">
<?php if ($list_page): ?><a class="s retour" href="<?= e(url_to($list_page)) ?>">Retour à la liste</a><?php endif; ?>
<?php if (form_error() !== null): ?><p class="err" role="alert"><?= e(form_error()) ?></p><?php endif; ?>
<h1><?= e($title) ?></h1>
<?php if ($intro !== ''): ?><p class="sous"><?= e($intro) ?></p><?php endif; ?>
    <?php
}

function detail_close()
{
    echo "</section>\n";
}

// Volet détail sans élément : liste vide, ou élément supprimé entre-temps.
function detail_empty($page, $hint)
{
    detail_open(SCREENS[$page]['title'], isset($_GET['id']) ? "Cet élément n'existe plus." : $hint, $page);
    detail_close();
}

// ============================================================
// Formulaires
// ============================================================

// $submit : nom du champ caché lu par functions/<écran>.func.php.
function form_open($submit, array $hidden = [], array $o = [])
{
    $GLOBALS['form_current'] = $submit;
    echo '<form method="post" class="f"', !empty($o['files']) ? ' enctype="multipart/form-data"' : '', !empty($o['dirty']) ? ' data-dirty' : '', !empty($o['id']) ? ' id="' . e($o['id']) . '"' : '', '>';
    foreach ([$submit => '1'] + $hidden as $name => $value) {
        echo '<input type="hidden" name="', e($name), '" value="', e($value), '">';
    }
}

// $delete : ['type', 'id', 'question', 'detail'], voir delete.func.php.
function form_close($label, $cancel = null, ?array $delete = null)
{
    echo '<div class="bas act"><button class="p">', e($label), '</button>';
    if ($cancel) {
        echo '<a class="s" href="', e($cancel), '">Annuler</a>';
    }
    if ($delete) {
        echo '<button class="d pousse" form="suppr">Supprimer</button>';
    }
    echo '</div></form>';
    if ($delete) {
        delete_form($delete);
    }
}

function delete_form(array $delete)
{
    echo '<form method="post" id="suppr" data-confirm="', e($delete['question']), '" data-detail="', e($delete['detail'] ?? 'Cette action est définitive.'), '">',
        '<input type="hidden" name="delete_item" value="', e($delete['type']), '"><input type="hidden" name="delete_id" value="', e($delete['id']), '"></form>';
}

// $o : type, required, max, help, wide, rows, placeholder, attrs (HTML sûr).
function field($label, $name, $value, array $o = [])
{
    $type = $o['type'] ?? 'text';
    $attrs = 'id="' . e($name) . '" name="' . e($name) . '"'
        . (!empty($o['required']) ? ' required' : '')
        . (!empty($o['max']) ? ' maxlength="' . (int) $o['max'] . '"' : '')
        . (isset($o['placeholder']) ? ' placeholder="' . e($o['placeholder']) . '"' : '')
        . (isset($o['help']) ? ' aria-describedby="aide_' . e($name) . '"' : '')
        . (isset($o['attrs']) ? ' ' . $o['attrs'] : '');
    $value = in_array($type, ['password', 'file'], true) ? '' : old($name, $value);

    echo '<div', !empty($o['wide']) || $type === 'textarea' ? ' class="t"' : '', '><label for="', e($name), '">', e($label), '</label>';
    if ($type === 'textarea') {
        echo '<textarea ', $attrs, ' rows="', $o['rows'] ?? 3, '">', e($value), '</textarea>';
    } else {
        echo '<input type="', e($type), '" ', $attrs, $value !== '' ? ' value="' . e($value) . '"' : '', '>';
    }
    if (isset($o['help'])) {
        echo '<p class="aide" id="aide_', e($name), '">', e($o['help']), '</p>';
    }
    echo '</div>';
}

// $options : valeur => libellé.
function select_field($label, $name, $value, array $options)
{
    $value = old($name, $value);
    echo '<div><label for="', e($name), '">', e($label), '</label><select id="', e($name), '" name="', e($name), '">';
    foreach ($options as $key => $text) {
        echo '<option value="', e($key), '"', (string) $key === $value ? ' selected' : '', '>', e($text), '</option>';
    }
    echo '</select></div>';
}

function check_field($label, $name, $checked)
{
    echo '<div class="seul"><label class="c"><input type="checkbox" id="', e($name), '" name="', e($name), '" value="1"', old_check($name, $checked) ? ' checked' : '', '>', e($label), '</label></div>';
}

// Groupe de cases : $options = valeur => libellé, $checked = valeurs cochées.
function checks_field($legend, $name, array $options, array $checked, $help = '')
{
    $checked = array_map('strval', old_list($name, $checked));
    echo '<fieldset class="t"><legend>', e($legend), '</legend><div class="cs">';
    foreach ($options as $value => $text) {
        echo '<label class="c"><input type="checkbox" name="', e($name), '[]" value="', e($value), '"', in_array((string) $value, $checked, true) ? ' checked' : '', '>', e($text), '</label>';
    }
    echo '</div>', $help !== '' ? '<p class="aide">' . e($help) . '</p>' : '', '</fieldset>';
}

// Versions du CV auxquelles appartient un élément (table profile_items).
function cv_profiles_field($item_type, $item_id)
{
    $options = array_column(get_all_cv_profiles(), 'name', 'id_profile');
    if (!$options) {
        return;
    }
    checks_field('Versions du CV', 'profiles', $options, $item_id ? get_item_profile_ids($item_type, $item_id) : [],
        "Sans case cochée, l'élément apparaît seulement dans le CV complet.");
}

function icon_field($value)
{
    $value = old('icon', $value);
    echo '<div><label for="icon">Icône</label><div class="iconf"><i class="fa ', e($value ?: 'fa-question'), '" aria-hidden="true"></i>',
        '<input id="icon" name="icon" value="', e($value), '" placeholder="fa-camera" maxlength="50" required><button type="button" class="x" data-icone>Choisir</button></div></div>';
}

// ============================================================
// Chiffres et graphique (Visites, Connexions)
// ============================================================

function figures(array $figures)
{
    echo '<div class="chif">';
    foreach ($figures as $label => $value) {
        echo '<div><b>', e($value), '</b><span>', e($label), '</span></div>';
    }
    echo '</div>';
}

// Barres par jour, empilées s'il y a deux séries. $series : libellé => nombres.
function day_chart(array $days, array $series)
{
    $totals = [];
    foreach ($days as $i => $day) {
        $totals[$i] = array_sum(array_column($series, $i));
    }
    $max = max(1, ...$totals);
    $names = array_keys($series);
    echo '<div class="lec">';
    if (count($series) > 1) {
        foreach ($names as $n => $name) {
            echo '<span class="leg', $n ? ' e' : '', '">', e($name), '</span>';
        }
    }
    echo '<span id="lec">Survole un jour, ou parcours-les avec les flèches, pour lire sa valeur.</span></div><div class="graph" role="group" aria-label="Nombre par jour, 30 derniers jours">';
    $last = count($days) - 1;
    foreach ($days as $i => $day) {
        $parts = [];
        $bars = '';
        foreach ($names as $n => $name) {
            $count = $series[$name][$i];
            $parts[] = $count . ' ' . mb_strtolower($name);
            if ($count) {
                $bars = '<i' . ($n ? ' class="e"' : '') . ' style="height:' . round($count / $max * 96, 2) . '%"></i>' . $bars;
            }
        }
        echo '<button type="button" tabindex="', $i === $last ? 0 : -1, '" aria-label="', e(fr_date($day) . ' : ' . implode(', ', $parts)), '">', $bars, '</button>';
    }
    echo '</div><div class="axe"><span>', e(fr_date($days[0])), '</span><span>Maximum : ', $max, ' par jour</span><span>', e(fr_date($days[$last])), '</span></div>';
}
