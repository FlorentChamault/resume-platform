	<!-- header
   ================================================== -->
   <header>
   	<div class="row">

   		<div class="top-bar">
   			<a class="menu-toggle" href="#"><span>Menu</span></a>

	   		<div class="">
		         <h1><a style="color:white;;font-weight:bold">FC</a></h1>
		      </div>

		   	<nav id="main-nav-wrap">
					<ul class="main-navigation">
						<li class="current"><a class="smoothscroll"  href="#intro" title="">Home</a></li>
						<li><a class="smoothscroll"  href="#about" title="">About</a></li>
						<li><a class="smoothscroll"  href="#resume" title="">Changelog</a></li>
						<li><a class="smoothscroll"  href="#skill" title="">Skills</a></li>
						<li><a class="smoothscroll"  href="#portfolio" title="">Portfolio</a></li>
						<li><a class="smoothscroll"  href="#services" title="">Passions</a></li>
						<li><a class="smoothscroll"  href="#contact" title="">Contact</a></li>
					</ul>
				</nav>

				<?php if (!empty($cv_profiles)): ?>
				<select id="cv-profile-select" class="cv-profile-select" onchange="if(this.value){location.href='/?profile='+this.value;}else{location.href='/';}">
					<option value="">Vue complète</option>
					<?php foreach ($cv_profiles as $p): ?>
					<option value="<?= htmlspecialchars($p->slug) ?>" <?= ($cv_profile->slug ?? '') === $p->slug ? 'selected' : '' ?>><?= htmlspecialchars($p->name) ?></option>
					<?php endforeach; ?>
				</select>
				<?php endif; ?>
   		</div> <!-- /top-bar -->

   	</div> <!-- /row -->
   </header> <!-- /header -->
