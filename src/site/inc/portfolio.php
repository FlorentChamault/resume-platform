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
	               	<img src="images/sample-image.jpg" alt="<?= htmlspecialchars($project->title) ?>">
	               	<?php endif; ?>
	                  <a href="article.php?slug=<?= urlencode($project->slug) ?>" class="overlay">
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
	<?php endif; ?>
