<!-- Changelog : même logique/données que templates/kards/inc/resume.php
     ($career_timeline, $experience_skills déjà préparés par le dispatcher
     racine), seule l'habillage visuel (classes CSS) change entre templates. -->
<div class="section contrast" id="changelog">
	<div class="container">
		<div class="title-of-section-wrap">
			<h2 class="title-of-section">Changelog</h2>
		</div>

		<div id="changelog-controls">
			<div class="changelog-filters" role="tablist">
				<button type="button" class="changelog-filter active" data-filter="all">Tout</button>
				<button type="button" class="changelog-filter" data-filter="experience">Expérience</button>
				<button type="button" class="changelog-filter" data-filter="education">Formation</button>
				<button type="button" class="changelog-filter" data-filter="life_event">Voyages &amp; Loisirs</button>
			</div>
			<input type="search" id="changelog-search" class="changelog-search" placeholder="Rechercher (entreprise, poste, école, voyage...)">
		</div>

		<p id="changelog-empty" class="changelog-empty" hidden>Aucun résultat.</p>

		<div id="changelog-timeline">

			<?php
			    // Repli mobile : les 8 entrées Expérience/Formation les plus
			    // récentes (l'ordre de $career_timeline est déjà du plus
			    // récent au plus ancien) -> les voyages n'occupent aucune
			    // des 8 places, ils sont simplement masqués par défaut.
			    $default_visible_count = 0;
			?>
			<?php foreach ($career_timeline as $entry): ?>
			<?php
			    $is_pro = $entry->type !== 'life_event';
			    $is_default_visible = $is_pro && $default_visible_count < 8;
			    if ($is_default_visible) {
			        $default_visible_count++;
			    }
			?>

			<?php if ($entry->type === 'experience'): $job = $entry->data;
				$has_details = !empty($job->history) || !empty($job->description) || !empty($experience_skills[$job->id_job]);
				$search_text = strtolower($job->job_title . ' ' . $job->company_name);
			?>
			<div class="changelog-item" data-type="experience" data-search="<?= htmlspecialchars($search_text) ?>" data-default-visible="<?= $is_default_visible ? '1' : '0' ?>">
				<div class="changelog-ico"><i class="fa fa-briefcase"></i></div>
				<div class="changelog-box">
					<h4 class="changelog-job-title"><?= htmlspecialchars($job->job_title) ?></h4>
					<p class="changelog-company"><?= htmlspecialchars($job->company_name) ?></p>
					<p class="changelog-dates"><?= htmlspecialchars(format_month_year($job->start_date)) ?> — <?= $job->end_date ? htmlspecialchars(format_month_year($job->end_date)) : 'Présent' ?></p>
					<?php if ($has_details): ?>
					<div class="changelog-details">
						<?php if (!empty($job->history)): ?>
						<p><?= htmlspecialchars($job->history) ?></p>
						<?php endif; ?>
						<?php if (!empty($job->description)): ?>
						<?php
						    $bullets = html_entity_decode($job->description, ENT_QUOTES);
						    $bullets = preg_replace('/\s*style="[^"]*"/i', '', $bullets);
						?>
						<ul class="timeline-bullets"><?= $bullets ?></ul>
						<?php endif; ?>
						<?php if (!empty($experience_skills[$job->id_job])): ?>
						<div class="timeline-skills">
							<strong class="timeline-skills-label">Stack</strong>
							<?php foreach ($experience_skills[$job->id_job] as $group_name => $group_skills): ?>
							<p class="timeline-skills-group"><span><?= htmlspecialchars($group_name) ?> :</span> <?= htmlspecialchars(implode(', ', $group_skills)) ?></p>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>

			<?php elseif ($entry->type === 'education'): $class = $entry->data;
				$search_text = strtolower($class->class_title . ' ' . $class->school_name);
			?>
			<div class="changelog-item" data-type="education" data-search="<?= htmlspecialchars($search_text) ?>" data-default-visible="<?= $is_default_visible ? '1' : '0' ?>">
				<div class="changelog-ico"><i class="fa fa-graduation-cap"></i></div>
				<div class="changelog-box">
					<h4><?= htmlspecialchars($class->class_title) ?></h4>
					<p class="changelog-company"><?= htmlspecialchars($class->school_name) ?></p>
					<p class="changelog-dates"><?= htmlspecialchars($class->start_date_class) ?> — <?= htmlspecialchars($class->end_date_class) ?></p>
				</div>
			</div>

			<?php else: $event = $entry->data; $has_details = !empty($event->description);
				$search_text = strtolower($event->title);
			?>
			<div class="changelog-item" data-type="life_event" data-search="<?= htmlspecialchars($search_text) ?>" data-default-visible="0">
				<div class="changelog-ico"><i class="fa <?= htmlspecialchars($event->icon) ?>"></i></div>
				<div class="changelog-box">
					<h4><?= htmlspecialchars($event->title) ?></h4>
					<p class="changelog-dates"><?= htmlspecialchars(format_month_year($event->event_date)) ?></p>
					<?php if ($has_details): ?>
					<div class="changelog-details">
						<p><?= htmlspecialchars($event->description) ?></p>
					</div>
					<?php endif; ?>
				</div>
			</div>
			<?php endif; ?>

			<?php endforeach; ?>

		</div> <!-- /changelog-timeline -->

		<div class="text-center">
			<button type="button" id="changelog-more" class="button" hidden>Voir plus</button>
		</div>

	</div>
</div>

<script>
(function () {
	var timeline = document.getElementById('changelog-timeline');
	var items = Array.prototype.slice.call(timeline.querySelectorAll('.changelog-item'));
	var filterButtons = Array.prototype.slice.call(document.querySelectorAll('.changelog-filter'));
	var searchInput = document.getElementById('changelog-search');
	var moreBtn = document.getElementById('changelog-more');
	var emptyMsg = document.getElementById('changelog-empty');
	var mobileQuery = window.matchMedia('(max-width: 768px)');

	var activeFilter = 'all';
	var expanded = false;

	function apply() {
		var query = searchInput.value.trim().toLowerCase();
		var isMobileCollapsed = mobileQuery.matches && activeFilter === 'all' && !expanded && !query;
		var visibleCount = 0;
		var hiddenDefaultCount = 0;

		items.forEach(function (item) {
			var matchesFilter = activeFilter === 'all' || item.dataset.type === activeFilter;
			var matchesSearch = !query || item.dataset.search.indexOf(query) !== -1;
			var matchesCollapse = !isMobileCollapsed || item.dataset.defaultVisible === '1';
			var visible = matchesFilter && matchesSearch && matchesCollapse;

			item.classList.toggle('is-hidden', !visible);
			if (visible) visibleCount++;
			if (isMobileCollapsed && matchesFilter && matchesSearch && !matchesCollapse) hiddenDefaultCount++;
		});

		moreBtn.hidden = hiddenDefaultCount === 0;
		emptyMsg.hidden = visibleCount > 0;
	}

	filterButtons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			filterButtons.forEach(function (b) { b.classList.remove('active'); });
			btn.classList.add('active');
			activeFilter = btn.dataset.filter;
			expanded = false;
			apply();
		});
	});

	searchInput.addEventListener('input', apply);
	moreBtn.addEventListener('click', function () {
		expanded = true;
		apply();
	});
	mobileQuery.addEventListener('change', apply);

	apply();
})();
</script>
