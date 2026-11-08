<?php if (!empty($competencies)): ?>
<div class="section" id="services">
	<div class="container">
		<div class="section-title-row">
			<span class="term-prompt">$</span>
			<h2><span class="cmd">cat</span> <span class="arg">interests.txt</span></h2>
		</div>

		<div class="term-window">
			<div class="term-titlebar">
				<span class="term-dot red"></span><span class="term-dot yellow"></span><span class="term-dot green"></span>
				<span class="term-titlebar-title">interests.txt</span>
			</div>
			<div class="term-body">
				<ul class="interests-list">
					<?php foreach ($competencies as $competency): ?>
					<li>
						<span class="interests-icon"><i class="fa <?= htmlspecialchars($competency->icon) ?>"></i></span>
						<div>
							<p class="interests-title"><?= htmlspecialchars($competency->title) ?></p>
							<p class="interests-desc"><?= htmlspecialchars($competency->description) ?></p>
						</div>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>
