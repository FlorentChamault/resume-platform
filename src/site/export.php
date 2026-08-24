<?php
require 'vendor/autoload.php';
include 'functions.php';

use Dompdf\Dompdf;
use Dompdf\Options;

enforce_ip_block_or_403();

$profile = get_profile()[0] ?? null;

$cv_profile = resolve_cv_profile($_GET['profile'] ?? null);
$cv_profile_id = $cv_profile->id_profile ?? null;

$experiences = get_experiences($cv_profile_id);
$educations = get_educations($cv_profile_id);
$skills = get_skills($cv_profile_id);

ob_start();
include 'inc/pdf-template.php';
$html = ob_get_clean();

$options = new Options();
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$filename = 'CV-' . preg_replace('/[^a-zA-Z0-9-]+/', '-', $profile->full_name ?? 'resume');
if ($cv_profile) {
    $filename .= '-' . $cv_profile->slug;
}
$filename .= '.pdf';

$dompdf->stream($filename, ['Attachment' => true]);
