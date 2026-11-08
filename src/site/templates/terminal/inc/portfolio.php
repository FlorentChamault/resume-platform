<?php if (!empty($projects)): ?>
<div class="section" id="portfolio">
	<div class="container">
		<div class="section-title-row">
			<span class="term-prompt">$</span>
			<h2><span class="cmd">ls -la</span> <span class="arg">projects/</span></h2>
		</div>

		<div class="term-window">
			<div class="term-titlebar">
				<span class="term-dot red"></span><span class="term-dot yellow"></span><span class="term-dot green"></span>
				<span class="term-titlebar-title">projects/</span>
			</div>
			<div class="term-body" style="padding: 10px 0;">
				<div class="ls-header">
					<span>type</span>
					<span>name</span>
					<span>date</span>
				</div>
				<?php foreach ($projects as $project): ?>
				<div class="ls-row" data-open-modal="project-modal-<?= $project->id_project ?>" tabindex="0">
					<span class="ls-perms">-rw-r--r--</span>
					<span class="ls-name">
						<?= htmlspecialchars($project->slug) ?>.md
						<span class="ls-cat"><?= htmlspecialchars($project->category) ?></span>
					</span>
					<span class="ls-date"><?= !empty($project->published_at) ? htmlspecialchars(format_month_year($project->published_at)) : '—' ?></span>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<div id="term-modal-overlay" class="term-modal-overlay"></div>

<!-- Modals détail projet : mêmes principes que les autres templates
     (content Markdown rédigé depuis le bo, rendu client via marked.js),
     ouverts ici par une petite modale vanilla JS (voir js/main.js). -->
<?php foreach ($projects as $project): ?>
<div id="project-modal-<?= $project->id_project ?>" class="project-modal term-window">
	<div class="term-titlebar">
		<span class="term-dot red"></span><span class="term-dot yellow"></span><span class="term-dot green"></span>
		<span class="term-titlebar-title"><?= htmlspecialchars($project->slug) ?>.md</span>
		<a class="project-modal-close" href="#" style="margin-left:auto;">&times;</a>
	</div>
	<div class="term-body">
		<span class="project-modal-category"><?= htmlspecialchars($project->category) ?></span>
		<h2 class="hero-name"><?= htmlspecialchars($project->title) ?></h2>
		<p class="project-modal-meta">
			<?php if (!empty($project->published_at)): ?>
			<?= htmlspecialchars(format_month_year($project->published_at)) ?>
			<?php endif; ?>
			<?php if (!empty($project->external_url)): ?>
			&middot; <a href="<?= htmlspecialchars($project->external_url) ?>" target="_blank" rel="noopener">./open --external &rarr;</a>
			<?php endif; ?>
		</p>

		<?php if (!empty($project->image)): ?>
		<img class="project-modal-cover" src="<?= htmlspecialchars($project->image) ?>" alt="">
		<?php endif; ?>

		<?php if (!empty($project->content)): ?>
		<div class="markdown-source" data-target="project-modal-body-<?= $project->id_project ?>" hidden><?= htmlspecialchars($project->content) ?></div>
		<div id="project-modal-body-<?= $project->id_project ?>" class="markdown-rendered"></div>
		<?php endif; ?>
	</div>
</div>
<?php endforeach; ?>
<?php endif; ?>
