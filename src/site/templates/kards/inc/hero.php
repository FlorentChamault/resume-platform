	<!-- intro section
   ================================================== -->
   <!-- Fond personnalisable depuis le bo > Profile (hero_photo) : vide ->
        fond par défaut du thème (images/intro-bg.jpg, inchangé). background-size
        "contain" (voir custom.css .has-hero-photo) plutôt que "cover" : une
        photo perso n'est pas cadrée pour ce bandeau très large/peu haut,
        "cover" en montrait un fragment très zoomé -> on préfère la voir
        entière (quitte à garder le fond de couleur visible autour) sans
        agrandir la section. -->
   <section id="intro"<?= !empty($profile->hero_photo) ? ' class="has-hero-photo" style="background-image: url(\'' . htmlspecialchars($profile->hero_photo) . '\')"' : '' ?>>

   	<div class="intro-overlay"></div>

   	<div class="intro-content">
   		<div class="row">

   			<div class="col-twelve">

	   			<h5>Hello, World.</h5>
	   			<h1>I'm <?= htmlspecialchars($profile->full_name ?? '') ?>.</h1>

	   			<p class="intro-position">
	   				<span><?= htmlspecialchars($profile->title ?? '') ?></span>
					<span><?= htmlspecialchars($profile->title2 ?? '') ?></span><br>
					<span><?= htmlspecialchars($profile->title3 ?? '') ?></span>
	   			</p>

	   			<a class="button stroke smoothscroll" href="#about" title="">More About Me</a>
	   			<a class="button button-primary" href="export.php<?= isset($cv_profile) && $cv_profile ? '?profile=' . urlencode($cv_profile->slug) : '' ?>" title="">Télécharger mon CV</a>

	   		</div>

   		</div>
   	</div> <!-- /intro-content -->

   	<?php if (!empty($socials)): ?>
   	<ul class="intro-social">
   		<?php foreach ($socials as $social): ?>
   		<li><a href="<?= htmlspecialchars($social['url']) ?>"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a></li>
   		<?php endforeach; ?>
   	</ul> <!-- /intro-social -->
   	<?php endif; ?>

   </section> <!-- /intro -->
