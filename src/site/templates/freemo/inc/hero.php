<!-- Fond personnalisable depuis le bo > Profile (hero_photo) : vide ->
     dégradé par défaut du thème (voir .section-mini-hero, inchangé). -->
<div class="section-mini-hero<?= !empty($profile->hero_photo) ? ' has-hero-photo' : '' ?>" id="hero1"<?= !empty($profile->hero_photo) ? ' style="background-image: linear-gradient(135deg, rgba(3,22,52,.45), rgba(9,175,173,.25)), url(\'' . htmlspecialchars($profile->hero_photo) . '\')"' : '' ?>>
	<div class="container">
		<div class="profile-pic">
			<img src="<?= htmlspecialchars($profile->photo ?: '/templates/freemo/images/profile-pic.jpg') ?>" alt="<?= htmlspecialchars($profile->full_name ?? '') ?>">
		</div>
		<h1 class="mini-hero-title">Hi, I'm <strong><?= htmlspecialchars($profile->full_name ?? '') ?></strong></h1>
		<h2 class="mini-hero-subtitle">
			<?= htmlspecialchars($profile->title ?? '') ?>
			<?php if (!empty($profile->title2)): ?> &middot; <?= htmlspecialchars($profile->title2) ?><?php endif; ?>
		</h2>
		<p style="margin-top: 25px;">
			<a class="button" href="export.php<?= isset($cv_profile) && $cv_profile ? '?profile=' . urlencode($cv_profile->slug) : '' ?>">Télécharger mon CV</a>
			<a class="button btn-stroke" href="#about" style="background:transparent; border:2px solid #fff; color:#fff !important;">En savoir plus</a>
		</p>
	</div>
</div>
