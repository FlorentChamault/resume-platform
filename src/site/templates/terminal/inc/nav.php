<header id="header">
	<div class="term-tabbar">
		<a class="term-brand" href="#hero1"><span class="term-prompt">$</span> visitor@cv<span class="term-cursor"></span></a>

		<button type="button" class="term-nav-toggle" aria-label="Menu">☰</button>

		<ul class="term-tabs">
			<li><a href="#about">about.md</a></li>
			<li><a href="#changelog">changelog.log</a></li>
			<li><a href="#skills">skills.json</a></li>
			<li><a href="#portfolio">projects/</a></li>
			<li><a href="#services">interests.txt</a></li>
			<li><a href="#contact">contact.sh</a></li>
			<?php if (count($cv_profiles) > 1): ?>
			<li>
				<select id="cv-profile-select" class="cv-profile-select" onchange="if(this.value){location.href='/?profile='+this.value;}else{location.href='/';}">
					<option value="">--profile=all</option>
					<?php foreach ($cv_profiles as $p): ?>
					<option value="<?= htmlspecialchars($p->slug) ?>" <?= ($cv_profile->slug ?? '') === $p->slug ? 'selected' : '' ?>>--profile=<?= htmlspecialchars($p->slug) ?></option>
					<?php endforeach; ?>
				</select>
			</li>
			<?php endif; ?>
		</ul>
	</div>
</header>
