<!DOCTYPE html>

<!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
<!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
<head>

   <!--- basic page needs
   ================================================== -->
   <meta charset="utf-8">

   <!-- mobile specific metas
   ================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

 	<!-- CSS
   ================================================== -->
   <link rel="stylesheet" href="/templates/kards/css/base.css">
   <link rel="stylesheet" href="/templates/kards/css/main.css">
   <link rel="stylesheet" href="/templates/kards/css/vendor.css">
   <link rel="stylesheet" href="/templates/kards/css/font-awesome/css/font-awesome.min.css">
   <link rel="stylesheet" href="/templates/kards/css/custom.css?v=<?= @filemtime(__DIR__ . '/../css/custom.css') ?: time() ?>">

   <!-- Titre, SEO et couleurs du bo : après custom.css, qui redéfinit les
        mêmes variables et annulerait sinon les couleurs enregistrées. -->
	<?php include __DIR__ . '/../../../inc/site-head-meta.php'; ?>

   <!-- script
   ================================================== -->
	<script src="/templates/kards/js/modernizr.js"></script>
	<script src="/templates/kards/js/pace.min.js"></script>

   <!-- favicons
	================================================== -->
	<link rel="icon" type="image/png" href="/templates/kards/favicon.png">

</head>

<body id="top">
