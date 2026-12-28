<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Même emplacement/convention que PROJECTS_UPLOAD_DIR (views_projects.func.php) :
// écrit directement dans le docroot du site public, servi statiquement par nginx.
define('PROFILE_UPLOAD_DIR', __DIR__ . '/../../../site/uploads/profile/');

// Filet de sécurité serveur derrière le redimensionnement JS (views_profile.php) :
// si JS est désactivé ou échoue, un fichier trop lourd/trop grand passe
// quand même la limite du proxy en amont (413 sinon) -> on le retraite ici
// via GD (redécoder + réencoder retire aussi les EXIF/GPS de la photo
// d'origine, GD ne les recopie pas).
function save_uploaded_image($field, $maxDim = 1000)
{
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if (!is_dir(PROFILE_UPLOAD_DIR)) {
        mkdir(PROFILE_UPLOAD_DIR, 0755, true);
    }

    $tmp = $_FILES[$field]['tmp_name'];
    $info = @getimagesize($tmp);
    if (!$info) {
        return null;
    }

    switch ($info[2]) {
        case IMAGETYPE_JPEG:
            $src = @imagecreatefromjpeg($tmp);
            break;
        case IMAGETYPE_PNG:
            $src = @imagecreatefrompng($tmp);
            break;
        case IMAGETYPE_WEBP:
            $src = @imagecreatefromwebp($tmp);
            break;
        case IMAGETYPE_GIF:
            $src = @imagecreatefromgif($tmp);
            break;
        default:
            return null;
    }
    if (!$src) {
        return null;
    }

    $width = imagesx($src);
    $height = imagesy($src);
    $scale = min(1, $maxDim / max($width, $height));
    $newWidth = max(1, (int) round($width * $scale));
    $newHeight = max(1, (int) round($height * $scale));

    $dst = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    imagedestroy($src);

    $filename = bin2hex(random_bytes(8)) . '.jpg';
    $written = imagejpeg($dst, PROFILE_UPLOAD_DIR . $filename, 85);
    imagedestroy($dst);

    return $written ? 'uploads/profile/' . $filename : null;
}

const PROFILE_FIELDS = [
    'full_name', 'title', 'title2', 'title3', 'introduction', 'p_description', 'news',
    'email', 'phone', 'social_network1', 'social_network2', 'social_network3',
];

if (isset($_POST['update_profile'])) {
    $values = [];
    foreach (PROFILE_FIELDS as $name) {
        $values[$name] = post($name);
    }
    $values['born_date'] = post('born_date') ?: null;

    if ($values['full_name'] === '') {
        form_failed('Le nom complet est obligatoire.');
    } elseif ($problem = upload_problem('photo', 'Photo de profil') ?? upload_problem('hero_photo', 'Photo de fond')) {
        form_failed($problem);
    } else {
        // Image large pour le fond (Kards et Freemo), plus petite pour le portrait.
        // Sans nouvel envoi, l'image en place ne change pas.
        foreach (['photo' => 1000, 'hero_photo' => 1920] as $field => $max_dim) {
            if (has_upload($field)) {
                $path = save_uploaded_image($field, $max_dim);
                if ($path === null) {
                    form_failed("L'image n'a pas pu être traitée : rien n'a été enregistré.");
                    return;
                }
                $values[$field] = $path;
            }
        }
        // « Retirer la photo » : NULL, le modèle reprend son fond par défaut.
        if (!isset($values['hero_photo']) && isset($_POST['remove_hero_photo'])) {
            $values['hero_photo'] = null;
        }
        // Pas de clé primaire sur `profile`, et une seule ligne y vit : créée
        // au premier enregistrement, mise à jour ensuite.
        $assignments = implode(', ', array_map(fn($c) => "$c = :$c", array_keys($values)));
        $db->prepare((get_profile() ? 'UPDATE' : 'INSERT INTO') . " profile SET $assignments")->execute($values);
        flash('success', 'Profil enregistré.');
        redirect_to('views_profile');
    }
}
