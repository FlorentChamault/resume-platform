<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

detail_open('Page introuvable', "Cette adresse ne correspond à aucun écran du back-office.");
echo '<p><a class="p" href="index.php">Aller aux candidatures</a></p>';
detail_close();
