<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }
require_once __DIR__ . '/cv_terms.func.php';

// ============================================================
// CV au format PDF : un CV de base, et une copie par candidature.
// Rien ici n'est publié sur le site : le PDF est rendu à la demande par
// cv_pdf.php, derrière la connexion.
// ============================================================

// Dompdf est installé par le site public (composer). Il est seulement lu.
const DOMPDF_AUTOLOAD = '/var/www/site/vendor/autoload.php';

// Contenu d'un CV. Dans les textes, une ligne = une puce, une ligne qui
// commence par « - » = une sous-puce, **texte** = gras. 'bold' : une des clés de
// CV_BOLD, pour les mots-clés de l'annonce d'un CV ciblé. 'headings' : titres
// des sections, pour une langue que CV_HEADINGS ne connaît pas.
const CV_FIELDS = ['lang' => 'en', 'bold' => '', 'name' => '', 'headline' => '', 'contact' => '', 'summary' => '', 'skills' => '',
    'experience' => [], 'education' => '', 'projects' => '', 'languages' => '', 'headings' => []];
const CV_JOB_FIELDS = ['role' => '', 'company' => '', 'dates' => '', 'bullets' => '', 'shown' => true];

// Langues possibles d'un CV. Seulement des écritures latines : la police du
// PDF n'a ni grec, ni cyrillique, ni idéogrammes.
const CV_LANGS = ['en' => 'Anglais', 'fr' => 'Français', 'es' => 'Espagnol', 'de' => 'Allemand',
    'it' => 'Italien', 'pt' => 'Portugais', 'nl' => 'Néerlandais', 'pl' => 'Polonais', 'ro' => 'Roumain',
    'cs' => 'Tchèque', 'sk' => 'Slovaque', 'hu' => 'Hongrois', 'sv' => 'Suédois', 'da' => 'Danois',
    'nb' => 'Norvégien', 'fi' => 'Finnois', 'tr' => 'Turc', 'id' => 'Indonésien'];
const CV_BOLD = ['' => 'En gras dans le PDF', 'non' => 'Sans gras'];
const CV_HEADINGS = [
    'en' => ['summary' => 'Professional Summary', 'skills' => 'Technical Skills', 'experience' => 'Professional Experience',
        'education' => 'Education & Certification', 'projects' => 'Projects', 'languages' => 'Languages'],
    'fr' => ['summary' => 'Profil', 'skills' => 'Compétences techniques', 'experience' => 'Expérience professionnelle',
        'education' => 'Formation et certifications', 'projects' => 'Projets', 'languages' => 'Langues'],
];

// ============================================================
// Lecture et enregistrement
// ============================================================

// Le CV de base a une ligne par langue, chacune un CV complet, dans l'ordre où
// les langues ont été ajoutées. Un CV ciblé : une ligne, dans une seule langue.
function cv_row_where($id_posting, $lang)
{
    if ($id_posting !== null) {
        return ['id_posting = :id', ['id' => $id_posting]];
    }
    return $lang === null ? ['id_posting IS NULL', []] : ["id_posting IS NULL AND JSON_VALUE(content, '$.lang') = :lang", ['lang' => $lang]];
}

// $id_posting null : CV de base, dans la langue $lang, sinon dans la première.
// Renvoie null si rien n'est enregistré.
function get_cv_document($id_posting = null, $lang = null)
{
    [$where, $params] = cv_row_where($id_posting, $lang);
    $row = fetch_objects("SELECT content, updated_at FROM cv_documents WHERE $where ORDER BY id_document LIMIT 1", $params)[0] ?? null;
    if (!$row) {
        return null;
    }
    $cv = array_intersect_key((array) json_decode($row->content, true), CV_FIELDS) + CV_FIELDS;
    $cv['experience'] = array_map(fn($job) => (array) $job + CV_JOB_FIELDS, $cv['experience']);
    $cv['headings'] = array_filter(array_intersect_key((array) $cv['headings'], CV_HEADINGS['en']), 'is_string');
    return $cv + ['updated_at' => $row->updated_at];
}

