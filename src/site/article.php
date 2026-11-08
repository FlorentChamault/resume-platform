<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'functions.php';
enforce_ip_block_or_redirect();

log_visit($_SERVER['REQUEST_URI'] ?? '/article.php');

$profile = get_profile()[0] ?? null;
$socials = get_social_links($profile);
$site_colors = get_site_colors();
$seo_settings = get_seo_settings();
$cv_profile = resolve_cv_profile($_GET['profile'] ?? null);
$cv_profiles = get_enabled_cv_profiles();
$project = isset($_GET['slug']) ? get_project_by_slug($_GET['slug']) : null;

if (!$project) {
    http_response_code(404);
}

$page_title = $project ? $project->title . ' — ' . ($profile->full_name ?? '') : 'Article introuvable';
$page_description = $project->excerpt ?? null;
$page_image = $project->image ?? (!empty($seo_settings['seo_og_image']) ? $seo_settings['seo_og_image'] : ($profile->photo ?? ''));
$page_canonical = CV_BASE_URL . '/article.php?slug=' . urlencode($_GET['slug'] ?? '');
$page_noindex = !$project;

$active_template = resolve_active_template();
include "templates/{$active_template}/article-view.php";

if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}
finalize_visit_country();
