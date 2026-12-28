<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$seo = get_settings(SEO_DEFAULTS);
$profile = get_profile();
detail_open('Référencement', 'Ce que voient Google et les réseaux sociaux.');
form_open('save_seo');
field('Description pour Google', 'seo_meta_description', $seo['seo_meta_description'], ['type' => 'textarea', 'max' => 300, 'help' => '155 à 160 caractères conseillés. Vide : le titre du poste est utilisé.']);
field('Image de partage', 'seo_og_image', $seo['seo_og_image'], ['max' => 500, 'placeholder' => 'uploads/profile/xxx.jpg', 'help' => 'Chemin sur le site ou adresse complète. Vide : ta photo de profil.']);
field('Compte X', 'seo_twitter_handle', $seo['seo_twitter_handle'], ['max' => 100, 'placeholder' => '@compte']);
field('Code Google Search Console', 'seo_google_verification', $seo['seo_google_verification'], ['max' => 500, 'help' => "Méthode « balise HTML » : colle seulement la valeur de l'attribut content."]);
check_field('Autoriser les moteurs de recherche', 'seo_robots_index', $seo['seo_robots_index'] === '1');
form_close('Enregistrer');
?>
<h2>Aperçu dans Google</h2>
<div class="serp"><span><?= e(preg_replace('#^https?://#', '', CV_BASE_URL)) ?></span><b><?= e($profile->full_name ?? '') ?> — CV</b><p id="serp" data-defaut="<?= e($profile->title ?? '') ?>"><?= e($seo['seo_meta_description'] ?: ($profile->title ?? '')) ?></p></div>
<p class="aide">Simulation : le rendu réel dépend de Google.</p>
<?php detail_close();
