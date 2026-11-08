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
   <script src="/templates/kards/js/jquery-2.1.3.min.js"></script>
   <script src="/templates/kards/js/plugins.js"></script>
   <script src="/templates/kards/js/main.js"></script>

   <!-- Rendu Markdown -> HTML du contenu des modals projet (voir
        inc/portfolio.php : .markdown-source contient le Markdown brut,
        injecté ici dans son .markdown-rendered associé). -->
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
