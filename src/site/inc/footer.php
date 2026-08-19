   <!-- footer
   ================================================== -->

   <footer>
     	<div class="row">

     		<?php if (!empty($socials)): ?>
     		<div class="col-six tab-full pull-right social">

     			<ul class="footer-social">
     				<?php foreach ($socials as $social): ?>
     				<li><a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" rel="noopener"><i class="fa <?= htmlspecialchars($social['icon']) ?>"></i></a></li>
     				<?php endforeach; ?>
			   </ul>

	      </div>
	      <?php endif; ?>

      	<div class="col-six tab-full">
	      	<div class="copyright">
		        	<span>&copy; <?= date('Y') ?> <?= htmlspecialchars($profile->full_name ?? '') ?></span>
		         </div>
	      	</div>

	      	<div id="go-top">
		         <a class="smoothscroll" title="Back to Top" href="#top"><i class="fa fa-long-arrow-up"></i></a>
		      </div>

      	</div> <!-- /row -->
   </footer>

   <!-- Java Script
   ================================================== -->
   <script src="js/jquery-2.1.3.min.js"></script>
   <script src="js/plugins.js"></script>
   <script src="js/main.js"></script>

</body>
</html>
