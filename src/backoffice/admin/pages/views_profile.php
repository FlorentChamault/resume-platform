<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

// Première installation : la ligne n'existe pas encore, le formulaire est vide.
$profile = get_profile() ?? (object) array_fill_keys([...PROFILE_FIELDS, 'born_date', 'photo', 'hero_photo'], null);
detail_open('Profil', "Ce qui s'affiche en haut de ton CV, quelle que soit la version.");

form_open('update_profile', [], ['files' => true]);
field('Nom complet', 'full_name', $profile->full_name, ['required' => true, 'max' => 32]);
field('Date de naissance', 'born_date', $profile->born_date, ['type' => 'date']);
echo '<div class="avec">';
if ($profile->photo) {
    echo '<img class="rond" src="', e(cv_url('/' . $profile->photo)), '" alt="Photo actuelle" width="80" height="80">';
}
field('Photo de profil', 'photo', '', ['type' => 'file', 'attrs' => 'accept="image/*" data-reduire="1000"', 'help' => ($profile->photo ? "Laisse vide pour garder l'actuelle. " : '') . "Réduite avant l'envoi."]);
echo '</div><div class="avec">';
if ($profile->hero_photo) {
    echo '<img src="', e(cv_url('/' . $profile->hero_photo)), '" alt="Photo de fond actuelle" height="80">';
}
echo '<div>';
field('Photo de fond', 'hero_photo', '', ['type' => 'file', 'attrs' => 'accept="image/*" data-reduire="1920"', 'help' => 'Modèles Kards et Freemo seulement.']);
if ($profile->hero_photo) {
    check_field('Retirer la photo de fond', 'remove_hero_photo', false);
}
echo '</div></div>';
field('Titre 1', 'title', $profile->title, ['max' => 1024]);
field('Titre 2', 'title2', $profile->title2, ['max' => 1024]);
field('Titre 3', 'title3', $profile->title3, ['max' => 1024]);
field('E-mail', 'email', $profile->email, ['type' => 'email', 'max' => 32, 'help' => 'Reçoit les messages du formulaire de contact. Vide : le formulaire est désactivé.']);
field('Téléphone', 'phone', $profile->phone, ['type' => 'tel', 'max' => 32]);
field('LinkedIn', 'social_network1', $profile->social_network1, ['max' => 1024]);
field('Instagram', 'social_network2', $profile->social_network2, ['max' => 1024]);
field('Autre lien', 'social_network3', $profile->social_network3, ['max' => 1024]);
field('Introduction', 'introduction', trim((string) $profile->introduction), ['type' => 'textarea', 'rows' => 6, 'max' => 1024, 'help' => 'HTML simple accepté, par exemple <br> pour aller à la ligne.']);
field('Description du profil', 'p_description', trim((string) $profile->p_description), ['type' => 'textarea', 'rows' => 4, 'max' => 1024, 'help' => 'HTML simple accepté.']);
field('Actualité', 'news', trim((string) $profile->news), ['type' => 'textarea', 'rows' => 2, 'max' => 1024]);
form_close('Enregistrer');
detail_close();
