	<footer id="footer">
		<div class="container">
			<div class="row">
				<div class="col-sm-6">
					<p class="footer-quote">&copy; <?= date('Y') ?> <?= htmlspecialchars($profile->full_name ?? '') ?></p>
				</div>
				<div class="col-sm-6 text-right">
					<?php if (!empty($socials)): ?>
					<div class="social-icons-footer">
						<?php foreach ($socials as $social): ?>
						<a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</footer>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
	<script src="/templates/freemo/js/main.js"></script>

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
