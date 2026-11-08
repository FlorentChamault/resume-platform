<?php

// Même emplacement/convention que PROJECTS_UPLOAD_DIR (write_projects.func.php) :
// écrit directement dans le docroot cv.example.com, servi statiquement par nginx.
define('PROFILE_UPLOAD_DIR', __DIR__ . '/../../../cv.example.com/uploads/profile/');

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
    imagejpeg($dst, PROFILE_UPLOAD_DIR . $filename, 85);
    imagedestroy($dst);

    return 'uploads/profile/' . $filename;
}

function save_uploaded_profile_photo()
{
    return save_uploaded_image('photo', 1000);
}

// Photo de fond du hero (Kards/Freemo) : image large -> pas de recadrage
// carré côté client, dimension max plus généreuse qu'une photo de profil.
function save_uploaded_hero_photo()
{
    return save_uploaded_image('hero_photo', 1920);
}

if (isset($_POST['update_profile'])) {

    $full_name = trim($_POST['full_name'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $title2 = trim($_POST['title2'] ?? '');
    $title3 = trim($_POST['title3'] ?? '');
    $born_date = !empty($_POST['born_date']) ? $_POST['born_date'] : null;
    $introduction = trim($_POST['introduction'] ?? '');
    $p_description = trim($_POST['p_description'] ?? '');
    $news = trim($_POST['news'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $social_network1 = trim($_POST['social_network1'] ?? '');
    $social_network2 = trim($_POST['social_network2'] ?? '');
    $social_network3 = trim($_POST['social_network3'] ?? '');

    if (empty($full_name)) {
        flash('error', 'Le nom complet est obligatoire.');
    } else {
        $photo = save_uploaded_profile_photo();
        $hero_photo = save_uploaded_hero_photo();
        // Case "Retirer la photo" cochée et aucun nouvel upload -> remet à
        // NULL (retombe sur le fond par défaut de chaque template).
        if ($hero_photo === null && !empty($_POST['remove_hero_photo'])) {
            $hero_photo = '';
        }
        update_profile($full_name, $title, $title2, $title3, $born_date, $introduction, $p_description, $news, $email, $phone, $social_network1, $social_network2, $social_network3, $photo, $hero_photo);
        flash('success', 'Profil mis à jour.');
    }
    header('Location: index.php?page=views_profile');
    exit;
}

function update_profile($full_name, $title, $title2, $title3, $born_date, $introduction, $p_description, $news, $email, $phone, $social_network1, $social_network2, $social_network3, $photo = null, $hero_photo = null)
{
    global $db;
    $p = [
        'full_name' => $full_name,
        'title' => $title,
        'title2' => $title2,
        'title3' => $title3,
        'born_date' => $born_date,
        'introduction' => $introduction,
        'p_description' => $p_description,
        'news' => $news,
        'email' => $email,
        'phone' => $phone,
        'social_network1' => $social_network1,
        'social_network2' => $social_network2,
        'social_network3' => $social_network3,
    ];

    // Pas de clé primaire sur `profile` et une seule ligne y vit jamais ->
    // UPDATE inconditionnel plutôt qu'un WHERE full_name qui casserait
    // silencieusement si on renomme justement ce champ.
    // photo/hero_photo : null = inchangé (pas de nouvel upload), '' = retiré
    // explicitement (case "Retirer"), sinon nouveau chemin uploadé.
    $sql = "UPDATE profile SET full_name = :full_name, title = :title, title2 = :title2, title3 = :title3,
            born_date = :born_date, introduction = :introduction, p_description = :p_description,
            news = :news, email = :email, phone = :phone, social_network1 = :social_network1,
            social_network2 = :social_network2, social_network3 = :social_network3"
            . ($photo !== null ? ', photo = :photo' : '')
            . ($hero_photo !== null ? ', hero_photo = :hero_photo' : '');
    if ($photo !== null) {
        $p['photo'] = $photo;
    }
    if ($hero_photo !== null) {
        $p['hero_photo'] = $hero_photo === '' ? null : $hero_photo;
    }
    $req = $db->prepare($sql);
    $req->execute($p);
}
