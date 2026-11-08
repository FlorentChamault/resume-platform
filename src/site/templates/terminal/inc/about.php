<div class="section" id="about">
	<div class="container">
		<div class="section-title-row">
			<span class="term-prompt">$</span>
			<h2><span class="cmd">cat</span> <span class="arg">about.md</span></h2>
		</div>

		<div class="term-window">
			<div class="term-titlebar">
				<span class="term-dot red"></span><span class="term-dot yellow"></span><span class="term-dot green"></span>
				<span class="term-titlebar-title">about.md</span>
			</div>
			<div class="term-body">
				<?php if (!empty(trim($profile->introduction ?? ''))): ?>
				<p><?= trim($profile->introduction) ?></p>
				<?php endif; ?>
				<?php if (!empty(trim($profile->p_description ?? ''))): ?>
				<p><?= nl2br(trim($profile->p_description)) ?></p>
				<?php endif; ?>

				<ul class="about-flags">
					<li><span class="flag">--fullname</span> <?= htmlspecialchars($profile->full_name ?? '') ?></li>
					<?php if (!empty($profile->born_date)): ?>
					<li><span class="flag">--born</span> <?= htmlspecialchars($profile->born_date) ?></li>
					<?php endif; ?>
					<li><span class="flag">--job</span> <?= htmlspecialchars(implode(', ', array_filter([$profile->title ?? null, $profile->title2 ?? null, $profile->title3 ?? null]))) ?></li>
					<?php if (!empty($profile->email)): ?>
					<li><span class="flag">--email</span> <?= htmlspecialchars($profile->email) ?></li>
					<?php endif; ?>
					<?php if (!empty($socials)): ?>
					<li class="social-flags">
						<span class="flag">--links</span>
						<?php foreach ($socials as $social): ?>
						<a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a>
						<?php endforeach; ?>
					</li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</div>
</div>
