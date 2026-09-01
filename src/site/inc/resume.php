   <!-- resume Section
   ================================================== -->
	<section id="resume" class="grey-section">

		<div class="row section-intro">
   		<div class="col-twelve">

   			<h5>Changelog</h5>
   			<h1>Chaque étape, une release.</h1>

   		</div>
   	</div> <!-- /section-intro-->

   	<div class="row">
   		<div class="col-twelve">

   			<div id="changelog-timeline">

   				<?php foreach ($career_timeline as $entry): ?>

   				<?php if ($entry->type === 'experience'): $job = $entry->data;
   					$has_details = !empty($job->history) || !empty($job->description) || !empty($experience_skills[$job->id_job]);
   				?>
   				<div class="changelog-item">
   					<div class="changelog-ico"><i class="fa fa-briefcase"></i></div>
   					<div class="changelog-box <?= $has_details ? '' : 'changelog-box--ribbon-only' ?> side-<?= $entry->side ?>">
   						<div class="changelog-ribbon">
   							<h4 class="changelog-job-title"><?= htmlspecialchars($job->job_title) ?></h4>
   							<p class="changelog-company"><?= htmlspecialchars($job->company_name) ?></p>
   							<p class="changelog-dates"><?= htmlspecialchars(format_month_year($job->start_date)) ?> — <?= $job->end_date ? htmlspecialchars(format_month_year($job->end_date)) : 'Présent' ?></p>
   						</div>
   						<?php if ($has_details): ?>
   						<div class="changelog-details">
   							<?php if (!empty($job->history)): ?>
   							<p><?= htmlspecialchars($job->history) ?></p>
   							<?php endif; ?>
   							<?php if (!empty($job->description)): ?>
   							<?php
   							    // description est saisie depuis le bo (rédacteur de confiance) et
   							    // stockée déjà échappée (<li> historiques) -> on la décode une fois
   							    // et on l'affiche en HTML brut, sans la ré-échapper.
   							    $bullets = html_entity_decode($job->description, ENT_QUOTES);
   							    $bullets = preg_replace('/\s*style="[^"]*"/i', '', $bullets);
   							?>
   							<ul class="timeline-bullets"><?= $bullets ?></ul>
   							<?php endif; ?>
   							<?php if (!empty($experience_skills[$job->id_job])): ?>
   							<p class="timeline-skills"><strong>Stack :</strong> <?= htmlspecialchars(implode(', ', $experience_skills[$job->id_job])) ?></p>
   							<?php endif; ?>
   						</div>
   						<?php endif; ?>
   					</div>
   				</div>

   				<?php elseif ($entry->type === 'education'): $class = $entry->data; ?>
   				<div class="changelog-item">
   					<div class="changelog-ico"><i class="fa fa-graduation-cap"></i></div>
   					<div class="changelog-box changelog-box--ribbon-only side-<?= $entry->side ?>">
   						<div class="changelog-ribbon">
   							<h4><?= htmlspecialchars($class->class_title) ?></h4>
   							<p class="changelog-company"><?= htmlspecialchars($class->school_name) ?></p>
   							<p class="changelog-dates"><?= htmlspecialchars($class->start_date_class) ?> — <?= htmlspecialchars($class->end_date_class) ?></p>
   						</div>
   					</div>
   				</div>

   				<?php else: $event = $entry->data; $has_details = !empty($event->description); ?>
   				<div class="changelog-item">
   					<div class="changelog-ico"><i class="fa <?= htmlspecialchars($event->icon) ?>"></i></div>
   					<div class="changelog-box <?= $has_details ? '' : 'changelog-box--ribbon-only' ?> side-<?= $entry->side ?>">
   						<div class="changelog-ribbon">
   							<h4><?= htmlspecialchars($event->title) ?></h4>
   							<p class="changelog-dates"><?= htmlspecialchars(format_month_year($event->event_date)) ?></p>
   						</div>
   						<?php if ($has_details): ?>
   						<div class="changelog-details">
   							<p><?= htmlspecialchars($event->description) ?></p>
   						</div>
   						<?php endif; ?>
   					</div>
   				</div>
   				<?php endif; ?>

   				<?php endforeach; ?>

   			</div> <!-- /changelog-timeline -->

   		</div> <!-- /col-twelve -->
   	</div>

	</section> <!-- /features -->
