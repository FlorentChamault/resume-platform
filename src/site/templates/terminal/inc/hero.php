<div id="hero1">
	<div class="container">
		<div class="term-window hero-window">
			<div class="term-titlebar">
				<span class="term-dot red"></span>
				<span class="term-dot yellow"></span>
				<span class="term-dot green"></span>
				<span class="term-titlebar-title">visitor@cv: ~</span>
			</div>
			<div class="term-body">
				<img class="hero-photo" src="<?= htmlspecialchars($profile->photo ?: '/templates/terminal/images/profile-pic.jpg') ?>" alt="<?= htmlspecialchars($profile->full_name ?? '') ?>">

				<p class="hero-line"><span class="term-prompt">$</span> <span id="hero-typewriter">whoami</span><span class="term-cursor"></span></p>
				<p class="hero-name"><?= htmlspecialchars($profile->full_name ?? '') ?></p>
				<p class="hero-title">
					<?= htmlspecialchars($profile->title ?? '') ?>
					<?php if (!empty($profile->title2)): ?> · <?= htmlspecialchars($profile->title2) ?><?php endif; ?>
					<?php if (!empty($profile->title3)): ?> · <?= htmlspecialchars($profile->title3) ?><?php endif; ?>
				</p>

				<div class="hero-actions">
					<a class="btn btn-solid" href="export.php<?= isset($cv_profile) && $cv_profile ? '?profile=' . urlencode($cv_profile->slug) : '' ?>">./download-cv.pdf</a>
					<a class="btn" href="#about">cat about.md</a>
				</div>
			</div>
		</div>
	</div>
</div>
