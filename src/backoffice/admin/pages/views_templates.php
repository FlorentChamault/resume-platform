<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$active = get_active_template();
detail_open('Modèle du site', 'Le changement est immédiat pour tous les visiteurs.');
echo '<div class="mods">';
foreach (get_available_templates_bo() as $slug):
    $preview = cv_url('/', ['template_preview' => $slug, 'admin_preview' => 1]);
    ?>
<div<?= $slug === $active ? ' class="on"' : '' ?>>
<div class="vue"><iframe src="<?= e($preview) ?>" title="Modèle <?= e(ucfirst($slug)) ?>" loading="lazy" tabindex="-1"></iframe></div>
<h2><?= e(ucfirst($slug)) ?></h2>
<div class="act">
<?php if ($slug === $active): ?><span>En ligne</span><?php else: ?>
<form method="post"><input type="hidden" name="template" value="<?= e($slug) ?>"><button class="p" name="set_active_template" value="1">Utiliser ce modèle</button></form>
<?php endif; ?>
<a class="s" href="<?= e($preview) ?>" target="_blank" rel="noopener">Prévisualiser</a>
</div>
</div>
<?php endforeach;
echo '</div>';
detail_close();
