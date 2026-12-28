<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$screen = $page === null ? ['title' => 'Page introuvable', 'single' => true] : SCREENS[$page];
$counts = get_menu_counts();
// Sur téléphone, la liste s'affiche d'abord : le détail ne prend sa place que
// si l'URL le demande ou si un enregistrement vient d'être refusé.
$is_open = (bool) array_intersect_key($_GET, array_flip(['id', 'new', 'group', 'capture'])) || form_error() !== null;
$body_class = trim((!empty($screen['single']) ? 'large' : '') . ($is_open ? ' ouvert' : ''));
// Un CV ciblé appartient à sa candidature, même si l'écran est celui du CV de base.
$current = $page === 'views_cv_document' && isset($_GET['id']) ? 'views_job_board' : $page;
$asset = fn($path) => $path . '?v=' . filemtime($path);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($screen['title']) ?> | ResumePlatform</title>
<link rel="icon" href="assets/img/symbole.png">
<link rel="preload" href="assets/fonts/sofia-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
<?php if (!empty($screen['icons'])): ?><link rel="stylesheet" href="assets/vendor/fa4/css/font-awesome.min.css">
<?php endif; ?>
<link rel="stylesheet" href="<?= e($asset('assets/css/bo.css')) ?>">
</head>
<body class="<?= e($body_class) ?>" data-page="<?= e($page ?? '') ?>">
<a class="saut" href="#contenu">Aller au contenu</a>
<nav id="menu" aria-label="Principal">
<div class="marque"><img src="assets/img/symbole.png" alt="" width="36" height="36">ResumePlatform</div>
<?php
$group = '';
foreach (SCREENS as $key => $item):
    if ($item['group'] === null) { continue; }
    if ($item['group'] !== $group): $group = $item['group']; ?>
<h2><?= e($group) ?></h2>
<?php endif;
    $count = $counts[$key] ?? null;
    // Les deux premiers écrans comptent ce qui attend une action : en couleur,
    // et seulement s'il y en a. Les autres comptent simplement les éléments.
    $badge = $count === null ? '' : ($item['group'] === '' ? ($count ? "<b>$count</b>" : '') : "<span>$count</span>");
?>
<a href="<?= e(url_to($key)) ?>"<?= $key === $current ? ' aria-current="page"' : '' ?>><?= e($item['title']) ?><?= $badge ?></a>
<?php endforeach; ?>
<div class="piedm">
<button type="button" data-pal>Chercher <span>Ctrl K</span></button>
<a href="<?= e(url_to('views_account')) ?>"<?= $page === 'views_account' ? ' aria-current="page"' : '' ?>>Mon compte</a>
<form method="post"><button name="logout" value="1">Se déconnecter</button></form>
</div>
</nav>
