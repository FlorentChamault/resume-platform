<?php if (!defined('BO_ENTRY')) { http_response_code(404); exit; } ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Connexion | ResumePlatform</title>
<link rel="icon" href="assets/img/symbole.png">
<link rel="stylesheet" href="assets/css/bo.css?v=<?= filemtime('assets/css/bo.css') ?>">
</head>
<body class="entree">
<main>
<div class="marque"><img src="assets/img/symbole.png" alt="" width="56" height="56">ResumePlatform</div>
<h1>Connexion</h1>
<?php if ($login_error): ?><p class="err" role="alert"><?= e($login_error) ?></p><?php endif; ?>
<form method="post" class="f">
<input type="hidden" name="login" value="1">
<div class="t"><label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="username" required autofocus value="<?= e(post('email')) ?>"></div>
<div class="t"><label for="password">Mot de passe</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
<div class="t"><button class="p">Se connecter</button></div>
</form>
</main>
</body>
</html>
