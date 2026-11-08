<div class="section-about" id="about">
	<div class="container">
		<div class="title-of-section-wrap">
			<h2 class="title-of-section">About Me</h2>
		</div>
	</div>
	<div class="container about-container">
		<div class="row">
			<div class="col-sm-5 col-no-padding">
				<div class="about-picture">
					<img src="<?= htmlspecialchars($profile->photo ?: '/templates/freemo/images/profile-pic.jpg') ?>" alt="<?= htmlspecialchars($profile->full_name ?? '') ?>" class="responsive-image">
				</div>
			</div>
			<div class="col-sm-7">
				<h1 class="title2">Who I am</h1>
				<?php if (!empty(trim($profile->introduction ?? ''))): ?>
				<p><?= trim($profile->introduction) ?></p>
				<?php endif; ?>
				<?php if (!empty(trim($profile->p_description ?? ''))): ?>
				<p><?= nl2br(trim($profile->p_description)) ?></p>
				<?php endif; ?>

				<div class="row">
					<div class="col-sm-6">
						<h3 class="title3">Job</h3>
						<p><?= htmlspecialchars(implode(', ', array_filter([$profile->title ?? null, $profile->title2 ?? null, $profile->title3 ?? null]))) ?></p>
					</div>
					<?php if (!empty($profile->email)): ?>
					<div class="col-sm-6">
						<h3 class="title3">Email</h3>
						<p><?= htmlspecialchars($profile->email) ?></p>
					</div>
					<?php endif; ?>
				</div>

				<div class="row">
					<?php if (!empty($profile->born_date)): ?>
					<div class="col-sm-6">
						<h3 class="title3">Birth Date</h3>
						<p><?= htmlspecialchars($profile->born_date) ?></p>
					</div>
					<?php endif; ?>
					<?php if (!empty($socials)): ?>
					<div class="col-sm-6">
						<h3 class="title3">Find me On</h3>
						<div class="social-icons">
							<?php foreach ($socials as $social): ?>
							<a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a>
							<?php endforeach; ?>
						</div>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
