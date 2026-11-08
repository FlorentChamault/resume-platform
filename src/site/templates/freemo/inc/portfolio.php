<?php if (!empty($projects)): ?>
<div class="section" id="portfolio">
	<div class="container">
		<div class="title-of-section-wrap">
			<h2 class="title-of-section">Portfolio</h2>
		</div>

		<div class="row">
			<?php foreach ($projects as $project): ?>
			<div class="col-sm-4">
				<div class="portfolio-item">
					<a href="#project-modal-<?= $project->id_project ?>" class="portfolio-thumbnail" style="background-image: url('<?= htmlspecialchars($project->image ?: '/templates/freemo/images/sample-image.jpg') ?>');">
						<div class="portfolio-description-wrapper">
							<div class="portfolio-description">
								<h2 class="portfolio-title"><?= htmlspecialchars($project->title) ?></h2>
								<span class="folio-types"><?= htmlspecialchars($project->category) ?></span>
							</div>
						</div>
					</a>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- Modals détail projet : mêmes principes que templates/kards/inc/portfolio.php
     (content Markdown rédigé depuis le bo, rendu client via marked.js), ouverts
     ici par Magnific Popup au lieu de Magnific Popup+thème Kards mais identique
     mécanisme d'ancrage #project-modal-ID -> a href. -->
<?php foreach ($projects as $project): ?>
<div id="project-modal-<?= $project->id_project ?>" class="project-modal mfp-hide">
	<a class="popup-modal-dismiss project-modal-close" href="#">&times;</a>

	<span class="project-modal-category"><?= htmlspecialchars($project->category) ?></span>
	<h2 class="title2"><?= htmlspecialchars($project->title) ?></h2>
	<p class="project-modal-meta">
		<?php if (!empty($project->published_at)): ?>
		<?= htmlspecialchars(format_month_year($project->published_at)) ?>
		<?php endif; ?>
		<?php if (!empty($project->external_url)): ?>
		&middot; <a href="<?= htmlspecialchars($project->external_url) ?>" target="_blank" rel="noopener">Voir le repo / le lien &rarr;</a>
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
<?php endforeach; ?>
<?php endif; ?>
