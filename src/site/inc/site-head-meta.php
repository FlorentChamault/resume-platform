<?php
// Partiel partagé entre tous les templates (voir templates/*/inc/header.php) :
// SEO (titre/description/OG/canonical/JSON-LD) + variables CSS de couleur
// (bo > Couleurs) + preview live. Rien ici n'est propre à un template —
// dupliquer cette logique dans chaque templates/<x>/inc/header.php serait
// risquer une dérive entre templates à chaque évolution SEO/Couleurs.
// Attend les mêmes variables que index.php/article.php préparent déjà
// ($profile, $socials, $site_colors, $seo_settings, $page_title,
// $page_description, $page_image, $page_canonical, $page_noindex).
?>
<?php
    $seo_resolved_title = $page_title ?? (($profile->full_name ?? 'Your Name') . ' — CV');
    $seo_resolved_description = $page_description ?? (!empty($seo_settings['seo_meta_description']) ? $seo_settings['seo_meta_description'] : ($profile->title ?? ''));
    $seo_resolved_image = !empty($page_image) ? $page_image : ($seo_settings['seo_og_image'] ?? '');
    if ($seo_resolved_image && !str_starts_with($seo_resolved_image, 'http')) {
        $seo_resolved_image = CV_BASE_URL . '/' . ltrim($seo_resolved_image, '/');
    }
    $seo_resolved_canonical = $page_canonical ?? (CV_BASE_URL . '/');
    $seo_noindex = !empty($page_noindex) || (isset($seo_settings) && ($seo_settings['seo_robots_index'] ?? '1') !== '1');
?>
<title><?= htmlspecialchars($seo_resolved_title) ?></title>
<meta name="description" content="<?= htmlspecialchars($seo_resolved_description) ?>">
<meta name="author" content="<?= htmlspecialchars($profile->full_name ?? '') ?>">
<meta name="robots" content="<?= $seo_noindex ? 'noindex, nofollow' : 'index, follow' ?>">
<link rel="canonical" href="<?= htmlspecialchars($seo_resolved_canonical) ?>">
<?php if (!empty($seo_settings['seo_google_verification'])): ?>
<meta name="google-site-verification" content="<?= htmlspecialchars($seo_settings['seo_google_verification']) ?>">
<?php endif; ?>

<!-- Open Graph / Twitter Card -->
<meta property="og:type" content="<?= isset($project) ? 'article' : 'profile' ?>">
<meta property="og:title" content="<?= htmlspecialchars($seo_resolved_title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($seo_resolved_description) ?>">
<meta property="og:url" content="<?= htmlspecialchars($seo_resolved_canonical) ?>">
<?php if (!empty($seo_resolved_image)): ?>
<meta property="og:image" content="<?= htmlspecialchars($seo_resolved_image) ?>">
<?php endif; ?>
<meta name="twitter:card" content="<?= !empty($seo_resolved_image) ? 'summary_large_image' : 'summary' ?>">
<?php if (!empty($seo_settings['seo_twitter_handle'])): ?>
<meta name="twitter:site" content="<?= htmlspecialchars($seo_settings['seo_twitter_handle']) ?>">
<?php endif; ?>

<?php if (!empty($profile) && empty($project ?? null)): ?>
<!-- JSON-LD Person (uniquement sur les pages "profil", pas sur un article projet) -->
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => $profile->full_name ?? '',
    'jobTitle' => implode(', ', array_filter([$profile->title ?? null, $profile->title2 ?? null])),
    'url' => CV_BASE_URL . '/',
    'image' => $seo_resolved_image ?: null,
    'sameAs' => array_values(array_column($socials ?? [], 'url')),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<?php endif; ?>

<!-- Couleurs personnalisées (bo > Apparence > Couleurs) : ces 8 variables
     sont toujours définies ici, mais un template n'est tenu de brancher
     que --accent-color/--accent-hover-color/--border-color dessus (rôles
     qui ont un sens quel que soit le thème clair/sombre du template).
     --bg-color/--dark-color/--bg-light-color/--muted-color/--light-color
     sont calées sur le thème sombre de Kards en base -> un template au
     thème clair natif (ex. Freemo) les laisse en dur dans son propre CSS
     plutôt que de les référencer, sous peine de rendu cassé par défaut
     (fond quasi-noir hérité de Kards tant que personne n'a personnalisé). -->
<style id="site-colors">
:root {
   --accent-color: <?= htmlspecialchars($site_colors['color_accent'] ?? '#FF0077') ?>;
   --accent-hover-color: <?= htmlspecialchars($site_colors['color_accent_hover'] ?? '#cc005f') ?>;
   --dark-color: <?= htmlspecialchars($site_colors['color_dark'] ?? '#313131') ?>;
   --bg-color: <?= htmlspecialchars($site_colors['color_bg'] ?? '#151515') ?>;
   --bg-light-color: <?= htmlspecialchars($site_colors['color_bg_light'] ?? '#ebebeb') ?>;
   --muted-color: <?= htmlspecialchars($site_colors['color_muted'] ?? '#888888') ?>;
   --light-color: <?= htmlspecialchars($site_colors['color_light'] ?? '#FFFFFF') ?>;
   --border-color: <?= htmlspecialchars($site_colors['color_border'] ?? '#d8d8d8') ?>;
}
</style>

<!-- Preview live des couleurs depuis le Customizer du bo (iframe +
     postMessage, l'admin étant sur une autre origine) : n'a aucun effet
     tant que personne n'envoie ce message précis depuis l'origine
     attendue -> sans risque pour un visiteur normal. -->
<script>
window.addEventListener('message', function (event) {
   if (event.origin !== <?= json_encode(BO_BASE_URL) ?>) return;
   if (!event.data || event.data.type !== 'cv-color-preview') return;
   var c = event.data.colors || {};
   var varNames = {
      accent: '--accent-color', accentHover: '--accent-hover-color',
      dark: '--dark-color', bg: '--bg-color', bgLight: '--bg-light-color',
      muted: '--muted-color', light: '--light-color', border: '--border-color'
   };
   var css = ':root {';
   Object.keys(varNames).forEach(function (key) {
      if (c[key]) css += varNames[key] + ':' + c[key] + ';';
   });
   css += '}';
   document.getElementById('site-colors').textContent = css;
});
</script>
