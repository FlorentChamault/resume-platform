	<footer id="footer">
		<div class="container footer-row">
			<span><span class="term-prompt">$</span> exit &middot; &copy; <?= date('Y') ?> <?= htmlspecialchars($profile->full_name ?? '') ?></span>
			<?php if (!empty($socials)): ?>
			<span>
				<?php foreach ($socials as $social): ?>
				<a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a>
				<?php endforeach; ?>
			</span>
			<?php endif; ?>
		</div>
	</footer>

	<script src="/templates/terminal/js/main.js"></script>

	<!-- Rendu Markdown des modals projet (voir inc/portfolio.php) -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/marked/12.0.2/marked.min.js"></script>
	<script>
	document.querySelectorAll('.markdown-source').forEach(function (el) {
	    var target = document.getElementById(el.dataset.target);
	    if (target && window.marked) {
	        target.innerHTML = marked.parse(el.textContent);
	    }
	});
	</script>
</body>
</html>
