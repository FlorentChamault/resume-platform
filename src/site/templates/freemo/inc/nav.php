<header id="header">
	<nav class="navbar">
		<div class="container">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-main-collapse">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="#hero1"><?= htmlspecialchars(strtok($profile->full_name ?? 'CV', ' ')) ?><span>.</span></a>
			</div>

			<div class="collapse navbar-collapse navbar-right navbar-main-collapse">
				<ul class="nav navbar-nav">
					<li><a href="#about">About</a></li>
					<li><a href="#changelog">Changelog</a></li>
					<li><a href="#skills">Skills</a></li>
					<li><a href="#portfolio">Portfolio</a></li>
					<li><a href="#services">Passions</a></li>
					<li><a href="#contact">Contact</a></li>
				</ul>
				<?php if (count($cv_profiles) > 1): ?>
				<select id="cv-profile-select" class="cv-profile-select" onchange="if(this.value){location.href='/?profile='+this.value;}else{location.href='/';}">
					<option value="">Vue complète</option>
					<?php foreach ($cv_profiles as $p): ?>
					<option value="<?= htmlspecialchars($p->slug) ?>" <?= ($cv_profile->slug ?? '') === $p->slug ? 'selected' : '' ?>><?= htmlspecialchars($p->name) ?></option>
					<?php endforeach; ?>
				</select>
				<?php endif; ?>
			</div>
		</div>
	</nav>
</header>
