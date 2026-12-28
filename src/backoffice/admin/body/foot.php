<?php if (!defined('BO_ENTRY')) { http_response_code(404); exit; } ?>
<nav id="barre" aria-label="Raccourcis">
<a href="<?= e(url_to('views_job_board')) ?>"<?= $current === 'views_job_board' ? ' aria-current="page"' : '' ?>>Candidatures</a>
<a href="<?= e(url_to('views_messages')) ?>"<?= $page === 'views_messages' ? ' aria-current="page"' : '' ?>>Messages</a>
<button type="button" data-pal>Chercher</button>
<button type="button" data-menu aria-expanded="false" aria-controls="menu">Menu</button>
</nav>
<dialog id="pal" aria-label="Chercher"><input id="q" type="search" placeholder="Un écran, une offre, une expérience…" aria-label="Chercher" autocomplete="off"><div id="res"></div></dialog>
<dialog id="conf" aria-labelledby="conft" aria-describedby="confp"><h2 id="conft"></h2><p id="confp"></p><div class="act"><button type="button" class="d" id="confo">Supprimer</button><button type="button" class="s" data-ferme>Annuler</button></div></dialog>
<dialog id="pdf" aria-label="Aperçu du CV"><iframe title="CV en PDF"></iframe><div class="act"><a class="s" target="_blank">Ouvrir dans un onglet</a><button type="button" class="s" data-ferme>Fermer</button></div></dialog>
<?php if (!empty($screen['icons'])): ?>
<dialog id="ico" aria-label="Choisir une icône"><input id="iq" type="search" placeholder="camera, code, heart…" aria-label="Chercher une icône" autocomplete="off"><div id="ig"></div></dialog>
<script src="assets/js/fa4-icons.js"></script>
<?php endif; ?>
<?php $flash = get_flash(); ?>
<div id="avis" role="status"><?= e($flash['message'] ?? '') ?></div>
<script src="<?= e($asset('assets/js/bo.js')) ?>"></script>
</body>
</html>
