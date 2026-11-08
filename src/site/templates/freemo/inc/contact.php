<div class="section section-contact" id="contact">
	<div class="container">
		<div class="title-of-section-wrap">
			<h2 class="title-of-section">Get in Touch</h2>
		</div>

		<div class="row">
			<div class="col-sm-5">
				<div class="contact-box">
					<?php if (!empty($profile->email)): ?>
					<h4 class="title4">Mail:</h4>
					<p><?= htmlspecialchars($profile->email) ?></p>
					<?php endif; ?>
					<?php if (!empty($profile->phone)): ?>
					<h4 class="title4">Phone:</h4>
					<p><?= htmlspecialchars($profile->phone) ?></p>
					<?php endif; ?>
					<?php if (!empty($socials)): ?>
					<h4 class="title4">Find me On:</h4>
					<div class="social-icons">
						<?php foreach ($socials as $social): ?>
						<a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
			<div class="col-sm-7">
				<form name="contactForm" id="contactForm" method="post" action="">
					<div class="form-group">
						<input name="contactName" type="text" id="contactName" class="form-control" placeholder="Name" minlength="2" required>
					</div>
					<div class="form-group">
						<input name="contactEmail" type="email" id="contactEmail" class="form-control" placeholder="Email" required>
					</div>
					<div class="form-group">
						<input name="contactSubject" type="text" id="contactSubject" class="form-control" placeholder="Subject">
					</div>
					<div class="form-group">
						<textarea name="contactMessage" id="contactMessage" class="form-control" placeholder="Message" rows="6" required></textarea>
					</div>
					<div class="form-group">
						<button type="submit" class="btn">Envoyer</button>
						<div id="submit-loader">Envoi en cours...</div>
					</div>
				</form>

				<div id="message-warning"></div>
				<div id="message-success"><i class="fa fa-check"></i> Votre message a bien été envoyé, merci !</div>
			</div>
		</div>
	</div>
</div>
