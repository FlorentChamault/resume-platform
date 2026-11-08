<div class="section" id="skills">
	<div class="container">
		<div class="section-title-row">
			<span class="term-prompt">$</span>
			<h2><span class="cmd">cat</span> <span class="arg">skills.json</span></h2>
		</div>

		<div class="term-window">
			<div class="term-titlebar">
				<span class="term-dot red"></span><span class="term-dot yellow"></span><span class="term-dot green"></span>
				<span class="term-titlebar-title">skills.json</span>
			</div>
			<div class="term-body">
				<div class="skills-groups">
					<?php
					    $group_names = array_keys($skills);
					    $half = (int) ceil(count($group_names) / 2);
					    $columns = [array_slice($group_names, 0, $half), array_slice($group_names, $half)];
					?>
					<?php foreach ($columns as $column): ?>
					<div>
						<?php foreach ($column as $group_name): ?>
						<div class="skill-group">
							<p class="skill-group-name"><?= htmlspecialchars($group_name) ?></p>
							<?php
							    $flat = array_filter($skills[$group_name], fn($s) => empty($s->subcategory));
							    $subgroups = [];
							    foreach ($skills[$group_name] as $s) {
							        if (!empty($s->subcategory)) {
							            $subgroups[$s->subcategory][] = $s;
							        }
							    }
							    $render_array = function ($items) {
							        echo '<span class="punct">[</span>';
							        foreach ($items as $i => $s) {
							            echo '<span class="str">"' . htmlspecialchars($s->skill_name) . '"</span>';
							            if ($i < count($items) - 1) { echo '<span class="punct">, </span>'; }
							        }
							        echo '<span class="punct">]</span>';
							    };
							?>
							<?php if (!empty($flat)): ?>
							<p class="skill-array"><?php $render_array(array_values($flat)); ?></p>
							<?php endif; ?>
							<?php foreach ($subgroups as $subcategory => $sub_skills): ?>
							<p class="skill-sub">// <?= htmlspecialchars($subcategory) ?></p>
							<p class="skill-array"><?php $render_array($sub_skills); ?></p>
							<?php endforeach; ?>
						</div>
						<?php endforeach; ?>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</div>
