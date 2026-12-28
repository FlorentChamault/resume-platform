<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

$admin = get_current_admin();
detail_open('Mon compte');
form_open('update_account');
field('Nom', 'name', $admin->name, ['required' => true]);
field('E-mail de connexion', 'email', $admin->email, ['type' => 'email', 'required' => true, 'attrs' => 'autocomplete="username"']);
field('Mot de passe actuel', 'current_password_account', '', ['type' => 'password', 'required' => true, 'attrs' => 'autocomplete="current-password"', 'help' => 'Demandé pour confirmer.']);
echo '<div class="t act"><button class="p">Enregistrer</button></div></form><h2>Changer le mot de passe</h2>';
form_open('update_password');
field('Mot de passe actuel', 'current_password', '', ['type' => 'password', 'required' => true, 'attrs' => 'autocomplete="current-password"']);
echo '<div></div>';
field('Nouveau mot de passe', 'new_password', '', ['type' => 'password', 'required' => true, 'attrs' => 'autocomplete="new-password" minlength="8"', 'help' => '8 caractères au minimum.']);
field('Confirmation', 'confirm_password', '', ['type' => 'password', 'required' => true, 'attrs' => 'autocomplete="new-password" minlength="8"']);
echo '<div class="t act"><button class="p">Changer le mot de passe</button></div></form>';
detail_close();
