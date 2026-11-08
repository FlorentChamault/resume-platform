<?php
// Creates or updates a back-office account. CLI only; lives outside both web roots.
//
//   ADMIN_EMAIL=you@example.com ADMIN_PASSWORD=secret php create-admin.php
//   php create-admin.php --count     prints the number of existing accounts

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$db = new PDO(
    sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST'), getenv('DB_NAME')),
    getenv('DB_USER'),
    getenv('DB_PASS'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

if (($argv[1] ?? '') === '--count') {
    echo (int) $db->query('SELECT COUNT(*) FROM admin')->fetchColumn(), PHP_EOL;
    exit(0);
}

$email = trim((string) getenv('ADMIN_EMAIL'));
$password = (string) getenv('ADMIN_PASSWORD');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
    fwrite(STDERR, "ADMIN_EMAIL must be valid and ADMIN_PASSWORD at least 12 characters.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_BCRYPT);

$req = $db->prepare('SELECT id_admin FROM admin WHERE email = :email');
$req->execute(['email' => $email]);
$id = $req->fetchColumn();

if ($id) {
    $req = $db->prepare('UPDATE admin SET password = :password WHERE id_admin = :id');
    $req->execute(['password' => $hash, 'id' => $id]);
    echo "Password updated for {$email}\n";
} else {
    $req = $db->prepare("INSERT INTO admin (name, email, password, token, role) VALUES ('admin', :email, :password, '', 'admin')");
    $req->execute(['email' => $email, 'password' => $hash]);
    echo "Account created for {$email}\n";
}
