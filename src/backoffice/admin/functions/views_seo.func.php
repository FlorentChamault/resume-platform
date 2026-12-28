<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

const SEO_DEFAULTS = [
    'seo_meta_description' => '',
    'seo_og_image' => '',
    'seo_twitter_handle' => '',
    'seo_google_verification' => '',
    'seo_robots_index' => '1',
];

if (isset($_POST['save_seo'])) {
    $seo = [
        'seo_meta_description' => post('seo_meta_description'),
        'seo_og_image' => post('seo_og_image'),
        'seo_twitter_handle' => post('seo_twitter_handle'),
        'seo_google_verification' => post('seo_google_verification'),
        'seo_robots_index' => isset($_POST['seo_robots_index']) ? '1' : '0',
    ];
    if ($seo['seo_twitter_handle'] !== '' && !str_starts_with($seo['seo_twitter_handle'], '@')) {
        $seo['seo_twitter_handle'] = '@' . $seo['seo_twitter_handle'];
    }

    if (mb_strlen($seo['seo_meta_description']) > 300) {
        form_failed('La description est trop longue (300 caractères au maximum).');
    } else {
        save_settings($seo);
        flash('success', 'Référencement enregistré.');
        redirect_to('views_seo');
    }
}
