<?php if (!empty($competencies)): ?>
<div class="section section-features contrast" id="services">
	<div class="container">
		<div class="title-of-section-wrap">
			<h2 class="title-of-section">Passions</h2>
		</div>
		<div class="row">
			<?php foreach ($competencies as $competency): ?>
			<div class="col-sm-3 col-xs-6">
				<div class="feature-item">
					<div class="feature-icon">
						<i class="fa <?= htmlspecialchars($competency->icon) ?>"></i>
					</div>
					<h2 class="feature-title"><?= htmlspecialchars($competency->title) ?></h2>
					<div class="feature-description">
						<p><?= htmlspecialchars($competency->description) ?></p>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php endif; ?>
