   <!-- resume Section
   ================================================== -->
	<section id="resume" class="grey-section">

		<div class="row section-intro">
   		<div class="col-twelve">

   			<h5>Resume</h5>
   			<h1>More of my credentials.</h1>

   		</div>
   	</div> <!-- /section-intro-->

   	<div class="row resume-timeline">

   		<div class="col-twelve resume-header">

   			<h2>Work Experience</h2>

   		</div> <!-- /resume-header -->

   		<div class="col-twelve">

   			<div class="timeline-wrap">

   				<?php foreach ($experiences as $job): ?>
   				<div class="timeline-block">

	   				<div class="timeline-ico">
	   					<i class="fa fa-briefcase"></i>
	   				</div>

	   				<div class="timeline-header">
	   					<h3><?= htmlspecialchars($job->job_title) ?></h3>
	   					<p><?= htmlspecialchars(format_month_year($job->start_date)) ?> — <?= $job->end_date ? htmlspecialchars(format_month_year($job->end_date)) : 'Présent' ?></p>
	   				</div>

	   				<div class="timeline-content">
	   					<h4><?= htmlspecialchars($job->company_name) ?></h4>
	   					<?php if (!empty($job->history)): ?>
	   					<p><?= htmlspecialchars($job->history) ?></p>
	   					<?php endif; ?>
	   					<?php if (!empty($job->description)): ?>
	   					<?php
	   					    // description est saisie depuis le bo (rédacteur de confiance) et
	   					    // stockée déjà échappée (<li> historiques) -> on la décode une fois
	   					    // et on l'affiche en HTML brut, sans la ré-échapper. Les anciens
	   					    // style="margin-left:..." venaient du vieux template -> retirés.
	   					    $bullets = html_entity_decode($job->description, ENT_QUOTES);
	   					    $bullets = preg_replace('/\s*style="[^"]*"/i', '', $bullets);
	   					?>
	   					<ul class="timeline-bullets"><?= $bullets ?></ul>
	   					<?php endif; ?>
	   				</div>

	   			</div> <!-- /timeline-block -->
	   			<?php endforeach; ?>

   			</div> <!-- /timeline-wrap -->

   		</div> <!-- /col-twelve -->

   	</div> <!-- /resume-timeline -->

   	<div class="row resume-timeline">

   		<div class="col-twelve resume-header">

   			<h2>Education</h2>

   		</div> <!-- /resume-header -->

   		<div class="col-twelve">

   			<div class="timeline-wrap">

   				<?php foreach ($educations as $class): ?>
   				<div class="timeline-block">

	   				<div class="timeline-ico">
	   					<i class="fa fa-graduation-cap"></i>
	   				</div>

	   				<div class="timeline-header">
	   					<h3><?= htmlspecialchars($class->class_title) ?></h3>
	   					<p><?= htmlspecialchars($class->start_date_class) ?> — <?= htmlspecialchars($class->end_date_class) ?></p>
	   				</div>

	   				<div class="timeline-content">
	   					<h4><?= htmlspecialchars($class->school_name) ?></h4>
	   				</div>

	   			</div> <!-- /timeline-block -->
	   			<?php endforeach; ?>

   			</div> <!-- /timeline-wrap -->

   		</div> <!-- /col-twelve -->

   	</div> <!-- /resume-timeline -->

	</section> <!-- /features -->
