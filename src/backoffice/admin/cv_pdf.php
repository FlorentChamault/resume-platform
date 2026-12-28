<?php
// PDF d'un CV, derrière la connexion. ?id= : CV ciblé d'une candidature, sinon
// CV de base, dans la langue ?lang= s'il l'a. ?dl=1 : téléchargement au lieu
// de l'affichage.
require 'functions/db_connect.php';
require 'functions/auth.func.php';
require 'functions/main.func.php';
require 'functions/ui.func.php';
require 'functions/cv_document.func.php';
require 'functions/views_job_board.func.php';
require_login();

$company = '';
if (isset($_GET['id'])) {
    $posting = get_job_posting((int) $_GET['id']);
    $cv = $posting ? get_cv_document((int) $posting->id_posting) : null;
    $company = $posting->company ?? '';
} else {
    $cv = get_base_cv(isset($_GET['lang']) ? (string) $_GET['lang'] : null);
}
if (!$cv) {
    http_response_code(404);
    exit("Ce CV n'existe pas.");
}

$dompdf = cv_pdf(empty($posting) ? $cv : cv_for_pdf($posting, $cv));
header('X-Frame-Options: SAMEORIGIN');
header('Cache-Control: private, no-store');
$dompdf->stream(cv_filename($cv, $company), ['Attachment' => isset($_GET['dl'])]);
