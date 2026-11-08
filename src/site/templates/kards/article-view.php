<?php
// Vue "kards" de la page projet (article.php). $project/$page_title/...
// déjà préparés par le dispatcher racine avant l'include de ce fichier.
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/nav.php';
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
include __DIR__ . '/inc/footer.php';
