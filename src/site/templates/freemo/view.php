<?php
// Vue "freemo" de la page d'accueil : toutes les données ($profile,
// $career_timeline, $skills, $projects, $site_colors, $seo_settings...)
// sont déjà préparées par index.php avant l'include de ce fichier -> ne
// fait qu'assembler les sections propres à ce template.
//
// Pas d'équivalent Testimonials/Clients (aucune donnée en base) -> omis.
// Education/Experience remplacés par la timeline Changelog partagée avec
// Kards (mêmes classes .changelog-*, habillage visuel propre à ce template).
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/nav.php';
include __DIR__ . '/inc/hero.php';
include __DIR__ . '/inc/about.php';
include __DIR__ . '/inc/changelog.php';
include __DIR__ . '/inc/skills.php';
include __DIR__ . '/inc/portfolio.php';
include __DIR__ . '/inc/features.php';
include __DIR__ . '/inc/contact.php';
include __DIR__ . '/inc/footer.php';