// Le CV de base est enregistré dans sa langue, à côté des autres.
function save_cv_document($id_posting, array $cv)
{
    $content = json_encode(array_intersect_key($cv, CV_FIELDS), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    [$where, $params] = cv_row_where($id_posting, $id_posting === null ? $cv['lang'] : null);
    $id = fetch_objects("SELECT id_document FROM cv_documents WHERE $where ORDER BY id_document LIMIT 1", $params)[0]->id_document ?? null;
    save_row('cv_documents', 'id_document', $id, ['id_posting' => $id_posting, 'content' => $content]);
}

// $lang : pour le CV de base, la langue à retirer.
function delete_cv_document($id_posting, $lang = null)
{
    global $db;
    [$where, $params] = cv_row_where($id_posting, $lang);
    if ($id_posting !== null || $lang !== null) {
        $db->prepare("DELETE FROM cv_documents WHERE $where")->execute($params);
    }
}

// Langues du CV de base enregistré, dans l'ordre où elles ont été ajoutées.
function base_cv_langs()
{
    return array_column(fetch_objects("SELECT JSON_VALUE(content, '$.lang') AS lang FROM cv_documents WHERE id_posting IS NULL ORDER BY id_document"), 'lang');
}

// Titres des sections dans la langue du CV.
function cv_headings(array $cv)
{
    return array_filter($cv['headings'] ?? []) + (CV_HEADINGS[$cv['lang']] ?? CV_HEADINGS['en']);
}

// Compétences du CV sans $skill_name, une compétence que l'écran Compétences
// vient de perdre : l'élément qui la nomme part, ou seulement le détail entre
// parenthèses (« GitOps (Argo CD) » => « GitOps »), et une ligne vide aussi.
// Un thème large (« Monitoring ») n'est pas retiré : il couvre d'autres outils.
function skills_without($skills, $skill_name)
{
    $term = canonical_term(preg_replace('/\s*\(.*$/u', '', $skill_name));
    if ($term === '' || isset(CV_TOPICS[$term])) {
        return $skills;
    }
    $named = fn($text) => cites(str_replace('**', '', $text), $term);
    if (!$named($skills)) {
        return $skills;
    }
    $lines = [];
    foreach (cv_lines($skills) as $line) {
        [$label, $rest] = preg_match('/^([^:()]+:\s*)(.*)$/u', $line, $m) ? [$m[1], $m[2]] : ['', $line];
        // [élément, séparateur, élément, …], hors parenthèses.
        $parts = preg_split('/(\s*[,;]\s*)(?![^()]*\))/u', $rest, -1, PREG_SPLIT_DELIM_CAPTURE);
        $kept = [];
        for ($i = 0; $i < count($parts); $i += 2) {
            $item = $parts[$i];
            if (preg_match('/^(.*?)\s*\((.*)\)(.*)$/u', $item, $m)) {
                if ($named($m[1])) {
                    continue;
                }
                $details = array_filter(array_map('trim', explode(',', $m[2])), fn($detail) => !$named($detail));
                if (count($details) < count(explode(',', $m[2]))) {
                    $item = $m[1] . ($details ? ' (' . implode(', ', $details) . ')' : '') . $m[3];
                }
            } elseif ($named($item)) {
                continue;
            }
            $kept[] = ($kept ? $parts[$i - 1] : '') . $item;
        }
        if ($kept) {
            $lines[] = $label . implode('', $kept);
        }
    }
    return implode("\n", $lines);
}

// CV de base dans la langue $lang, sinon dans sa première langue. Tant
// qu'aucun n'est enregistré, il est construit avec le contenu du site.
function get_base_cv($lang = null)
{
    return ($lang === null ? null : get_cv_document(null, $lang)) ?? get_cv_document() ?? cv_from_site();
}

function cv_from_site()
{
    require_once __DIR__ . '/views_experience.func.php';
    $plain = fn($html) => trim(preg_replace('/[^\S\n]*\n\s*/u', "\n", html_entity_decode(strip_tags(preg_replace('#<br\s*/?>#i', "\n", (string) $html)), ENT_QUOTES)));
    $month = fn($date) => ucfirst(preg_replace('/^\S+ /u', '', fr_date($date)));
    $profile = get_profile();
    $cv = CV_FIELDS;
    $cv['lang'] = 'fr';
    $cv['name'] = $profile->full_name ?? '';
    $cv['headline'] = implode(' | ', array_filter([$profile->title ?? '', $profile->title2 ?? '', $profile->title3 ?? '']));
    $cv['contact'] = implode(' | ', array_filter([$profile->phone ?? '', $profile->email ?? '', $profile->social_network1 ?? '']));
    $cv['summary'] = $plain($profile->introduction ?? '');
    $groups = [];
    foreach (get_skills_by_group() as $skill) {
        $groups[$skill->name_group][] = trim($skill->skill_name);
    }
    $cv['skills'] = implode("\n", array_map(fn($name, $skills) => "$name: " . implode(', ', $skills), array_keys($groups), $groups));
    foreach (get_experiences() as $x) {
        $tasks = array_merge([], ...array_column(parse_achievement_groups($x->description), 'tasks'));
        $cv['experience'][] = [
            'role' => $x->job_title, 'company' => $x->company_name, 'shown' => true,
            'dates' => $month($x->start_date) . ' – ' . ($x->end_date ? $month($x->end_date) : "aujourd'hui"),
            'bullets' => implode("\n", array_map($plain, $tasks)),
        ];
    }
    $cv['education'] = implode("\n", array_map(fn($x) => "$x->class_title, $x->school_name ({$x->start_date_class}–{$x->end_date_class})", get_educations()));
    $cv['projects'] = implode("\n", array_map(fn($x) => $x->title . ($x->excerpt ? ": $x->excerpt" : ''), get_projects()));
    return $cv;
}

// CV envoyé par le formulaire.
function cv_from_post()
{
    $cv = CV_FIELDS;
    foreach ($cv as $key => $default) {
        if (is_string($default)) {
            $cv[$key] = str_replace("\r", '', post($key));
        }
    }
    $cv['lang'] = isset(CV_LANGS[$cv['lang']]) ? $cv['lang'] : 'en';
    $cv['bold'] = isset(CV_BOLD[$cv['bold']]) ? $cv['bold'] : '';
    $headings = (array) ($_POST['headings'] ?? []);
    $cv['headings'] = [];
    foreach (isset(CV_HEADINGS[$cv['lang']]) ? [] : array_keys(CV_HEADINGS['en']) as $key) {
        $cv['headings'][$key] = is_string($headings[$key] ?? null) ? trim($headings[$key]) : '';
    }
    $cv['headings'] = array_filter($cv['headings']);
    foreach ((array) ($_POST['experience'] ?? []) as $sent) {
        $text = fn($key) => is_array($sent) && is_string($sent[$key] ?? null) ? trim(str_replace("\r", '', $sent[$key])) : '';
        $job = ['role' => $text('role'), 'company' => $text('company'), 'dates' => $text('dates'), 'bullets' => $text('bullets')];
        if (implode('', $job) !== '') {
            $cv['experience'][] = $job + ['shown' => $text('shown') === '1'];
        }
    }
    return $cv;
}

// ============================================================
// Textes
// ============================================================

function cv_lines($text)
{
    return array_values(array_filter(array_map('trim', explode("\n", (string) $text)), fn($line) => $line !== ''));
}

// Puces, chacune avec ses sous-puces : [['text', 'subs' => []], ...].
function cv_bullets($text)
{
    $bullets = [];
    foreach (cv_lines($text) as $line) {
        if ($bullets && preg_match('/^[-–]\s+(.+)$/u', $line, $m)) {
            $bullets[count($bullets) - 1]['subs'][] = $m[1];
        } else {
            $bullets[] = ['text' => preg_replace('/^[-–•]\s+/u', '', $line), 'subs' => []];
        }
    }
    return $bullets;
}

// Ce qui s'affiche d'une expérience, en texte simple.
function cv_experience_text(array $cv)
{
    $shown = array_filter($cv['experience'], fn($job) => $job['shown']);
    return str_replace('**', '', implode("\n", array_map(fn($job) => "$job[role]\n$job[company]\n$job[bullets]", $shown)));
}

// Sans le titre : celui d'un CV ciblé reprend l'annonce, il ne prouve rien.
function cv_text(array $cv)
{
    $rest = array_map(fn($key) => $cv[$key], ['summary', 'skills', 'education', 'projects', 'languages']);
    return str_replace('**', '', implode("\n", $rest)) . "\n" . cv_experience_text($cv);
}

// ============================================================
// PDF
// ============================================================

function cv_inline($text)
{
    $html = preg_replace('/\*\*(.+?)\*\*/u', '<b>$1</b>', e($text));
    // Dompdf peut couper la ligne à une balise : la ponctuation collée au gras
    // passe dedans, sinon une parenthèse se retrouve seule en début de ligne.
    return preg_replace(['#</b>([)\].,;:!?]+)#', '#([(\[]+)<b>#'], ['$1</b>', '<b>$1'], $html);
}

// « Cloud: GCP, AWS » : ce qui précède les deux-points est en gras.
function cv_labelled($line)
{
    return preg_match('/^([^:*]{2,80}:)(\s.*)$/u', $line, $m) ? '<b>' . e($m[1]) . '</b>' . cv_inline($m[2]) : cv_inline($line);
}

// Petites capitales. Dompdf ne connaît pas font-variant : les minuscules
// passent en capitales, plus petites.
function cv_small_caps($text)
{
    return preg_replace_callback('/\p{Ll}+|[^\p{Ll}]+/u', fn($m) => preg_match('/^\p{Ll}/u', $m[0])
        ? '<span class="pc">' . e(mb_strtoupper($m[0])) . '</span>' : e($m[0]), (string) $text);
}

function cv_contact($text)
{
    return implode(' | ', array_map(function ($part) {
        $part = trim($part);
        if (filter_var($part, FILTER_VALIDATE_EMAIL)) {
            return '<a href="mailto:' . e($part) . '">' . e($part) . '</a>';
        }
        if (preg_match('#^(https?://)?([\w-]+\.)+[a-z]{2,}(/\S*)?$#i', $part, $m)) {
            return '<a class="u" href="' . e(($m[1] ?? '') !== '' ? $part : 'https://' . $part) . '">' . e(rtrim(preg_replace('#^https?://#i', '', $part), '/')) . '</a>';
        }
        return e($part);
    }, explode('|', (string) $text)));
}

// $scale : taille du texte et des espaces, 1 = celle du modèle.
function cv_html(array $cv, $scale = 1)
{
    $headings = cv_headings($cv);
    $heading = fn($key) => '<h2>' . cv_small_caps($headings[$key]) . '</h2>';
    $list = fn(array $lines, $format) => '<ul>' . implode('', array_map(fn($line) => '<li><i>•</i>' . $format($line) . '</li>', $lines)) . '</ul>';
    $fonts = '';
    foreach (['regular' => 'normal; font-weight: normal', 'bold' => 'normal; font-weight: bold', 'italic' => 'italic; font-weight: normal'] as $file => $style) {
        $fonts .= '@font-face { font-family: "CV Pagella"; font-style: ' . $style . '; src: url("file://' . CV_FONTS_DIR . "/cv-pagella-$file.ttf\") format(\"truetype\"); }\n";
    }
    ob_start();
    ?>
<!DOCTYPE html>
<html lang="<?= e($cv['lang']) ?>">
<head>
<meta charset="utf-8">
<title><?= e($cv['name']) ?></title>
<meta name="author" content="<?= e($cv['name']) ?>">
<style>
<?= $fonts ?>
@page { size: letter; margin: 37pt 49pt 34pt 49pt; }
body { font-family: "CV Pagella", "DejaVu Serif", serif; font-size: 10pt; line-height: 13pt; color: #000; margin: 0; }
h1, h2, p, ul { margin: 0; padding: 0; }
h1 { font-size: 21pt; line-height: 26pt; text-align: center; }
h1 .pc { font-size: 17pt; }
.titre { font-size: 12pt; line-height: 16pt; font-weight: bold; text-align: center; }
.titre .pc { font-size: 9.6pt; }
.contact { font-size: 9.1pt; line-height: 13pt; font-style: italic; text-align: center; }
a { color: #000; text-decoration: none; }
a.u { text-decoration: underline; }
h2 { background: #0b2d5b; color: #fff; font-size: 10pt; line-height: 13pt; height: 13pt; padding-left: 26pt; margin: 10pt 0 4pt; page-break-after: avoid; }
h2 .pc { font-size: 8pt; }
.contact + h2 { margin-top: 8pt; }
.resume { margin-bottom: 4pt; }
ul { list-style: none; }
li { margin: 0 0 1.5pt 36pt; text-indent: -14pt; page-break-inside: avoid; }
li li { margin-left: 37pt; text-indent: -18pt; }
li li:first-child { margin-top: 1.5pt; }
li i { display: inline-block; width: 14pt; text-indent: 0; font-style: normal; font-size: 8pt; line-height: 8pt; }
li li i { width: 18pt; }
.poste { margin: 5pt 0 1.5pt; page-break-after: avoid; }
h2 + .poste { margin-top: 0; }
</style>
</head>
<body>
<h1><?= cv_small_caps($cv['name']) ?></h1>
<?php if ($cv['headline'] !== ''): ?><p class="titre"><?= cv_small_caps($cv['headline']) ?></p><?php endif; ?>
<?php if ($cv['contact'] !== ''): ?><p class="contact"><?= cv_contact($cv['contact']) ?></p><?php endif; ?>
<?php
    if ($lines = cv_lines($cv['summary'])) {
        echo $heading('summary'), implode('', array_map(fn($line) => '<p class="resume">' . cv_inline($line) . '</p>', $lines));
    }
    if ($lines = cv_lines($cv['skills'])) {
        echo $heading('skills'), $list($lines, 'cv_labelled');
    }
    if ($jobs = array_filter($cv['experience'], fn($job) => $job['shown'])) {
        echo $heading('experience');
        foreach ($jobs as $job) {
            $parts = array_filter(['<b>' . e($job['role']) . '</b>', e($job['company']), $job['dates'] !== '' ? '<i>' . e($job['dates']) . '</i>' : ''], fn($part) => !in_array($part, ['', '<b></b>'], true));
            echo '<p class="poste">', implode(' | ', $parts), '</p>';
            if ($bullets = cv_bullets($job['bullets'])) {
                echo $list($bullets, fn($bullet) => cv_inline($bullet['text']) . ($bullet['subs'] ? $list($bullet['subs'], 'cv_inline') : ''));
            }
        }
    }
    foreach (['education' => 'cv_inline', 'projects' => 'cv_labelled'] as $key => $format) {
        if ($lines = cv_lines($cv[$key])) {
            echo $heading($key), $list($lines, $format);
        }
    }
    if ($lines = cv_lines($cv['languages'])) {
        echo $heading('languages'), implode('', array_map(fn($line) => '<p>' . cv_inline($line) . '</p>', $lines));
    }
    ?>
</body>
</html>
    <?php
    $html = trim(ob_get_clean());
    // Seule la feuille de style est réduite, marges de page comprises.
    return $scale === 1 ? $html : preg_replace_callback('#<style>.*?</style>#s',
        fn($style) => preg_replace_callback('/([\d.]+)pt/', fn($m) => round($m[1] * $scale, 2) . 'pt', $style[0]), $html);
}

const CV_FONTS_DIR = __DIR__ . '/../assets/fonts/cv';

// Au-delà de CV_MAX_PAGES, le texte est resserré, jusqu'à 92 %. S'il déborde
// encore, la taille normale est gardée : le CV est simplement plus long.
const CV_MAX_PAGES = 2;
const CV_SCALES = [1, 0.98, 0.96, 0.94, 0.92];

function cv_page_count($html)
{
    return cv_render($html)->getCanvas()->get_page_count();
}

function cv_pdf(array $cv)
{
    $full = null;
    foreach (CV_SCALES as $scale) {
        $pdf = cv_render(cv_html($cv, $scale));
        if ($pdf->getCanvas()->get_page_count() <= CV_MAX_PAGES) {
            return $pdf;
        }
        $full ??= $pdf;
    }
    return $full;
}

function cv_render($html)
{
    require_once DOMPDF_AUTOLOAD;
    // Dompdf range ici les mesures de la police, calculées au premier rendu.
    $cache = sys_get_temp_dir() . '/cv-pdf-polices';
    if (!is_dir($cache)) {
        @mkdir($cache, 0700, true);
    }
    $fonts = realpath(CV_FONTS_DIR);
    $dompdf = new \Dompdf\Dompdf([
        'isRemoteEnabled' => false, 'isPhpEnabled' => false, 'chroot' => $fonts, 'fontDir' => $cache, 'fontCache' => $cache,
        'isFontSubsettingEnabled' => true, 'defaultPaperSize' => 'letter', 'fontHeightRatio' => 1,
    ]);
    $dompdf->loadHtml(str_replace(CV_FONTS_DIR, $fonts, $html));
    $dompdf->render();
    return $dompdf;
}

// Nom du fichier : « CV-Prenom-Nom-Entreprise.pdf ».
function cv_filename(array $cv, $company = '')
{
    $ascii = fn($text) => trim(preg_replace('/[^A-Za-z0-9]+/', '-', transliterator_transliterate('Any-Latin; Latin-ASCII', (string) $text)), '-');
    return implode('-', array_filter(['CV', $ascii($cv['name']), $ascii($company)])) . '.pdf';
}
