<div class="section section-skills" id="skills">
	<div class="container">
		<div class="title-of-section-wrap">
			<h2 class="title-of-section">Skills</h2>
		</div>

		<div class="row">
			<?php
			    $group_names = array_keys($skills);
			    $half = (int) ceil(count($group_names) / 2);
			    $columns = [array_slice($group_names, 0, $half), array_slice($group_names, $half)];
			?>
			<?php foreach ($columns as $column): ?>
			<div class="col-sm-6">
				<?php foreach ($column as $group_name): ?>
				<div class="skill-group">
					<h3 class="skill-group-title"><?= htmlspecialchars($group_name) ?></h3>
					<?php
					    $flat = array_filter($skills[$group_name], fn($s) => empty($s->subcategory));
					    $subgroups = [];
					    foreach ($skills[$group_name] as $s) {
					        if (!empty($s->subcategory)) {
					            $subgroups[$s->subcategory][] = $s;
					        }
					    }
					?>
					<?php if (!empty($flat)): ?>
					<ul class="skills-list">
						<?php foreach ($flat as $skill): ?>
						<li>
							<div class="progress">
								<div class="progress-bar" style="width: <?= (int) $skill->skill_level ?>%;"></div>
								<span class="progress-type"><?= htmlspecialchars($skill->skill_name) ?></span>
							</div>
						</li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
					<?php foreach ($subgroups as $subcategory => $sub_skills): ?>
					<p class="skill-subcategory"><?= htmlspecialchars($subcategory) ?></p>
					<ul class="skills-list">
						<?php foreach ($sub_skills as $skill): ?>
						<li>
							<div class="progress">
								<div class="progress-bar" style="width: <?= (int) $skill->skill_level ?>%;"></div>
								<span class="progress-type"><?= htmlspecialchars($skill->skill_name) ?></span>
							</div>
						</li>
						<?php endforeach; ?>
					</ul>
					<?php endforeach; ?>
				</div>
				<?php endforeach; ?>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
