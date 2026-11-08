	<?php if (!empty($projects)): ?>
	<!-- Portfolio Section
   ================================================== -->
	<section id="portfolio">

		<div class="row section-intro">
   		<div class="col-twelve">

   			<h5>Portfolio</h5>
   			<h1>Labs &amp; Articles</h1>

   		</div>
   	</div> <!-- /section-intro-->

   	<div class="row portfolio-content">

   		<div class="col-twelve">

   			<!-- portfolio-wrapper -->
	         <div id="folio-wrapper" class="block-1-2 block-mob-full stack">

	         	<?php foreach ($projects as $project): ?>
	         	<div class="bgrid folio-item">
	               <div class="item-wrap">
	               	<?php if (!empty($project->image)): ?>
	               	<img src="<?= htmlspecialchars($project->image) ?>" alt="<?= htmlspecialchars($project->title) ?>">
	               	<?php else: ?>
	               	<img src="/templates/kards/images/sample-image.jpg" alt="<?= htmlspecialchars($project->title) ?>">
	               	<?php endif; ?>
	                  <a href="#project-modal-<?= $project->id_project ?>" class="overlay">
	                     <div class="folio-item-table">
	                     	<div class="folio-item-cell">
		     					       <h3 class="folio-title"><?= htmlspecialchars($project->title) ?></h3>
		     					    	 <span class="folio-types"><?= htmlspecialchars($project->category) ?></span>
		     					   </div>
	                     </div>
	                  </a>
	               </div>
	        		</div> <!-- /folio-item -->
	        		<?php endforeach; ?>

	         </div> <!-- /portfolio-wrapper -->

   		</div>  <!-- /twelve -->

   	</div> <!-- /portfolio-content -->

	</section> <!-- /portfolio -->

	<!-- Modals détail projet, ouverts en overlay via Magnific Popup (déjà
	     chargé par le thème, ciblant .item-wrap a -> voir main.js). content
	     est du Markdown (rédigé depuis le bo, auteur de confiance) : stocké
	     brut dans un bloc caché, rendu côté client par marked.js pour
	     obtenir un rendu façon README (titres, listes, code, liens...). -->
	<?php foreach ($projects as $project): ?>
	<div id="project-modal-<?= $project->id_project ?>" class="project-modal mfp-hide">
		<a class="popup-modal-dismiss project-modal-close" href="#">&times;</a>

		<span class="project-modal-category"><?= htmlspecialchars($project->category) ?></span>
		<h2><?= htmlspecialchars($project->title) ?></h2>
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
