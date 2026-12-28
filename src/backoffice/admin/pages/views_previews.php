<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$versions = array_column(array_filter(get_all_cv_profiles(), fn($p) => $p->enabled), 'name', 'slug');
$slug = is_string($_GET['version'] ?? null) && isset($versions[$_GET['version']]) ? $_GET['version'] : '';
$params = $slug !== '' ? ['profile' => $slug] : [];
$url = cv_url('/', $params + ['admin_preview' => 1]);
detail_open('Aperçu du site', 'Le vrai site, sans compter de visite.');
?>
<div class="act apres">
<form method="get"><input type="hidden" name="page" value="views_previews">
<select name="version" aria-label="Version du CV" data-envoi><option value="">CV complet</option>
<?php foreach ($versions as $key => $name): ?><option value="<?= e($key) ?>"<?= (string) $key === $slug ? ' selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
</select><noscript><button class="s">Afficher</button></noscript></form>
<a class="s" href="<?= e($url) ?>" target="_blank" rel="noopener">Ouvrir le site</a>
<a class="s" href="<?= e(cv_url('/export.php', $params)) ?>" target="_blank" rel="noopener">Télécharger le PDF</a>
</div>
<iframe id="apercu" src="<?= e($url) ?>" title="Site public"></iframe>
<?php detail_close();
