	<!-- about section
   ================================================== -->
   <section id="about">

   	<div class="row section-intro">
   		<div class="col-twelve">

   			<h5>About</h5>
   			<h1>Let me introduce myself.</h1>

   			<div class="intro-info">

   				<img src="<?= htmlspecialchars($profile?->photo ?: '/templates/kards/images/profile-pic.jpg') ?>" alt="<?= htmlspecialchars($profile->full_name ?? '') ?>">

   				<!-- introduction est rédigé depuis le bo (auteur de confiance),
   				     peut contenir du HTML basique (<br>) -> pas d'échappement ici -->
   				<p class="lead"><?= trim($profile->introduction ?? '') ?></p>
   			</div>

   		</div>
   	</div> <!-- /section-intro -->

   	<div class="row profile-content">

   		<div class="col-twelve">

   			<!-- .about-content : wrapper attendu par le CSS du thème
   			     (poppins-bold, majuscules, espacement) pour ce titre et
   			     cette liste — absent jusqu'ici, ce bloc s'affichait donc
   			     avec la typo générique au lieu du style prévu. -->
   			<div class="about-content">

   				<h3>Profile</h3>
   				<?php if (!empty(trim($profile->p_description ?? ''))): ?>
   				<!-- p_description est rédigé depuis le bo (auteur de confiance),
   				     pas d'échappement -> peut contenir du HTML basique. Les
   				     retours à la ligne tapés dans le textarea (Entrée simple,
   				     pas de <br> manuel) sont convertis via nl2br(). -->
   				<p><?= nl2br(trim($profile->p_description)) ?></p>
   				<?php endif; ?>

   				<ul class="info-list">
   					<li>
   						<strong>Fullname:</strong>
   						<span><?= htmlspecialchars($profile->full_name ?? '') ?></span>
   					</li>
   					<?php if (!empty($profile->born_date)): ?>
   					<li>
   						<strong>Birth Date:</strong>
   						<span><?= htmlspecialchars($profile->born_date) ?></span>
   					</li>
   					<?php endif; ?>
   					<li class="info-job">
   						<strong>Job:</strong>
   						<span><?= htmlspecialchars(implode(', ', array_filter([$profile->title ?? null, $profile->title2 ?? null, $profile->title3 ?? null]))) ?></span>
   					</li>
   					<?php if (!empty($profile->email)): ?>
   					<li>
   						<strong>Email:</strong>
   						<span><?= htmlspecialchars($profile->email) ?></span>
   					</li>
   					<?php endif; ?>
   				</ul> <!-- /info-list -->

   			</div> <!-- /about-content -->

   		</div>

   	</div>

   	<div class="row button-section">
   		<div class="col-twelve">
   			<a href="#contact" title="Get in touch" class="button stroke smoothscroll">Get in touch</a>
   		</div>
   	</div>

   </section> <!-- /process-->
