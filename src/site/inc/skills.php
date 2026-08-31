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
		<div class="col-four tab-full skill-group">
			<h5><?= htmlspecialchars($group_name) ?></h5>
			<p class="skill-list"><?= htmlspecialchars(implode(', ', array_map(function ($skill) { return $skill->skill_name; }, $group_skills))) ?></p>
		</div>
		<?php endforeach; ?>
	</div> <!-- /skill-groups -->

	</section> <!-- /process-->
