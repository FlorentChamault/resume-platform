	<!-- about section
   ================================================== -->
   <section id="about">

   	<div class="row section-intro">
   		<div class="col-twelve">

   			<h5>About</h5>
   			<h1>Let me introduce myself.</h1>

   			<div class="intro-info">

   				<img src="images/profile-pic.jpg" alt="<?= htmlspecialchars($profile->full_name ?? '') ?>">

   				<!-- introduction est rédigé depuis le bo (auteur de confiance),
   				     peut contenir du HTML basique (<br>) -> pas d'échappement ici -->
   				<p class="lead"><?= trim($profile->introduction ?? '') ?></p>
   			</div>

   		</div>
   	</div> <!-- /section-intro -->

   	<div class="row profile-content">

   		<div class="col-twelve">

   			<h3>Profile</h3>
   			<?php if (!empty(trim($profile->p_description ?? ''))): ?>
   			<p><?= htmlspecialchars(trim($profile->p_description)) ?></p>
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
   				<li>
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

   		</div>

   	</div>

   	<div class="row button-section">
   		<div class="col-twelve">
   			<a href="#contact" title="Get in touch" class="button stroke smoothscroll">Get in touch</a>
   		</div>
   	</div>

   </section> <!-- /process-->
