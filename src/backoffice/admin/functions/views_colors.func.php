<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

const COLOR_DEFAULTS = [
    'color_accent' => '#FF0077',
    'color_accent_hover' => '#cc005f',
    'color_dark' => '#313131',
    'color_bg' => '#151515',
    'color_bg_light' => '#ebebeb',
    'color_muted' => '#888888',
    'color_light' => '#FFFFFF',
    'color_border' => '#d8d8d8',
];

if (isset($_POST['save_colors'])) {
    $colors = [];
    foreach (array_keys(COLOR_DEFAULTS) as $key) {
        $colors[$key] = post($key);
    }
    if (preg_grep('/^#[0-9a-fA-F]{6}$/', $colors, PREG_GREP_INVERT)) {
        form_failed('Une des couleurs est invalide (format attendu : #rrggbb).');
    } else {
        save_settings($colors);
        flash('success', 'Couleurs enregistrées.');
        redirect_to('views_colors');
    }
}
