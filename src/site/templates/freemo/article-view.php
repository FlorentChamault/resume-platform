<?php
// Vue "freemo" de la page projet (article.php). $project/$page_title/...
// déjà préparés par le dispatcher racine avant l'include de ce fichier.
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/nav.php';
?>
	<div class="section" style="margin-top: 80px;">
		<div class="container">

			<a href="/#portfolio" style="display:inline-block; margin-bottom:20px;">&larr; Retour aux projets</a>

			<?php if ($project): ?>
			<span class="project-modal-category"><?= htmlspecialchars($project->category) ?></span>
			<h1 class="title1"><?= htmlspecialchars($project->title) ?></h1>
			<p class="project-modal-meta">
				<?php if (!empty($project->published_at)): ?>
				<?= htmlspecialchars(format_month_year($project->published_at)) ?>
				<?php endif; ?>
				<?php if (!empty($project->external_url)): ?>
				&middot; <a href="<?= htmlspecialchars($project->external_url) ?>" target="_blank" rel="noopener">Lien externe &rarr;</a>
				<?php endif; ?>
			</p>

			<?php if (!empty($project->image)): ?>
			<img class="project-modal-cover" src="<?= htmlspecialchars($project->image) ?>" alt="<?= htmlspecialchars($project->title) ?>">
			<?php endif; ?>

			<?php if (!empty($project->content)): ?>
			<div class="markdown-source" data-target="article-body" hidden><?= htmlspecialchars($project->content) ?></div>
			<div id="article-body" class="markdown-rendered"></div>
			<?php endif; ?>

			<?php else: ?>
			<h1 class="title1">Article introuvable</h1>
			<p class="lead">Ce projet n'existe pas ou plus.</p>
			<?php endif; ?>

		</div>
	</div>
<?php
include __DIR__ . '/inc/footer.php';
