<?php
// Vue "terminal" de la page projet (article.php). $project/$page_title/...
// déjà préparés par le dispatcher racine avant l'include de ce fichier.
include __DIR__ . '/inc/header.php';
include __DIR__ . '/inc/nav.php';
?>
	<div class="section" style="padding-top: 110px;">
		<div class="container">

			<a href="/#portfolio" class="btn" style="margin-bottom: 24px;">&larr; cd ../</a>

			<div class="term-window">
				<div class="term-titlebar">
					<span class="term-dot red"></span><span class="term-dot yellow"></span><span class="term-dot green"></span>
					<span class="term-titlebar-title"><?= htmlspecialchars($project->slug ?? 'not-found') ?>.md</span>
				</div>
				<div class="term-body">
					<?php if ($project): ?>
					<span class="project-modal-category"><?= htmlspecialchars($project->category) ?></span>
					<h1 class="hero-name"><?= htmlspecialchars($project->title) ?></h1>
					<p class="project-modal-meta">
						<?php if (!empty($project->published_at)): ?>
						<?= htmlspecialchars(format_month_year($project->published_at)) ?>
						<?php endif; ?>
						<?php if (!empty($project->external_url)): ?>
						&middot; <a href="<?= htmlspecialchars($project->external_url) ?>" target="_blank" rel="noopener">./open --external &rarr;</a>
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
					<h1 class="hero-name">404: Article introuvable</h1>
					<p class="comment"># Ce projet n'existe pas ou plus.</p>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</div>
<?php
include __DIR__ . '/inc/footer.php';
