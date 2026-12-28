<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }
require_once __DIR__ . '/cv_document.func.php';

// Candidature dont on modifie le CV, d'après ?id=. null : CV de base.
function get_cv_posting()
{
    if (!isset($_GET['id'])) {
        return null;
    }
    return fetch_objects("SELECT id_posting, title, company FROM job_postings WHERE id_posting = :id", ['id' => (int) $_GET['id']])[0] ?? null;
}

// Langue du CV de base ouverte, d'après ?lang=. Une langue tout juste
// traduite, pas encore enregistrée, s'ouvre aussi.
function get_cv_tab(array $langs)
{
    $lang = (string) ($_GET['lang'] ?? '');
    return in_array($lang, $langs, true) || isset($_SESSION['cv_draft'][$lang]) ? $lang : ($langs[0] ?? null);
}

if (isset($_POST['save_cv_document']) || isset($_POST['reset_cv_document'])) {
    $posting = get_cv_posting();
    $id = $posting ? (int) $posting->id_posting : null;
    if (isset($_GET['id']) && !$posting) {
        form_failed("Cette candidature a été supprimée entre-temps : rien n'a été enregistré.");
    } elseif (isset($_POST['reset_cv_document'])) {
        if ($id) {
            delete_cv_document($id);
            flash('success', 'CV ciblé supprimé.');
            redirect_to('views_job_board', ['id' => $id]);
        }
    } elseif (post('name') === '') {
        form_failed('Le nom est obligatoire.');
    } else {
        $cv = cv_from_post();
        save_cv_document($id, $cv);
        if (!$id) {
            unset($_SESSION['cv_draft'][$cv['lang']]);
        }
        flash('success', $id ? 'CV ciblé enregistré.' : 'CV de base enregistré, en ' . mb_strtolower(CV_LANGS[$cv['lang']]) . '.');
        redirect_to('views_cv_document', $id ? ['id' => $id] : ['lang' => $cv['lang']]);
    }
}

// Nouvelle langue du CV de base : une copie de la langue ouverte, à traduire
// à la main. Rien n'est enregistré avant « Enregistrer ».
if (isset($_POST['add_cv_lang'])) {
    $langs = base_cv_langs();
    $to = post('new_lang');
    $source = in_array(post('from'), $langs, true) ? get_cv_document(null, post('from')) : null;
    if (!$source) {
        form_failed("Enregistre d'abord le CV de base : la nouvelle langue part de lui.");
    } elseif (!isset(CV_LANGS[$to]) || in_array($to, $langs, true)) {
        form_failed('Choisis une langue que le CV n\'a pas encore.');
    } else {
        $_SESSION['cv_draft'][$to] = ['cv' => array_intersect_key(['lang' => $to, 'headings' => []] + $source, CV_FIELDS), 'from' => $source['lang']];
        redirect_to('views_cv_document', ['lang' => $to]);
    }
}

if (isset($_POST['delete_cv_lang'])) {
    $lang = post('lang');
    $langs = base_cv_langs();
    if (isset($_SESSION['cv_draft'][$lang])) {
        unset($_SESSION['cv_draft'][$lang]);
        flash('success', 'Traduction abandonnée.');
    } elseif (in_array($lang, $langs, true) && count($langs) > 1) {
        delete_cv_document(null, $lang);
        flash('success', 'Langue retirée du CV de base : ' . mb_strtolower(CV_LANGS[$lang] ?? $lang) . '.');
    }
    redirect_to('views_cv_document');
}
