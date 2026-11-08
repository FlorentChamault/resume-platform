<div class="section" id="contact">
	<div class="container">
		<div class="section-title-row">
			<span class="term-prompt">$</span>
			<h2><span class="cmd">./contact.sh</span> <span class="arg">--send</span></h2>
		</div>

		<div class="term-window">
			<div class="term-titlebar">
				<span class="term-dot red"></span><span class="term-dot yellow"></span><span class="term-dot green"></span>
				<span class="term-titlebar-title">contact.sh</span>
			</div>
			<div class="term-body">
				<div style="display:flex; gap:40px; flex-wrap:wrap;">
					<div style="flex:1; min-width:200px;">
						<ul class="contact-info-list">
							<?php if (!empty($profile->email)): ?>
							<li><span class="flag">--email</span> <?= htmlspecialchars($profile->email) ?></li>
							<?php endif; ?>
							<?php if (!empty($profile->phone)): ?>
							<li><span class="flag">--phone</span> <?= htmlspecialchars($profile->phone) ?></li>
							<?php endif; ?>
						</ul>
						<?php if (!empty($socials)): ?>
						<div class="about-flags">
							<span class="flag">--links</span>
							<?php foreach ($socials as $social): ?>
							<a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>
					</div>
					<div style="flex:2; min-width:260px;">
						<form name="contactForm" id="contactForm" method="post" action="">
							<div class="contact-field">
								<label for="contactName">name</label>
								<input name="contactName" type="text" id="contactName" minlength="2" required>
							</div>
							<div class="contact-field">
								<label for="contactEmail">email</label>
								<input name="contactEmail" type="email" id="contactEmail" required>
							</div>
							<div class="contact-field">
								<label for="contactSubject">subject</label>
								<input name="contactSubject" type="text" id="contactSubject">
							</div>
							<div class="contact-field">
								<label for="contactMessage">message</label>
								<textarea name="contactMessage" id="contactMessage" required></textarea>
							</div>
							<button type="submit" class="btn btn-solid">./send --now</button>
							<div id="submit-loader">sending<span class="term-cursor"></span></div>
						</form>

						<div id="message-warning"></div>
						<div id="message-success"># Message envoyé avec succès, merci !</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
