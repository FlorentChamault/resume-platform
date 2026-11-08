<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include 'functions/db_connect.php';
    include 'functions/auth.func.php';
    include 'functions/main.func.php';

    if (isset($_GET['logout'])) {
        do_logout();
        header('Location: /');
        exit;
    }

    $login_error = null;
    if (isset($_POST['email'], $_POST['password']) && empty($_SESSION['admin_id'])) {
        if (is_ip_blocked(get_client_ip())) {
            http_response_code(403);
            exit('Forbidden');
        }
        $attempted_email = trim($_POST['email']);
        $admin_id = verify_admin($attempted_email, $_POST['password']);
        log_login_attempt($attempted_email, (bool) $admin_id);
        if ($admin_id) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin_id;
            header('Location: /');
            exit;
        }
        maybe_autoblock_login_ip(get_client_ip());
        $login_error = 'Email ou mot de passe incorrect.';
    }

    if (empty($_SESSION['admin_id'])) {
        include 'pages/login.php';
        exit;
    }

    $pages = scandir('pages/');
    if(isset($_GET['page']) && !empty($_GET['page'])){
        if(in_array($_GET['page'].'.php',$pages)){
            $page = $_GET['page'];
        }else{
            $page = "error";
        }
    }else{
        $page = "home";
    }

    $pages_functions = scandir('functions/');
    if(in_array($page.'.func.php',$pages_functions)){
        include 'functions/'.$page.'.func.php';
    }
    include 'body/dashboard.views.php';
?>
<!-- Begin Page Content -->
<div class="container-fluid">
<?php $flash = get_flash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>
<?php
    include 'pages/'.$page.'.php';
?>
</div>
<?php
    $pages_js = scandir('assets/js/');
    if(in_array($page.'.func.js',$pages_js)){
?>
<script type="text/javascript" src="assets/js/<?= $page ?>.func.js"></script>
<?php
	}
?>