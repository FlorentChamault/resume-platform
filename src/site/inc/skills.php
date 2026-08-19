   <section id="skill">

	<div class="skill-overlay"></div>
	<div class="row section-intro">
		<div class="col-twelve">
			<h5>Skills</h5>
			<p>Stack &amp; outils utilisés au quotidien.</p>

			<?php foreach ($skills as $group_name => $group_skills): ?>
			<div class="col">
				<h5><?= htmlspecialchars($group_name) ?></h5>
				<ul class="skill-bars">
					<?php foreach ($group_skills as $skill): ?>
					<?php $percent = (int) (round($skill->skill_level / 5) * 5); $percent = max(5, min(100, $percent)); ?>
					<li>
						<div class="progress percent<?= $percent ?>"><span><?= $percent ?>%</span></div>
						<strong><?= htmlspecialchars($skill->skill_name) ?></strong>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endforeach; ?>

		</div>
	</div> <!-- /section-intro -->

	</section> <!-- /process-->
