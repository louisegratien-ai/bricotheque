<?php
// Page affichée par Apache pour toute adresse qui n'existe pas (voir ErrorDocument dans .htaccess).
// Même rendu que l'admin refusée à un non-bénévole : impossible de distinguer les deux.
require __DIR__ . '/inc/fonction.php';
page_introuvable();
