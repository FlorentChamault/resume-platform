   <section id="skill">

	<div class="skill-overlay"></div>
	<div class="row section-intro">
		<div class="col-twelve">
			<h5>Skills</h5>
			<h1>Mon stack technique.</h1>
		</div>
	</div> <!-- /section-intro -->

	<div class="row skill-groups">
		<?php foreach ($skills as $group_name => $group_skills): ?>
		<?php
		    // Sous-catégorie optionnelle (skills.subcategory, texte libre) :
		    // celles sans sous-catégorie d'abord à plat, puis un mini-groupe
		    // par sous-catégorie utilisée dans cette catégorie.
		    $flat = array_filter($group_skills, fn($s) => empty($s->subcategory));
		    $subgroups = [];
		    foreach ($group_skills as $s) {
		        if (!empty($s->subcategory)) {
		            $subgroups[$s->subcategory][] = $s;
		        }
		    }
		    $names = fn($skills) => implode(', ', array_map(fn($s) => $s->skill_name, $skills));
		?>
		<div class="col-four tab-full skill-group">
			<h5><?= htmlspecialchars($group_name) ?></h5>
			<?php if (!empty($flat)): ?>
			<p class="skill-list"><?= htmlspecialchars($names($flat)) ?></p>
			<?php endif; ?>
			<?php foreach ($subgroups as $subcategory => $sub_skills): ?>
			<div class="skill-subgroup">
				<p class="skill-subcategory"><?= htmlspecialchars($subcategory) ?></p>
				<p class="skill-list"><?= htmlspecialchars($names($sub_skills)) ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endforeach; ?>
	</div> <!-- /skill-groups -->

	</section> <!-- /process-->
