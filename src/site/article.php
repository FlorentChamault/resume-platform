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
$cv_profile = resolve_cv_profile($_GET['profile'] ?? null);
$cv_profiles = get_enabled_cv_profiles();
$project = isset($_GET['slug']) ? get_project_by_slug($_GET['slug']) : null;

if (!$project) {
    http_response_code(404);
}

$page_title = $project ? $project->title . ' — ' . ($profile->full_name ?? '') : 'Article introuvable';

include 'inc/header.php';
include 'inc/nav.php';
?>
	<section id="article">

		<div class="row section-intro">
			<div class="col-twelve">

				<a class="article-back" href="/#portfolio">&larr; Retour aux projets</a>

				<?php if ($project): ?>
				<h5><?= htmlspecialchars($project->category) ?></h5>
				<h1><?= htmlspecialchars($project->title) ?></h1>
				<p class="article-meta">
					<?php if (!empty($project->published_at)): ?>
						<?= htmlspecialchars(format_month_year($project->published_at)) ?>
					<?php endif; ?>
					<?php if (!empty($project->external_url)): ?>
						&middot; <a href="<?= htmlspecialchars($project->external_url) ?>" target="_blank" rel="noopener">Lien externe &rarr;</a>
					<?php endif; ?>
				</p>
				<?php else: ?>
				<h1>Article introuvable</h1>
				<p class="lead">Ce projet n'existe pas ou plus.</p>
				<?php endif; ?>

			</div>
		</div> <!-- /section-intro -->

		<?php if ($project): ?>
		<div class="row">
			<div class="col-twelve">
				<?php if (!empty($project->image)): ?>
				<img class="article-cover" src="<?= htmlspecialchars($project->image) ?>" alt="<?= htmlspecialchars($project->title) ?>">
				<?php endif; ?>
				<?php if (!empty($project->content)): ?>
				<div class="markdown-source" data-target="article-body" hidden><?= htmlspecialchars($project->content) ?></div>
				<div id="article-body" class="article-body markdown-rendered"></div>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>

	</section>
<?php
include 'inc/footer.php';

if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}
finalize_visit_country();
