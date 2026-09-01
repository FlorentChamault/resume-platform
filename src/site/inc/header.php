<!DOCTYPE html>

<!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
<!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
<head>

   <!--- basic page needs
   ================================================== -->
   <meta charset="utf-8">
	<title><?= htmlspecialchars($page_title ?? (($profile->full_name ?? 'Your Name') . ' — CV')) ?></title>
	<meta name="description" content="<?= htmlspecialchars($page_description ?? ($profile->title ?? '')) ?>">
	<meta name="author" content="<?= htmlspecialchars($profile->full_name ?? '') ?>">

   <!-- mobile specific metas
   ================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

 	<!-- CSS
   ================================================== -->
   <link rel="stylesheet" href="css/base.css">
   <link rel="stylesheet" href="css/main.css">
   <link rel="stylesheet" href="css/vendor.css">
   <link rel="stylesheet" href="css/font-awesome/css/font-awesome.min.css">
   <link rel="stylesheet" href="css/custom.css?v=<?= @filemtime(__DIR__ . '/../css/custom.css') ?: time() ?>">

   <!-- Couleurs personnalisées (bo > Apparence > Couleurs) -> surcharge les
        défauts de :root définis dans custom.css. Chargé après custom.css
        donc l'emporte sans hack de spécificité. -->
   <style id="site-colors">
   :root {
      --accent-color: <?= htmlspecialchars($site_colors['color_accent'] ?? '#FF0077') ?>;
      --dark-color: <?= htmlspecialchars($site_colors['color_dark'] ?? '#313131') ?>;
      --bg-color: <?= htmlspecialchars($site_colors['color_bg'] ?? '#151515') ?>;
   }
   </style>

   <!-- script
   ================================================== -->
	<script src="js/modernizr.js"></script>
	<script src="js/pace.min.js"></script>

   <!-- Preview live des couleurs depuis le Customizer du bo (iframe +
        postMessage, l'admin étant sur une autre origine) : n'a aucun effet
        tant que personne n'envoie ce message précis depuis l'origine
        attendue -> sans risque pour un visiteur normal. -->
   <script>
   window.addEventListener('message', function (event) {
      if (event.origin !== <?= json_encode(BO_BASE_URL) ?>) return;
      if (!event.data || event.data.type !== 'cv-color-preview') return;
      var c = event.data.colors || {};
      var style = document.getElementById('site-colors');
      style.textContent = ':root {'
         + (c.accent ? '--accent-color:' + c.accent + ';' : '')
         + (c.dark ? '--dark-color:' + c.dark + ';' : '')
         + (c.bg ? '--bg-color:' + c.bg + ';' : '')
         + '}';
   });
   </script>

   <!-- favicons
	================================================== -->
	<link rel="icon" type="image/png" href="favicon.png">

</head>

<body id="top">
