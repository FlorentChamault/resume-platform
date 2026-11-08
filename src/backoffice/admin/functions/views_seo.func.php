<?php
if (isset($_POST['save_seo'])) {

    $seo = [
        'seo_meta_description' => trim($_POST['seo_meta_description'] ?? ''),
        'seo_og_image' => trim($_POST['seo_og_image'] ?? ''),
        'seo_twitter_handle' => trim($_POST['seo_twitter_handle'] ?? ''),
        'seo_google_verification' => trim($_POST['seo_google_verification'] ?? ''),
        'seo_robots_index' => isset($_POST['seo_robots_index']) ? '1' : '0',
    ];

    $errors = [];
    if (strlen($seo['seo_meta_description']) > 300) {
        $errors[] = 'La meta description est trop longue (300 caractères max).';
    }
    if ($seo['seo_twitter_handle'] !== '' && !str_starts_with($seo['seo_twitter_handle'], '@')) {
        $seo['seo_twitter_handle'] = '@' . $seo['seo_twitter_handle'];
    }

    if (empty($errors)) {
        save_seo_settings($seo);
        flash('success', 'Réglages SEO mis à jour.');
    } else {
        flash('error', implode(' ', $errors));
    }
    header('Location: index.php?page=views_seo');
    exit;
}

function get_seo_settings()
{
    global $db;
    $defaults = [
        'seo_meta_description' => '',
        'seo_og_image' => '',
        'seo_twitter_handle' => '',
        'seo_google_verification' => '',
        'seo_robots_index' => '1',
    ];
    $req = $db->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('" . implode("','", array_keys($defaults)) . "')");
    $seo = $defaults;
    while ($row = $req->fetchObject()) {
        $seo[$row->setting_key] = $row->setting_value;
    }
    return $seo;
}

function save_seo_settings(array $seo)
{
    global $db;
    $req = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (:key, :value)
                          ON DUPLICATE KEY UPDATE setting_value = :value2");
    foreach ($seo as $key => $value) {
        $req->execute(['key' => $key, 'value' => $value, 'value2' => $value]);
    }
}
