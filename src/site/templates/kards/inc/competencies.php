	<?php if (!empty($competencies)): ?>
	<!-- services Section
   ================================================== -->
	<section id="services">

		<div class="overlay"></div>

		<div class="row section-intro">
   		<div class="col-twelve">

   			<h5>Passions</h5>
   			<h1>Ce qui me fait avancer.</h1>

   		</div>
   	</div> <!-- /section-intro -->

   	<div class="row services-content">

   		<div id="owl-slider" class="owl-carousel services-list">

   			<?php foreach ($competencies as $competency): ?>
	      	<div class="service">

	      		<span class="icon"><i class="fa <?= htmlspecialchars($competency->icon) ?>"></i></span>

	            <div class="service-content">

	            	 <h3><?= htmlspecialchars($competency->title) ?></h3>

		            <p class="desc"><?= htmlspecialchars($competency->description) ?></p>

	         	</div>

				</div> <!-- /service -->
				<?php endforeach; ?>

	      </div> <!-- /services-list -->

   	</div> <!-- /services-content -->

	</section> <!-- /services -->
	<?php endif; ?>
