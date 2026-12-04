<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bricotheque');
define('DB_USER', 'root');
define('DB_PASS', '');

// Adresse de la racine du site vue par le navigateur (http://localhost/bricotheque/).
// À changer pour la mise en ligne, par exemple '/' si le site est à la racine du domaine.
define('BASE_URL', '/bricotheque/');

define('ASSO_ADRESSE', '12 rue Saint-Romain, 76000 Rouen');
define('ASSO_TEL', '02 35 00 00 00');
define('ASSO_TEL_NOTE', 'répondeur en dehors des permanences');
define('ASSO_EMAIL', 'contact@labricotheque.fr');
define('ASSO_INSTAGRAM', 'labricotheque.rouen');
define('ASSO_HORAIRES', "Mercredi\u{00A0}17\u{00A0}h\u{00A0}–\u{00A0}19\u{00A0}h · Samedi\u{00A0}10\u{00A0}h\u{00A0}–\u{00A0}12\u{00A0}h");
define('ASSO_COTISATION', '15 € par an');
define('ASSO_COTISATION_INFO', "La cotisation de 15 € par an se paie au local, en espèces ou par chèque, lors du premier retrait d'un outil.");
define('JOURS_PERMANENCE', [3 => 'mercredi', 6 => 'samedi']);
define('SEMAINES_RESERVABLES', 8);
define('DUREE_MAX', 14);
define('MAX_EMPRUNTS', 3);
define('OUTILS_PAR_PAGE', 8);
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_MAX', 2 * 1024 * 1024);
define('ETAT_AUTORISE', ['neuf', 'bon', 'usé']);
date_default_timezone_set('Europe/Paris');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
