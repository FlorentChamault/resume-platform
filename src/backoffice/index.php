
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    include 'functions/main-functions.php';

    $pages = scandir('pages/');
    if(isset($_GET['page']) && !empty($_GET['page'])){
        if(in_array($_GET['page'].'.php',$pages)){
            $page = $_GET['page'];
        }else{
            $page = "error!! ";
        }
    }else{
        $page = "home";
    }

    $pages_functions = scandir('functions/');
    if(in_array($page.'.func.php',$pages_functions)){
        include 'functions/'.$page.'.func.php';
    }
?>

<!DOCTYPE html>
  <html>
    <head>
		<!-- CSS Files
  ========================================================= -->
  <!-- Google web fonts - Open Sans -->
  <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,700' rel='stylesheet' type='text/css'>
  <!-- /Google web fonts -->
  <!-- Bootstrap CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<!--  <link href="vendor/bootstrap/css/bootstrap.css" rel="stylesheet">-->
  <!-- /Bootstrap CSS -->
  <!-- Toeic popup CSS -->
  <link href="css/custom/popup_css.css" rel="stylesheet">
  <!-- /toeicpopup css -->

  <!-- Font Awesome -->
  <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
  <!-- /Font Awesome -->
  <!-- Nivo Lightbox -->
  <link href="vendor/nivo-lightbox/nivo-lightbox.css" rel="stylesheet">
  <link rel="stylesheet" href="vendor/nivo-lightbox/themes/default/default.css" type="text/css" />
  <!-- /Nivo Lightbox -->
  <!-- Animate CSS -->
  <link href="vendor/animate.css" rel="stylesheet">
  <!-- /Animate CSS -->
  <!-- Theme Styles -->
  <link href="css/custom/styles.css" rel="stylesheet">
  <!-- Theme Styles -->
    <!-- backtotop Styles -->
  <link href="css/custom/backtotop.css" rel="stylesheet">
  <!-- backtotop Styles -->
    <!-- circle Styles -->
  <link href="css/custom/circle.css" rel="stylesheet">
  <!-- circle Styles -->
  <!--   Flag icon -->
  <link href="flag-icon-css/css/flag-icon.min.css" rel="stylesheet">
  <!--   /Flag icon -->
  <!--   socicon -->
  <link href="https://file.myfontastic.com/n6vo44Re5QaWo8oCKShBs7/icons.css" rel="stylesheet">
  <!--   /socicon -->

  <!-- / CSS Files
  ========================================================= -->
      	<!--<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">-->
      <!--Import materialize.css-->
      <!--<link type="text/css" rel="stylesheet" href="css/materialize.min.css"  media="screen,projection"/>-->
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    </head>

    <body data-spy="scroll" data-target="#side-menu">
		<?php
			include 'body/menu-sidebar.php'; 
			include 'body/header.php'; 
		?>
		
		<div>
			<?php 
				include 'pages/'.$page.'.php';
			?>
		</div>
		
      <!--JavaScript at end of body for optimized loading-->
      <script type="text/javascript" src="js/materialize.min.js"></script>
		<!-- Javascript Files
		========================================================= -->
		<!-- jQuery (necessary for plugins) -->
		<script src="vendor/jquery-1.11.1.min.js"></script>
		<!-- /jquery -->
		<!-- Captcha -->
		<script src="https://www.google.com/recaptcha/api.js?hl=en-GB"></script>
		<!-- /Captcha -->
		<!-- bootstrap -->
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<!-- /bootstrap -->
		<!-- backtotop -->
		<script src="js/custom/backtotop.js"></script>
		<!-- /backtotop -->
		<!-- easing -->
		<script src="vendor/jquery.easing.min.js"></script>
		<!-- /easing -->
		<!-- jQuery Mousewheel -->
		<script src="vendor/jquery.mousewheel.min.js"></script>
		<!-- /jQuery Mousewheel -->
		<!-- jQuery Mousewheel Smoothscroll -->
		<script src="vendor/jquery.nicescroll.min.js"></script>
		<script src="vendor/jquery.nicescroll.plus.js"></script>
		<!-- /jQuery Mousewheel Smoothscroll -->
		<!-- Waypoints (for CSS3 animations) -->
		<script src="vendor/waypoints.min.js"></script>
		<!-- /waypoints -->
		<!-- Modal box-->
		<script src="vendor/nivo-lightbox/nivo-lightbox.min.js"></script>
		<!-- /Modal Box -->
		<!-- Carousel-->
		<script src="vendor/jquery.bxslider.min.js"></script>
		<!-- /Carousel -->
		<!-- Front-end Validator (for forms) -->
		<script src="vendor/jquery.validate.min.js"></script>
		<!-- /Front-end Validator -->
		<!-- placeholder Support for IE -->
		<script src="vendor/placeholders.jquery.min.js"></script>
		<!-- /placeholder support -->
		<!-- Cross-browser -->
	<!--	<script src="vendor/cross-browser.js"></script> -->
		<!-- /Cross-browser -->
		<!-- Configurations -->
		<script src="js/custom/main.js"></script>
		<!-- /Configurations -->
		
    </body>
  </html>

